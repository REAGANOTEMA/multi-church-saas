<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'churchCount' => Church::count(),
            'pendingCount' => Church::where('status', 'pending')->count(),
            'activeSubscriptions' => Subscription::whereIn('status', ['active', 'trial', 'grace'])->count(),
            'revenue' => (float) Payment::where('status', 'completed')->sum('amount'),
            'recentChurches' => Church::latest()->take(10)->get(),
        ]);
    }

    public function churches(Request $request)
    {
        $search = $request->string('search')->toString();

        return view('admin.churches', [
            'churches' => Church::with('activeSubscription.plan')
                ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                }))
                ->latest()
                ->paginate(20),
            'search' => $search,
        ]);
    }

    public function approve(Church $church, NotificationService $notifications)
    {
        $church->update(['status' => 'active', 'verified_at' => now()]);

        $owner = $church->users()->first();
        if ($owner) {
            $notifications->send($owner, 'church_approved', 'church.approved', 'Church approved', 'Your church workspace has been approved.', ['church_id' => $church->id]);
        }

        return back()->with('status', 'Church approved.');
    }

    public function suspend(Church $church)
    {
        $church->update(['status' => 'suspended']);

        return back()->with('status', 'Church suspended.');
    }

    public function plans()
    {
        return view('admin.plans', ['plans' => Plan::orderBy('sort_order')->get()]);
    }

    public function storePlan(Request $request)
    {
        $data = $this->planData($request);
        $data['slug'] = \Illuminate\Support\Str::slug($data['slug']);

        Plan::create($data);

        return back()->with('status', 'Plan created.');
    }

    public function updatePlan(Request $request, Plan $plan)
    {
        $plan->update($this->planData($request));

        return back()->with('status', 'Plan updated.');
    }

    public function destroyPlan(Plan $plan)
    {
        if ($plan->subscriptions()->count()) {
            return back()->with('status', 'This plan has subscriptions and cannot be deleted.');
        }

        $plan->delete();

        return back()->with('status', 'Plan deleted.');
    }

    public function subscriptions()
    {
        return view('admin.subscriptions', [
            'subscriptions' => Subscription::with('church', 'plan')->latest()->paginate(20),
        ]);
    }

    public function users(Request $request)
    {
        $search = $request->string('search')->toString();

        return view('admin.users', [
            'users' => User::with('church')
                ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                }))
                ->latest()
                ->paginate(20),
            'search' => $search,
        ]);
    }

    public function updateUserPassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $user->update(['password' => $data['password']]);

        return back()->with('status', 'Password updated for '.$user->email.'.');
    }

    protected function planData(Request $request): array
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'quarterly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'max_members' => ['nullable', 'integer', 'min:1'],
            'max_branches' => ['required', 'integer', 'min:1'],
            'max_ministries' => ['nullable', 'integer', 'min:1'],
            'max_storage_mb' => ['required', 'integer', 'min:1'],
            'features' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['features'] = $data['features']
            ? array_values(array_filter(array_map('trim', explode(',', $data['features']))))
            : [];
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        return $data;
    }
}
