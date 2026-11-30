<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:30'],
            'account_type' => ['required', Rule::in(array_keys(User::publicRoleOptions()))],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->lower()->toString(),
            'password' => $request->string('password')->toString(),
            'role' => User::ROLE_PENDING,
            'requested_role' => $request->string('account_type')->toString(),
            'status' => 'pending',
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'phone' => $request->string('phone')->toString(),
        ]);

        foreach (User::where('role', User::ROLE_ADMIN)->get() as $administrator) {
            AppNotification::create([
                'user_id' => $administrator->id,
                'title' => 'New registration awaiting approval',
                'message' => "{$user->name} ({$user->email}) requested the {$user->requested_role} account type.",
                'type' => 'general',
                'channel' => 'in_app',
                'related_model' => 'users',
                'related_id' => $user->id,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('role.pending');
    }
}
