<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MfaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class MfaController extends Controller
{
    public function showChallenge()
    {
        if (! session('mfa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.mfa-challenge');
    }

    public function verifyChallenge(Request $request, MfaService $mfa)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:100']]);
        $user = User::findOrFail(session('mfa_user_id'));
        abort_unless($user->status === 'active', 403, 'This account is not active.');
        $verified = $mfa->verify($user->two_factor_secret ? Crypt::decryptString($user->two_factor_secret) : '', $data['code']);

        if (! $verified) {
            $verified = $this->useRecoveryCode($user, $data['code']);
        }

        if (! $verified) {
            throw ValidationException::withMessages(['code' => 'The code is invalid or expired.']);
        }

        Auth::login($user, (bool) session('mfa_remember'));
        $request->session()->regenerate();
        $request->session()->forget(['mfa_user_id', 'mfa_remember']);

        return redirect()->intended(route('dashboard'));
    }

    public function showSetup(MfaService $mfa)
    {
        $user = Auth::user();

        if (! $user->two_factor_secret) {
            $setup = $mfa->enable($user);

            return view('auth.mfa-setup', compact('setup'));
        }

        $secret = Crypt::decryptString($user->two_factor_secret);
        $recoveryCodes = $user->two_factor_recovery_codes
            ? json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?: []
            : [];

        $setup = [
            'secret' => $secret,
            'uri' => $mfa->provisioningUri($user, $secret),
            'recovery_codes' => $recoveryCodes,
        ];

        return view('auth.mfa-setup', compact('setup'));
    }

    public function confirmSetup(Request $request, MfaService $mfa)
    {
        $data = $request->validate(['code' => ['required', 'string', 'size:6']]);

        if (! $mfa->confirm(Auth::user(), $data['code'])) {
            throw ValidationException::withMessages(['code' => 'That code did not match.']);
        }

        return redirect()->route('dashboard')->with('status', 'Two-factor authentication is enabled.');
    }

    public function disable(Request $request, MfaService $mfa)
    {
        $request->validate(['password' => ['required', 'string']]);
        abort_unless(Auth::validate(['email' => Auth::user()->email, 'password' => $request->input('password')]), 403);

        $mfa->disable(Auth::user());

        return redirect()->route('dashboard')->with('status', 'Two-factor authentication is disabled.');
    }

    protected function useRecoveryCode(User $user, string $code): bool
    {
        if (! $user->two_factor_recovery_codes) {
            return false;
        }

        $codes = json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?: [];
        $index = array_search(strtoupper(trim($code)), array_map('strtoupper', $codes), true);

        if ($index === false) {
            return false;
        }

        unset($codes[$index]);
        $user->update(['two_factor_recovery_codes' => Crypt::encryptString(json_encode(array_values($codes)))]);

        return true;
    }
}
