<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $isAdminRegister = $request->routeIs('admin.register');
        return view('auth.register', compact('isAdminRegister'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $isAdminRegister = $request->routeIs('admin.register');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        // If admin register, require invite code
        if ($isAdminRegister) {
            $rules['invite_code'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        if ($isAdminRegister) {
            $expected = env('ADMIN_REGISTER_CODE');
            if (!$expected || !hash_equals($expected, $validated['invite_code'])) {
                return back()->withErrors([
                    'invite_code' => 'Kode undangan admin tidak valid.'
                ])->withInput($request->except('password'));
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $isAdminRegister ? 'admin' : 'user',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect($isAdminRegister ? route('admin.dashboard') : route('home'));
    }
}
