<?php

namespace App\Http\Controllers\Fellowship;

use App\Http\Controllers\Controller;
use App\Models\BibleReadingProgress;
use App\Models\ReadingPlan;
use App\Models\ReadingPlanDay;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DevotionalController extends Controller
{
    public function index()
    {
        $churchId = $this->churchId();

        $plans = ReadingPlan::where('church_id', $churchId)
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(12);

        $planIds = $plans->pluck('id')->all();

        $days = ReadingPlanDay::where('church_id', $churchId)
            ->whereIn('plan_id', $planIds)
            ->orderBy('day_number')
            ->get()
            ->groupBy('plan_id');

        $progress = BibleReadingProgress::where('church_id', $churchId)
            ->where('user_id', auth()->id())
            ->whereIn('plan_id', $planIds)
            ->get()
            ->groupBy('plan_id');

        $completedDays = [];
        $completedOn = [];
        $summary = [];

        foreach ($progress as $planId => $entries) {
            $completed = 0;

            foreach ($entries as $entry) {
                if ($entry->day_number === null) {
                    continue;
                }

                $completed++;
                $completedOn[$planId.':'.$entry->day_number] = Carbon::parse($entry->completed_on)->format('j M Y');
            }

            $completedDays[$planId] = $completed;
        }

        foreach ($planIds as $planId) {
            $summary[$planId] = [
                'completed' => $completedDays[$planId] ?? 0,
                'total' => $days->get($planId, collect())->count(),
            ];
        }

        $totalCompleted = array_sum(array_column($summary, 'completed'));

        return view('devotionals.index', compact(
            'plans',
            'days',
            'completedOn',
            'summary',
            'totalCompleted'
        ));
    }

    public function markDayComplete(Request $request, ReadingPlan $plan, ReadingPlanDay $day)
    {
        $churchId = $this->churchId();

        $plan = ReadingPlan::where('church_id', $churchId)
            ->where('id', $plan->getKey())
            ->first();

        abort_unless($plan, 404);

        $day = ReadingPlanDay::where('church_id', $churchId)
            ->where('id', $day->getKey())
            ->where('plan_id', $plan->id)
            ->first();

        abort_unless($day, 404);

        $data = $request->validate([
            'completed_on' => ['nullable', 'date'],
        ]);

        BibleReadingProgress::firstOrCreate(
            [
                'church_id' => $churchId,
                'user_id' => auth()->id(),
                'plan_id' => $plan->id,
                'day_number' => $day->day_number,
            ],
            [
                'completed_on' => $data['completed_on'] ?? now()->toDateString(),
            ]
        );

        return redirect()->back()->with('status', 'Day marked complete.');
    }

    public function complete(Request $request, ReadingPlan $plan, ReadingPlanDay $day)
    {
        return $this->markDayComplete($request, $plan, $day);
    }

    private function churchId(): int
    {
        $church = app(TenantContext::class)->current();
        abort_unless($church, 403);

        return (int) $church->id;
    }
}
