<?php

namespace App\Http\Controllers;

use App\Models\ApiToken;
use App\Models\Notification;
use App\Services\ApiTokenService;
use App\Services\ReportService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{
    private const ROLE_FOCUS = [
        'senior_pastor' => ['title' => 'Lead with a clear view of the whole ministry.', 'description' => 'People, giving, teaching and operations in one place.', 'actions' => ['members.index', 'giving.index', 'sermons.index', 'reports.index']],
        'associate_pastor' => ['title' => 'Stay close to people and programs.', 'description' => 'Support shepherding, teaching and pastoral care.', 'actions' => ['members.index', 'sermons.index', 'pastoral.index', 'reports.index']],
        'pastor' => ['title' => 'Care for people and the Word.', 'description' => 'Keep your flock, messages and fellowship connected.', 'actions' => ['members.index', 'sermons.index', 'fellowship.index', 'pastoral.index']],
        'church_admin' => ['title' => 'Keep every ministry running smoothly.', 'description' => 'Records, giving, events and reporting at a glance.', 'actions' => ['members.create', 'giving.create', 'events.create', 'reports.index']],
        'church_secretary' => ['title' => 'Keep records and communication accurate.', 'description' => 'Members, events and announcements are close at hand.', 'actions' => ['members.create', 'events.create', 'announcements.index', 'reports.index']],
        'finance_director' => ['title' => 'Steward giving with confidence.', 'description' => 'Follow gifts, balances and the church plan.', 'actions' => ['finance.index', 'giving.index', 'reports.index', 'subscribe']],
        'treasurer' => ['title' => 'Track gifts and balances.', 'description' => 'Recording and reviewing contributions with care.', 'actions' => ['finance.index', 'giving.create', 'reports.index']],
        'accountant' => ['title' => 'Keep the books clean and current.', 'description' => 'Accounts, journals and financial reports.', 'actions' => ['finance.accounts', 'finance.journals', 'reports.finance']],
        'auditor' => ['title' => 'Review the financial record with confidence.', 'description' => 'Read-only oversight of giving and finance.', 'actions' => ['finance.index', 'giving.index', 'reports.finance']],
        'membership_officer' => ['title' => 'Keep the church family connected.', 'description' => 'Maintain the directory and membership records.', 'actions' => ['members.index', 'members.create', 'reports.membership']],
        'ministry_leader' => ['title' => 'Equip ministry teams and volunteers.', 'description' => 'Coordinate people, events and fellowship.', 'actions' => ['ministry.volunteers.index', 'events.create', 'fellowship.index', 'messages.index']],
        'department_leader' => ['title' => "Coordinate your department's work.", 'description' => 'Teams, service roles and communication.', 'actions' => ['ministry.service-roles.index', 'events.index', 'messages.index']],
        'media_team' => ['title' => 'Publish the message clearly.', 'description' => 'Sermons, announcements and fellowship media.', 'actions' => ['sermons.create', 'announcements.index', 'fellowship.index']],
        'worship_team' => ['title' => 'Plan worship and service roles.', 'description' => 'Services, volunteers and sermon resources.', 'actions' => ['events.create', 'ministry.service-roles.index', 'sermons.index']],
        'youth_leader' => ['title' => 'Walk with the next generation.', 'description' => 'Youth events, fellowship and safe communication.', 'actions' => ['members.index', 'events.create', 'fellowship.index', 'messages.index']],
        'childrens_leader' => ['title' => 'Safeguard and teach the children.', 'description' => 'Children’s events, records and devotionals.', 'actions' => ['members.index', 'events.create', 'devotionals.index']],
        'volunteer' => ['title' => 'Serve where you are needed.', 'description' => 'Fellowship, messages and daily encouragement.', 'actions' => ['fellowship.index', 'messages.index', 'devotionals.index']],
        'member' => ['title' => 'Stay connected to your church family.', 'description' => 'Fellowship, teaching and daily devotionals.', 'actions' => ['fellowship.index', 'sermons.index', 'devotionals.index']],
        'visitor' => ['title' => 'Find your place in the church family.', 'description' => 'Explore teaching and community life.', 'actions' => ['sermons.index', 'fellowship.index']],
        'donor' => ['title' => 'See the impact of your generosity.', 'description' => 'Stories and fellowship from the church community.', 'actions' => ['fellowship.index', 'testimonies.index']],
    ];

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
            'roleFocus' => $this->roleFocus($user->roleSlugs()),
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
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'secondary_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        foreach (['logo' => 'logo_path', 'banner' => 'banner_path'] as $field => $column) {
            if (! $request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);
            $extension = strtolower($file->extension());

            if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }

            File::ensureDirectoryExists(public_path('church-assets'));
            $filename = $field.'_'.Str::random(20).'.'.$extension;
            $file->move(public_path('church-assets'), $filename);
            $data[$column] = 'church-assets/'.$filename;
        }

        $church->update($data);
        $request->session()->put('church_id', $church->id);

        return back()->with('status', 'Church profile updated.');
    }

    protected function roleFocus(array $roles): array
    {
        $slug = collect($roles)->first(fn (string $role) => isset(self::ROLE_FOCUS[$role])) ?? 'member';
        $focus = self::ROLE_FOCUS[$slug];
        $focus['label'] = str_replace('_', ' ', ucfirst($slug));

        return $focus;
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

        return view('settings.tokens', [
            'tokens' => ApiToken::where('user_id', Auth::id())->latest()->get(),
            'newToken' => $result['token'],
        ]);
    }

    public function revokeToken(ApiToken $token)
    {
        abort_unless($token->user_id === Auth::id(), 404);
        $token->update(['revoked_at' => now()]);

        return back()->with('status', 'Token revoked.');
    }

    public function password()
    {
        return view('settings.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $user = Auth::user();
        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        if (Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Choose a new password different from the current one.',
            ]);
        }

        $user->update(['password' => $data['password']]);
        $request->session()->regenerate();

        return back()->with('status', 'Password updated.');
    }

    public function markNotificationsRead()
    {
        Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'All notifications were marked as read.');
    }

    public function markNotificationRead(Notification $notification)
    {
        abort_unless((int) $notification->user_id === (int) Auth::id(), 404);

        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        return back()->with('status', 'Notification marked as read.');
    }
}
