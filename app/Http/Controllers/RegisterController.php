<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'security_question' => ['required', 'string'],
            'security_answer' => ['required', 'string', 'min:3'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'security_question' => $validated['security_question'],
            'security_answer' => Hash::make(strtolower(trim($validated['security_answer']))),
            'admin' => false,
        ]);

        auth()->login($user);

        return redirect()->route('profile.show')
            ->with('success', 'Registration successful! Welcome, ' . $user->name);
    }
}
