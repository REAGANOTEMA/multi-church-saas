<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Support\TenantContext;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        return view('reports.index', [
            'church' => Church::find($churchId),
            'summary' => $this->summary($churchId),
            'giving' => $this->givingTrendsData($churchId),
            'membership' => $this->membershipGrowthData($churchId),
            'subscriptions' => $this->subscriptionHealthData($churchId),
        ]);
    }

    public function finance(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        return view('reports.finance', [
            'church' => Church::find($churchId),
            'summary' => $this->summary($churchId),
            'giving' => $this->givingTrendsData($churchId),
            'categories' => $this->givingCategories($churchId),
        ]);
    }

    public function membership(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        return view('reports.membership', [
            'church' => Church::find($churchId),
            'membership' => $this->membershipGrowthData($churchId),
            'attendance' => $this->attendanceData($churchId),
            'events' => $this->eventParticipationData($churchId),
            'projects' => $this->projectFundingData($churchId),
            'subscriptions' => $this->subscriptionHealthData($churchId),
        ]);
    }

    public function givingTrends(TenantContext $context)
    {
        return response()->json($this->givingTrendsData($this->authorize($context)));
    }

    public function membershipGrowth(TenantContext $context)
    {
        return response()->json($this->membershipGrowthData($this->authorize($context)));
    }

    public function attendance(TenantContext $context)
    {
        return response()->json($this->attendanceData($this->authorize($context)));
    }

    public function eventParticipation(TenantContext $context)
    {
        return response()->json($this->eventParticipationData($this->authorize($context)));
    }

    public function projectFunding(TenantContext $context)
    {
        return response()->json($this->projectFundingData($this->authorize($context)));
    }

    public function subscriptionHealth(TenantContext $context)
    {
        return response()->json($this->subscriptionHealthData($this->authorize($context)));
    }

    protected function summary(int $churchId): array
    {
        return [
            'members' => (int) DB::table('members')->where('church_id', $churchId)->whereNull('deleted_at')->count(),
            'giving_total' => (float) DB::table('giving_records')->where('church_id', $churchId)->where('status', 'completed')->sum('amount'),
            'giving_this_month' => (float) DB::table('giving_records')
                ->where('church_id', $churchId)
                ->where('status', 'completed')
                ->whereMonth('given_at', now()->month)
                ->whereYear('given_at', now()->year)
                ->sum('amount'),
            'attendance_this_month' => (int) DB::table('attendance_records')
                ->where('church_id', $churchId)
                ->whereMonth('checked_in_at', now()->month)
                ->whereYear('checked_in_at', now()->year)
                ->count(),
            'event_registrations' => (int) DB::table('event_registrations')->where('church_id', $churchId)->count(),
            'projects' => (int) DB::table('projects')->where('church_id', $churchId)->count(),
            'active_subscriptions' => (int) DB::table('subscriptions')
                ->where('church_id', $churchId)
                ->whereIn('status', ['trial', 'active', 'grace'])
                ->count(),
            'open_invoices' => (int) DB::table('subscription_invoices')
                ->where('church_id', $churchId)
                ->whereNotIn('status', ['paid', 'cancelled'])
                ->count(),
        ];
    }

    protected function givingTrendsData(int $churchId): array
    {
        $rows = DB::table('giving_records')
            ->where('church_id', $churchId)
            ->where('status', 'completed')
            ->where('given_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get(['given_at', 'amount']);

        return $this->monthlySeries(
            $rows,
            'given_at',
            'amount',
            'No completed giving has been recorded for this church.'
        );
    }

    protected function givingCategories(int $churchId): array
    {
        $rows = DB::table('giving_records')
            ->where('church_id', $churchId)
            ->where('status', 'completed')
            ->select('category', DB::raw('SUM(amount) as value'), DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('value')
            ->get();

        return [
            'rows' => $rows->map(fn ($row) => [
                'label' => $row->category ?: 'Uncategorised',
                'value' => (float) $row->value,
                'count' => (int) $row->total,
            ])->all(),
            'empty' => $rows->isEmpty(),
            'message' => 'No completed giving has been recorded for this church.',
        ];
    }

    protected function membershipGrowthData(int $churchId): array
    {
        $rows = DB::table('members')
            ->where('church_id', $churchId)
            ->whereNull('deleted_at')
            ->get(['joined_at', 'created_at', 'membership_status']);

        $labels = $this->months();
        $counts = array_fill_keys($labels, 0);

        foreach ($rows as $row) {
            $rawDate = $row->joined_at ?: $row->created_at;
            if (! $rawDate) {
                continue;
            }

            $period = Carbon::parse($rawDate)->format('Y-m');
            if (array_key_exists($period, $counts)) {
                $counts[$period]++;
            }
        }

        $values = array_values($counts);

        return [
            'labels' => $labels,
            'values' => $values,
            'total' => $rows->count(),
            'active' => $rows->filter(fn ($row) => $row->membership_status === 'active')->count(),
            'empty' => $rows->isEmpty() || array_sum($values) === 0,
            'message' => 'No membership records have been added for this church.',
        ];
    }

    protected function attendanceData(int $churchId): array
    {
        $rows = DB::table('attendance_records')
            ->where('church_id', $churchId)
            ->where('checked_in_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get(['checked_in_at']);

        $series = $this->monthlySeries(
            $rows,
            'checked_in_at',
            1,
            'No attendance has been recorded for this church.'
        );

        $series['total'] = (int) DB::table('attendance_records')->where('church_id', $churchId)->count();

        return $series;
    }

    protected function eventParticipationData(int $churchId): array
    {
        $rows = DB::table('event_registrations')
            ->join('events', 'events.id', '=', 'event_registrations.event_id')
            ->where('event_registrations.church_id', $churchId)
            ->where('events.church_id', $churchId)
            ->select([
                'events.id as event_id',
                'events.title',
                DB::raw('COUNT(event_registrations.id) as registrations'),
                DB::raw('SUM(CASE WHEN event_registrations.attended_at IS NOT NULL THEN 1 ELSE 0 END) as attended'),
            ])
            ->groupBy('events.id', 'events.title')
            ->orderByDesc('registrations')
            ->limit(10)
            ->get();

        return [
            'labels' => $rows->pluck('title')->all(),
            'values' => $rows->pluck('registrations')->map(fn ($value) => (int) $value)->all(),
            'rows' => $rows->map(fn ($row) => [
                'event_id' => (int) $row->event_id,
                'title' => $row->title,
                'registrations' => (int) $row->registrations,
                'attended' => (int) $row->attended,
            ])->all(),
            'empty' => $rows->isEmpty(),
            'message' => 'No event registrations have been recorded for this church.',
        ];
    }

    protected function projectFundingData(int $churchId): array
    {
        $rows = DB::table('projects')
            ->where('church_id', $churchId)
            ->select(['id', 'title', 'target_amount', 'raised_amount', 'currency'])
            ->orderByDesc('raised_amount')
            ->limit(10)
            ->get();

        return [
            'rows' => $rows->map(fn ($row) => [
                'id' => (int) $row->id,
                'title' => $row->title,
                'target' => (float) $row->target_amount,
                'raised' => (float) $row->raised_amount,
                'currency' => $row->currency,
                'percent' => (float) $row->target_amount > 0
                    ? round(((float) $row->raised_amount / (float) $row->target_amount) * 100, 1)
                    : 0,
            ])->all(),
            'empty' => $rows->isEmpty(),
            'message' => 'No projects have been created for this church.',
        ];
    }

    protected function subscriptionHealthData(int $churchId): array
    {
        $statusCounts = DB::table('subscriptions')
            ->where('church_id', $churchId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $invoiceRows = DB::table('subscription_invoices')
            ->where('church_id', $churchId)
            ->select('status', DB::raw('COUNT(*) as total'), DB::raw('SUM(amount) as amount'))
            ->groupBy('status')
            ->get();

        $labels = ['trial', 'active', 'grace', 'pending', 'past_due', 'cancelled', 'expired'];
        $values = array_map(fn ($status) => (int) ($statusCounts[$status] ?? 0), $labels);

        return [
            'labels' => $labels,
            'values' => $values,
            'invoices' => $invoiceRows->map(fn ($row) => [
                'status' => $row->status,
                'count' => (int) $row->total,
                'amount' => (float) $row->amount,
            ])->all(),
            'paid_amount' => (float) ($invoiceRows->firstWhere('status', 'paid')?->amount ?? 0),
            'empty' => array_sum($values) === 0 && $invoiceRows->isEmpty(),
            'message' => 'No subscriptions or invoices have been recorded for this church.',
        ];
    }

    protected function monthlySeries($rows, string $dateField, $amountField, string $message): array
    {
        $labels = $this->months();
        $valuesByMonth = array_fill_keys($labels, 0);

        foreach ($rows as $row) {
            $rawDate = $row->{$dateField};
            if (! $rawDate) {
                continue;
            }

            $period = Carbon::parse($rawDate)->format('Y-m');
            if (! array_key_exists($period, $valuesByMonth)) {
                continue;
            }

            $valuesByMonth[$period] += is_numeric($amountField) ? $amountField : (float) ($row->{$amountField} ?? 0);
        }

        $values = array_values($valuesByMonth);

        return [
            'labels' => $labels,
            'values' => $values,
            'empty' => array_sum($values) === 0,
            'message' => $message,
        ];
    }

    protected function months(int $count = 12): array
    {
        $labels = [];
        for ($month = $count - 1; $month >= 0; $month--) {
            $labels[] = now()->subMonths($month)->format('Y-m');
        }

        return $labels;
    }

    protected function authorize(TenantContext $context): int
    {
        $user = Auth::user();
        abort_unless($user, 403);
        abort_unless($user->hasPermission('reports.view'), 403);

        $churchId = $context->id() ?: $user->church_id;
        abort_unless($churchId, 403);

        return (int) $churchId;
    }
}
