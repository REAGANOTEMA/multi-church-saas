<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\Church;
use App\Models\JournalEntry;
use App\Models\Pledge;
use App\Models\RecurringGiving;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->authorize($context);
        $church = Church::find($churchId);

        $stats = [
            'accounts' => ChartOfAccount::where('church_id', $churchId)->count(),
            'active_accounts' => ChartOfAccount::where('church_id', $churchId)->where('is_active', true)->count(),
            'posted_journals' => JournalEntry::where('church_id', $churchId)->where('status', 'posted')->count(),
            'draft_journals' => JournalEntry::where('church_id', $churchId)->where('status', 'draft')->count(),
            'unreconciled_bank' => DB::table('bank_transactions')->where('church_id', $churchId)->whereNull('reconciled_at')->count(),
            'pending_refunds' => DB::table('refunds')->where('church_id', $churchId)->where('status', 'pending')->count(),
            'pledge_total' => (float) DB::table('pledges')->where('church_id', $churchId)->sum('amount'),
            'pledge_balance' => (float) DB::table('pledges')->where('church_id', $churchId)->sum('balance'),
            'active_recurring' => RecurringGiving::where('church_id', $churchId)->where('status', 'active')->count(),
        ];

        $pledges = Pledge::where('church_id', $churchId)
            ->with('member')
            ->orderByDesc('pledged_at')
            ->limit(8)
            ->get();

        $recurringRuns = $this->recurringRuns($churchId, 8);

        return view('finance.index', compact('church', 'stats', 'pledges', 'recurringRuns'));
    }

    public function accounts(Request $request, TenantContext $context)
    {
        $churchId = $this->authorize($context);
        $search = $request->string('search')->toString();

        $accounts = ChartOfAccount::where('church_id', $churchId)
            ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            }))
            ->orderBy('code')
            ->paginate(30)
            ->withQueryString();

        return view('finance.accounts', [
            'church' => Church::find($churchId),
            'accounts' => $accounts,
            'search' => $search,
        ]);
    }

    public function journals(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        $entries = JournalEntry::where('church_id', $churchId)
            ->with('lines')
            ->orderByDesc('entry_date')
            ->paginate(20);

        $accountNames = ChartOfAccount::where('church_id', $churchId)->pluck('name', 'id');

        return view('finance.journals', [
            'church' => Church::find($churchId),
            'entries' => $entries,
            'accountNames' => $accountNames,
        ]);
    }

    public function bank(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        $transactions = DB::table('bank_transactions')
            ->where('church_id', $churchId)
            ->orderByDesc('transaction_date')
            ->paginate(25);

        $totals = DB::table('bank_transactions')
            ->where('church_id', $churchId)
            ->selectRaw('SUM(CASE WHEN direction = ? THEN amount ELSE 0 END) as money_in, SUM(CASE WHEN direction = ? THEN amount ELSE 0 END) as money_out', ['in', 'out'])
            ->first();

        $accounts = ChartOfAccount::where('church_id', $churchId)->pluck('name', 'id');

        return view('finance.bank', [
            'church' => Church::find($churchId),
            'transactions' => $transactions,
            'totals' => $totals,
            'accounts' => $accounts,
        ]);
    }

    public function refunds(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        $refunds = DB::table('refunds')
            ->join('payment_transactions', 'payment_transactions.id', '=', 'refunds.payment_transaction_id')
            ->where('refunds.church_id', $churchId)
            ->where('payment_transactions.church_id', $churchId)
            ->select([
                'refunds.id',
                'refunds.amount',
                'refunds.currency',
                'refunds.reason',
                'refunds.provider_reference',
                'refunds.status',
                'refunds.created_at',
                'payment_transactions.reference as transaction_reference',
                'payment_transactions.type as transaction_type',
            ])
            ->orderByDesc('refunds.created_at')
            ->paginate(25);

        $summary = [
            'pending' => (float) DB::table('refunds')->where('church_id', $churchId)->where('status', 'pending')->sum('amount'),
            'completed' => (float) DB::table('refunds')->where('church_id', $churchId)->where('status', 'completed')->sum('amount'),
        ];

        return view('finance.refunds', [
            'church' => Church::find($churchId),
            'refunds' => $refunds,
            'summary' => $summary,
        ]);
    }

    public function pledges(TenantContext $context)
    {
        $churchId = $this->authorize($context);

        return view('finance.index', [
            'church' => Church::find($churchId),
            'stats' => [
                'pledge_total' => (float) DB::table('pledges')->where('church_id', $churchId)->sum('amount'),
                'pledge_balance' => (float) DB::table('pledges')->where('church_id', $churchId)->sum('balance'),
            ],
            'pledges' => Pledge::where('church_id', $churchId)->with('member')->orderByDesc('pledged_at')->get(),
            'recurringRuns' => $this->recurringRuns($churchId, 50),
        ]);
    }

    protected function recurringRuns(int $churchId, int $limit)
    {
        return DB::table('recurring_giving_runs')
            ->join('recurring_givings', 'recurring_givings.id', '=', 'recurring_giving_runs.recurring_giving_id')
            ->where('recurring_giving_runs.church_id', $churchId)
            ->where('recurring_givings.church_id', $churchId)
            ->select([
                'recurring_giving_runs.id',
                'recurring_giving_runs.due_at',
                'recurring_giving_runs.status',
                'recurring_giving_runs.provider_reference',
                'recurring_giving_runs.processed_at',
                'recurring_givings.category',
                'recurring_givings.amount',
                'recurring_givings.currency',
                'recurring_givings.frequency',
            ])
            ->orderByDesc('recurring_giving_runs.due_at')
            ->limit($limit)
            ->get();
    }

    protected function authorize(TenantContext $context): int
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $allowed = [
            'super_admin',
            'senior_pastor',
            'church_admin',
            'finance_director',
            'treasurer',
            'accountant',
        ];

        abort_unless($user->hasAnyRole($allowed), 403);

        $churchId = $context->id() ?: $user->church_id;
        abort_unless($churchId, 403);

        return (int) $churchId;
    }
}
