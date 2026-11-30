<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Lease;
use App\Models\MoveInRequest;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MoveInRequestController extends Controller
{
    /**
     * Check if user can manage move-in requests (admin, owner, property_manager).
     */
    private function canManage(): bool
    {
        return Auth::user()?->canManageMoveOuts() ?? false;
    }

    /**
     * Authorize tenant access for move-in requests.
     */
    private function authorizeTenantAccess(Tenant $tenant): void
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['tenant'])) {
            $tenantRecord = Tenant::where('email', $user->email)->first();

            if (! $tenantRecord || $tenantRecord->id !== $tenant->id) {
                abort(403, 'You can only request a move-in for your own tenancy.');
            }

            return;
        }

        if (! $user->canManageMoveOuts()) {
            abort(403, 'You are not allowed to create move-in requests.');
        }
    }

    /**
     * Show the move-in request form for a tenant/unit.
     */
    public function create(Tenant $tenant)
    {
        $this->authorizeTenantAccess($tenant);

        // Get vacant units for the tenant's property (or all if management)
        $user = Auth::user();
        $unitsQuery = Unit::where('status', 'vacant');

        if ($user->hasAnyRole(['tenant'])) {
            $activeLease = $tenant->leases()->where('status', 'active')->first();
            if ($activeLease && $activeLease->unit) {
                $unitsQuery->where('property_id', $activeLease->unit->property_id);
            }
        }

        $units = $unitsQuery->with('property')->get();

        return view('move_in_requests.create', compact('tenant', 'units'));
    }

    /**
     * Store a new move-in request.
     */
    public function store(Request $request, Tenant $tenant)
    {
        $this->authorizeTenantAccess($tenant);

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'requested_move_in_date' => 'required|date|after_or_equal:today',
            'reason' => 'nullable|string|max:1000',
        ]);

        $unit = Unit::with('property')->findOrFail($validated['unit_id']);

        // Verify unit is vacant
        if ($unit->status !== 'vacant') {
            return back()->withErrors(['error' => 'Selected unit is not available for move-in.']);
        }

        // Create lease first if needed, or use existing
        $lease = Lease::create([
            'tenant_id' => $tenant->id,
            'unit_id' => $unit->id,
            'start_date' => $validated['requested_move_in_date'],
            'end_date' => $validated['requested_move_in_date']->copy()->addYear(),
            'monthly_rent' => $unit->monthly_rent,
            'deposit_amount' => $unit->deposit_amount,
            'payment_due_day' => 1,
            'status' => 'pending',
            'notes' => 'Lease created from move-in request',
        ]);

        $moveInRequest = MoveInRequest::create([
            'tenant_id' => $tenant->id,
            'unit_id' => $unit->id,
            'lease_id' => $lease->id,
            'property_id' => $unit->property_id,
            'requested_move_in_date' => $validated['requested_move_in_date'],
            'status' => 'pending',
            'reason' => $validated['reason'],
        ]);

        // Notify property managers/owners
        $managers = User::whereIn('role', ['admin', 'owner', 'property_manager'])->get();
        foreach ($managers as $manager) {
            AppNotification::create([
                'user_id' => $manager->id,
                'tenant_id' => $tenant->id,
                'title' => 'Move-In Request Submitted',
                'message' => "Tenant {$tenant->name} has requested to move into unit {$unit->unit_number} ({$unit->property->name}) on {$validated['requested_move_in_date']}. Please review.",
                'type' => 'move_in',
                'channel' => 'in_app',
                'related_model' => 'move_in_requests',
                'related_id' => $moveInRequest->id,
            ]);
        }

        // Also notify caretaker if assigned
        if ($unit->property) {
            $caretakers = User::whereHas('profile', function ($query) use ($unit) {
                $query->where('assigned_property', $unit->property_id);
            })->where('role', 'caretaker')->get();

            foreach ($caretakers as $caretaker) {
                AppNotification::create([
                    'user_id' => $caretaker->id,
                    'tenant_id' => $tenant->id,
                    'title' => 'Move-In Request Submitted',
                    'message' => "Tenant {$tenant->name} has requested to move into unit {$unit->unit_number} on {$validated['requested_move_in_date']}.",
                    'type' => 'move_in',
                    'channel' => 'in_app',
                    'related_model' => 'move_in_requests',
                    'related_id' => $moveInRequest->id,
                ]);
            }
        }

        return redirect()
            ->route('move-in-requests.index')
            ->with('success', 'Move-in request submitted successfully. The property manager will review it.');
    }

    /**
     * Display a listing of move-in requests.
     */
    public function index()
    {
        $user = Auth::user();
        $isManagement = $this->canManage();

        if ($user->hasAnyRole(['tenant'])) {
            $tenant = Tenant::where('email', $user->email)->first();

            if (! $tenant) {
                abort(403, 'Tenant record not found.');
            }

            $requests = MoveInRequest::with(['tenant', 'unit.property', 'lease'])
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->paginate(10);

            $canCreateRequest = ! MoveInRequest::where('tenant_id', $tenant->id)
                ->where('status', 'pending')
                ->exists();

            return view('move_in_requests.index', compact(
                'requests',
                'isManagement',
                'tenant',
                'canCreateRequest'
            ));
        }

        // Caretakers see move-in requests for their assigned properties
        if ($user->hasAnyRole(['caretaker'])) {
            $properties = $user->accessibleProperties()->get();
            $propertyIds = $properties->pluck('id');

            $requests = MoveInRequest::with(['tenant', 'unit.property', 'lease'])
                ->whereIn('property_id', $propertyIds)
                ->latest()
                ->paginate(10);

            return view('move_in_requests.index', compact('requests', 'isManagement', 'properties'));
        }

        if (! $isManagement) {
            abort(403, 'Only property owners, managers, and tenants can view move-in requests.');
        }

        $requests = MoveInRequest::with(['tenant', 'unit.property', 'lease'])
            ->latest()
            ->paginate(10);

        $tenants = Tenant::with(['unit.property'])
            ->whereHas('leases', fn ($query) => $query->where('status', 'active'))
            ->orderBy('name')
            ->get();

        return view('move_in_requests.index', compact('requests', 'isManagement', 'tenants'));
    }

    /**
     * Approve a move-in request.
     */
    public function approve(Request $request, MoveInRequest $moveInRequest)
    {
        if (! $this->canManage()) {
            abort(403, 'Only property owners/managers can approve move-in requests.');
        }

        $request->validate([
            'owner_response_notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($moveInRequest, $request) {
            $moveInRequest->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
                'notes' => $request->owner_response_notes,
            ]);

            // Update lease to active
            $moveInRequest->lease->update([
                'status' => 'active',
            ]);

            // Update unit to occupied
            $moveInRequest->unit->update([
                'status' => 'occupied',
            ]);

            // Update tenant unit_id
            $moveInRequest->tenant->update([
                'unit_id' => $moveInRequest->unit_id,
            ]);
        });

        // Notify tenant
        AppNotification::create([
            'tenant_id' => $moveInRequest->tenant_id,
            'title' => 'Move-In Request Approved',
            'message' => "Your move-in request for unit {$moveInRequest->unit->unit_number} has been approved. You can move in on {$moveInRequest->requested_move_in_date->format('d M Y')}.",
            'type' => 'move_in',
            'channel' => 'in_app',
            'related_model' => 'move_in_requests',
            'related_id' => $moveInRequest->id,
        ]);

        // Notify caretaker
        if ($moveInRequest->property) {
            $caretakers = User::whereHas('profile', function ($query) use ($moveInRequest) {
                $query->where('assigned_property', $moveInRequest->property_id);
            })->where('role', 'caretaker')->get();

            foreach ($caretakers as $caretaker) {
                AppNotification::create([
                    'user_id' => $caretaker->id,
                    'tenant_id' => $moveInRequest->tenant_id,
                    'title' => 'Move-In Approved',
                    'message' => "Tenant {$moveInRequest->tenant->name} move-in for unit {$moveInRequest->unit->unit_number} has been approved for {$moveInRequest->requested_move_in_date->format('d M Y')}.",
                    'type' => 'move_in',
                    'channel' => 'in_app',
                    'related_model' => 'move_in_requests',
                    'related_id' => $moveInRequest->id,
                ]);
            }
        }

        return redirect()
            ->route('move-in-requests.index')
            ->with('success', 'Move-in request approved successfully.');
    }

    /**
     * Reject a move-in request.
     */
    public function reject(Request $request, MoveInRequest $moveInRequest)
    {
        if (! $this->canManage()) {
            abort(403, 'Only property owners/managers can reject move-in requests.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $moveInRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Update lease to cancelled
        $moveInRequest->lease->update([
            'status' => 'cancelled',
        ]);

        // Keep unit as vacant
        $moveInRequest->unit->update([
            'status' => 'vacant',
        ]);

        // Notify tenant
        AppNotification::create([
            'tenant_id' => $moveInRequest->tenant_id,
            'title' => 'Move-In Request Rejected',
            'message' => "Your move-in request for unit {$moveInRequest->unit->unit_number} has been rejected. Reason: {$request->rejection_reason}",
            'type' => 'move_in',
            'channel' => 'in_app',
            'related_model' => 'move_in_requests',
            'related_id' => $moveInRequest->id,
        ]);

        return redirect()
            ->route('move-in-requests.index')
            ->with('success', 'Move-in request rejected.');
    }

    /**
     * Mark move-in as completed (tenant has moved in).
     */
    public function complete(Request $request, MoveInRequest $moveInRequest)
    {
        $user = Auth::user();

        if (! $this->canManage() && ! $user->hasAnyRole(['caretaker'])) {
            abort(403, 'Only property managers or caretakers can complete move-ins.');
        }

        $request->validate([
            'actual_move_in_date' => 'required|date',
        ]);

        $moveInRequest->update([
            'status' => 'completed',
            'actual_move_in_date' => $request->actual_move_in_date,
        ]);

        return redirect()
            ->route('move-in-requests.index')
            ->with('success', 'Move-in marked as completed.');
    }

    /**
     * Show move-in request details.
     */
    public function show(MoveInRequest $moveInRequest)
    {
        $user = Auth::user();

        // Authorization
        if ($user->hasAnyRole(['tenant'])) {
            $tenant = Tenant::where('email', $user->email)->first();
            if (! $tenant || $tenant->id !== $moveInRequest->tenant_id) {
                abort(403);
            }
        } elseif ($user->hasAnyRole(['caretaker'])) {
            if (! $user->canAccessProperty($moveInRequest->property_id)) {
                abort(403);
            }
        } elseif (! $this->canManage()) {
            abort(403);
        }

        $moveInRequest->load(['tenant', 'unit.property', 'lease', 'approver']);

        return view('move_in_requests.show', compact('moveInRequest'));
    }
}
