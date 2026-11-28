<?php

namespace App\Services;

use App\Models\Church;
use App\Models\Event;
use App\Models\GivingRecord;
use App\Models\Member;
use App\Models\Sermon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function dashboard(Church $church): array
    {
        $members = Member::where('church_id', $church->id)->count();
        $thisMonthGiving = GivingRecord::where('church_id', $church->id)
            ->where('status', 'completed')
            ->whereMonth('given_at', now()->month)
            ->whereYear('given_at', now()->year)
            ->sum('amount');

        $totalGiving = GivingRecord::where('church_id', $church->id)
            ->where('status', 'completed')
            ->sum('amount');

        return [
            'members' => $members,
            'sermons' => Sermon::where('church_id', $church->id)->count(),
            'upcoming_events' => Event::where('church_id', $church->id)
                ->where('starts_at', '>=', now())
                ->count(),
            'giving_this_month' => (float) $thisMonthGiving,
            'giving_total' => (float) $totalGiving,
            'giving_by_category' => GivingRecord::where('church_id', $church->id)
                ->where('status', 'completed')
                ->select('category', DB::raw('SUM(amount) as total'))
                ->groupBy('category')
                ->orderByDesc('total')
                ->pluck('total', 'category')
                ->all(),
            'subscription' => $church->activeSubscription()?->load('plan'),
        ];
    }
}
