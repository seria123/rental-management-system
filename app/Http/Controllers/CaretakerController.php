<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class CaretakerController extends Controller
{
    /**
     * Show rent collection for caretaker's assigned properties.
     */
    public function rentCollection()
    {
        $user = Auth::user();

        if (! $user->hasAnyRole(['caretaker'])) {
            abort(403, 'Only caretakers can access this page.');
        }

        // Get properties assigned to this caretaker
        $properties = $user->accessibleProperties()->get();
        $propertyIds = $properties->pluck('id');

        if ($propertyIds->isEmpty()) {
            $payments = collect();
        } else {
            // Get payments for units in assigned properties
            $payments = Payment::with(['tenant', 'lease.unit.property'])
                ->whereHas('lease.unit', function ($query) use ($propertyIds) {
                    $query->whereIn('property_id', $propertyIds);
                })
                ->latest('payment_date')
                ->paginate(15);
        }

        return view('caretaker.rent-collection', compact('payments', 'properties'));
    }
}
