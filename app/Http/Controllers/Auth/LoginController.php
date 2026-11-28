<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ChurchRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if (! $user || $user->status !== 'active' || ! Auth::validate($credentials)) {
            throw ValidationException::withMessages(['email' => 'These credentials do not match our records.']);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        if ($user->two_factor_confirmed_at) {
            $request->session()->put('mfa_user_id', $user->id);
            $request->session()->put('mfa_remember', (bool) ($credentials['remember'] ?? false));

            return redirect()->route('mfa.challenge');
        }

        Auth::login($user, (bool) ($credentials['remember'] ?? false));
        $request->session()->regenerate();
        $request->session()->put('church_id', $user->church_id);

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register', [
            'plans' => \App\Models\Plan::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function register(Request $request, ChurchRegistrationService $registration)
    {
        $data = $request->validate([
            'church_name' => ['required', 'string', 'max:191'],
            'legal_name' => ['nullable', 'string', 'max:191'],
            'admin_name' => ['required', 'string', 'max:191'],
            'admin_email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            'country' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'timezone' => ['nullable', 'string', 'max:120'],
            'currency' => ['nullable', 'string', 'max:10'],
            'plan' => ['nullable', 'string', 'max:100'],
        ]);

        $result = $registration->register($data);

        Auth::login($result['user'], true);
        $request->session()->regenerate();
        $request->session()->put('church_id', $result['church']->id);

        return redirect()->route('dashboard')->with('status', 'Your church workspace is ready. Your 14-day trial has started.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
