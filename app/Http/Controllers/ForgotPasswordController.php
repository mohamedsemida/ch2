<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form (email input).
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Show the security question for the user.
     */
    public function showSecurityQuestion(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user->security_question) {
            return back()->withErrors([
                'email' => 'No security question set for this account. Please contact support.',
            ]);
        }

        return view('auth.security-question', [
            'email' => $user->email,
            'security_question' => $user->security_question,
        ]);
    }

    /**
     * Verify the security answer.
     */
    public function verifySecurityAnswer(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'security_answer' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Normalize the answer (lowercase, trim) before checking
        $normalizedAnswer = strtolower(trim($request->security_answer));

        if (!Hash::check($normalizedAnswer, $user->security_answer)) {
            return back()->withErrors([
                'security_answer' => 'Incorrect answer. Please try again.',
            ])->withInput();
        }

        // Generate a temporary token for password reset
        $token = bin2hex(random_bytes(32));
        session([
            'password_reset_token' => $token,
            'password_reset_email' => $user->email,
            'password_reset_expires' => now()->addMinutes(15),
        ]);

        return redirect()->route('password.reset.form', ['token' => $token]);
    }

    /**
     * Show the reset password form.
     */
    public function showResetPasswordForm(Request $request, $token)
    {
        // Verify token
        if (!session('password_reset_token') || 
            session('password_reset_token') !== $token ||
            now()->greaterThan(session('password_reset_expires'))) {
            return redirect()->route('login')
                ->withErrors(['token' => 'Invalid or expired password reset token.']);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => session('password_reset_email'),
        ]);
    }

    /**
     * Reset the password.
     */
    public function resetPassword(Request $request)
    {
        // Verify token
        if (!session('password_reset_token') || 
            session('password_reset_token') !== $request->token ||
            now()->greaterThan(session('password_reset_expires'))) {
            return redirect()->route('login')
                ->withErrors(['token' => 'Invalid or expired password reset token.']);
        }

        $request->validate([
            'token' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::where('email', session('password_reset_email'))->first();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'User not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear the session
        session()->forget(['password_reset_token', 'password_reset_email', 'password_reset_expires']);

        return redirect()->route('login')
            ->with('success', 'Password reset successful! You can now login with your new password.');
    }
}
