<?php

namespace App\Http\Controllers;

use App\Models\ApiToken;
use App\Services\ApiTokenService;
use App\Services\ReportService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(ReportService $reports, TenantContext $context)
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $church = $context->current() ?: $user->church;
        if (! $church) {
            return view('onboarding');
        }

        return view('dashboard', [
            'church' => $church,
            'report' => $reports->dashboard($church),
        ]);
    }

    public function settings(TenantContext $context)
    {
        return view('settings.church', ['church' => $context->current() ?: Auth::user()->church]);
    }

    public function updateSettings(Request $request, TenantContext $context)
    {
        $church = $context->current() ?: Auth::user()->church;
        abort_unless($church, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:191'],
            'address' => ['nullable', 'string', 'max:1000'],
            'service_times' => ['nullable', 'string', 'max:1000'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
        ]);

        $church->update($data);
        $request->session()->put('church_id', $church->id);

        return back()->with('status', 'Church profile updated.');
    }

    public function tokens()
    {
        return view('settings.tokens', [
            'tokens' => ApiToken::where('user_id', Auth::id())->latest()->get(),
        ]);
    }

    public function createToken(Request $request, ApiTokenService $tokens)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $expiresAt = isset($data['expires_in_days']) ? now()->addDays((int) $data['expires_in_days']) : null;
        $result = $tokens->create(Auth::user(), $data['name'], ['*'], $expiresAt);

        return back()->with('status', 'Token created. Copy it now: '.$result['token']);
    }

    public function revokeToken(ApiToken $token)
    {
        abort_unless($token->user_id === Auth::id(), 404);
        $token->update(['revoked_at' => now()]);

        return back()->with('status', 'Token revoked.');
    }
}
