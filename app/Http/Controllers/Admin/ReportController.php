<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\AccountType;
use App\Enums\CollectibilityStatus;
use App\Enums\LoanStatus;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\CooperativeAsset;
use App\Models\JournalDetail;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\MemberSaving;
use App\Models\RentalTransaction;
use App\Models\SavingTransaction;
use App\Models\SavingType;
use App\Models\ShuDistribution;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index');
    }

    /**
     * Neraca (Balance Sheet): Assets = Liabilities + Equity
     */
    public function balanceSheet(Request $request): View
    {
        $asOfDate = $request->input('as_of_date', Carbon::today()->toDateString());
        $branchId = $request->input('branch_id');

        $query = JournalDetail::with('chartOfAccount')
            ->whereHas('journal', function ($q) use ($asOfDate, $branchId) {
                $q->whereDate('journal_date', '<=', $asOfDate);
                if ($branchId) {
                    $q->where('branch_id', $branchId);
                }
            });

        $details = $query->get();

        // Group balances by AccountType
        $grouped = [
            AccountType::ASSET->value => [],
            AccountType::LIABILITY->value => [],
            AccountType::EQUITY->value => [],
        ];

        $totals = [
            AccountType::ASSET->value => 0.0,
            AccountType::LIABILITY->value => 0.0,
            AccountType::EQUITY->value => 0.0,
        ];

        $accounts = ChartOfAccount::whereIn('type', [
            AccountType::ASSET,
            AccountType::LIABILITY,
            AccountType::EQUITY,
        ])->orderBy('code')->get();

        foreach ($accounts as $acc) {
            $accDetails = $details->where('coa_id', $acc->id);
            $totalDebit = (float) $accDetails->sum('debit');
            $totalCredit = (float) $accDetails->sum('credit');

            $balance = $acc->normal_balance === 'debit'
                ? ($totalDebit - $totalCredit)
                : ($totalCredit - $totalDebit);

            if (abs($balance) > 0.001 || $acc->is_system) {
                $typeKey = $acc->type->value;
                $grouped[$typeKey][] = [
                    'code' => $acc->code,
                    'name' => $acc->name,
                    'balance' => $balance,
                ];
                $totals[$typeKey] += $balance;
            }
        }

        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.balance_sheet', compact(
            'grouped',
            'totals',
            'asOfDate',
            'branchId',
            'branches'
        ));
    }

    /**
     * Laporan Laba Rugi (Income Statement): Revenue - Expenses = Net Surplus (SHU)
     */
    public function incomeStatement(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfYear()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());
        $branchId = $request->input('branch_id');

        $query = JournalDetail::with('chartOfAccount')
            ->whereHas('journal', function ($q) use ($startDate, $endDate, $branchId) {
                $q->whereDate('journal_date', '>=', $startDate)
                  ->whereDate('journal_date', '<=', $endDate);
                if ($branchId) {
                    $q->where('branch_id', $branchId);
                }
            });

        $details = $query->get();

        $revenues = [];
        $expenses = [];
        $totalRevenue = 0.0;
        $totalExpense = 0.0;

        $accounts = ChartOfAccount::whereIn('type', [
            AccountType::REVENUE,
            AccountType::EXPENSE,
        ])->orderBy('code')->get();

        foreach ($accounts as $acc) {
            $accDetails = $details->where('coa_id', $acc->id);
            $totalDebit = (float) $accDetails->sum('debit');
            $totalCredit = (float) $accDetails->sum('credit');

            $balance = $acc->type === AccountType::REVENUE
                ? ($totalCredit - $totalDebit)
                : ($totalDebit - $totalCredit);

            if ($balance > 0 || $acc->is_system) {
                if ($acc->type === AccountType::REVENUE) {
                    $revenues[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $balance];
                    $totalRevenue += $balance;
                } else {
                    $expenses[] = ['code' => $acc->code, 'name' => $acc->name, 'amount' => $balance];
                    $totalExpense += $balance;
                }
            }
        }

        $netProfit = $totalRevenue - $totalExpense;
        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.income_statement', compact(
            'revenues',
            'expenses',
            'totalRevenue',
            'totalExpense',
            'netProfit',
            'startDate',
            'endDate',
            'branchId',
            'branches'
        ));
    }

    /**
     * Laporan Arus Kas (Cash Flow)
     */
    public function cashFlow(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());
        $branchId = $request->input('branch_id');

        // Cash COA: 1-101 and 1-102
        $cashCoaIds = ChartOfAccount::whereIn('code', ['1-101', '1-102'])->pluck('id');

        $inflowDetails = JournalDetail::with('journal')
            ->whereIn('coa_id', $cashCoaIds)
            ->where('debit', '>', 0)
            ->whereHas('journal', function ($q) use ($startDate, $endDate, $branchId) {
                $q->whereDate('journal_date', '>=', $startDate)
                  ->whereDate('journal_date', '<=', $endDate);
                if ($branchId) {
                    $q->where('branch_id', $branchId);
                }
            })->get();

        $outflowDetails = JournalDetail::with('journal')
            ->whereIn('coa_id', $cashCoaIds)
            ->where('credit', '>', 0)
            ->whereHas('journal', function ($q) use ($startDate, $endDate, $branchId) {
                $q->whereDate('journal_date', '>=', $startDate)
                  ->whereDate('journal_date', '<=', $endDate);
                if ($branchId) {
                    $q->where('branch_id', $branchId);
                }
            })->get();

        $totalInflow = (float) $inflowDetails->sum('debit');
        $totalOutflow = (float) $outflowDetails->sum('credit');
        $netCashFlow = $totalInflow - $totalOutflow;

        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.cash_flow', compact(
            'inflowDetails',
            'outflowDetails',
            'totalInflow',
            'totalOutflow',
            'netCashFlow',
            'startDate',
            'endDate',
            'branches',
            'branchId'
        ));
    }

    /**
     * Rekapitulasi Simpanan Anggota
     */
    public function savingsRecap(Request $request): View
    {
        $branchId = $request->input('branch_id');

        $savingTypes = SavingType::withCount(['memberSavings' => function ($q) use ($branchId) {
            if ($branchId) {
                $q->where('branch_id', $branchId);
            }
        }])->get();

        $recap = [];
        $totalAllSavings = 0.0;
        $totalAccounts = 0;

        foreach ($savingTypes as $type) {
            $sumQuery = MemberSaving::where('saving_type_id', $type->id);
            if ($branchId) {
                $sumQuery->where('branch_id', $branchId);
            }
            $balance = (float) $sumQuery->sum('balance');

            $recap[] = [
                'type' => $type,
                'accounts_count' => $type->member_savings_count,
                'total_balance' => $balance,
            ];

            $totalAllSavings += $balance;
            $totalAccounts += $type->member_savings_count;
        }

        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.savings_recap', compact(
            'recap',
            'totalAllSavings',
            'totalAccounts',
            'branches',
            'branchId'
        ));
    }

    /**
     * Rekapitulasi Pinjaman Anggota
     */
    public function loansRecap(Request $request): View
    {
        $branchId = $request->input('branch_id');

        $query = Loan::with(['member', 'loanProduct', 'branch']);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $loans = $query->get();

        $totalDisbursed = (float) $loans->whereIn('status', [LoanStatus::DISBURSED, LoanStatus::PAID_OFF])->sum('principal_amount');
        $totalRemaining = (float) $loans->where('status', LoanStatus::DISBURSED)->sum('remaining_principal');
        $totalInterest = (float) $loans->whereIn('status', [LoanStatus::DISBURSED, LoanStatus::PAID_OFF])->sum('total_interest');
        $activeLoansCount = $loans->where('status', LoanStatus::DISBURSED)->count();
        $paidOffCount = $loans->where('status', LoanStatus::PAID_OFF)->count();

        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.loans_recap', compact(
            'loans',
            'totalDisbursed',
            'totalRemaining',
            'totalInterest',
            'activeLoansCount',
            'paidOffCount',
            'branches',
            'branchId'
        ));
    }

    /**
     * Laporan NPL & Kolektibilitas
     */
    public function nplReport(Request $request): View
    {
        $branchId = $request->input('branch_id');

        $query = Loan::with(['member', 'loanProduct', 'branch'])
            ->where('status', LoanStatus::DISBURSED);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $activeLoans = $query->get();
        $totalPortfolio = (float) $activeLoans->sum('remaining_principal');

        $grouped = [
            CollectibilityStatus::LANCAR->value => ['count' => 0, 'principal' => 0.0, 'name' => 'Kolektibilitas 1 (Lancar / 0-30 Hari)'],
            CollectibilityStatus::DALAM_PERHATIAN_KHUSUS->value => ['count' => 0, 'principal' => 0.0, 'name' => 'Kolektibilitas 2 (Dalam Perhatian Khusus / 31-90 Hari)'],
            CollectibilityStatus::KURANG_LANCAR->value => ['count' => 0, 'principal' => 0.0, 'name' => 'Kolektibilitas 3 (Kurang Lancar / 91-120 Hari)'],
            CollectibilityStatus::DIRAGUKAN->value => ['count' => 0, 'principal' => 0.0, 'name' => 'Kolektibilitas 4 (Diragukan / 121-180 Hari)'],
            CollectibilityStatus::MACET->value => ['count' => 0, 'principal' => 0.0, 'name' => 'Kolektibilitas 5 (Macet / > 180 Hari)'],
        ];

        foreach ($activeLoans as $loan) {
            $status = $loan->collectibility->value ?? CollectibilityStatus::LANCAR->value;
            if (isset($grouped[$status])) {
                $grouped[$status]['count']++;
                $grouped[$status]['principal'] += (float) $loan->remaining_principal;
            }
        }

        // NPL is Kol 3 + Kol 4 + Kol 5
        $nplPrincipal = $grouped[CollectibilityStatus::KURANG_LANCAR->value]['principal']
            + $grouped[CollectibilityStatus::DIRAGUKAN->value]['principal']
            + $grouped[CollectibilityStatus::MACET->value]['principal'];

        $nplRatio = $totalPortfolio > 0 ? round(($nplPrincipal / $totalPortfolio) * 100, 2) : 0.00;

        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.npl_report', compact(
            'grouped',
            'totalPortfolio',
            'nplPrincipal',
            'nplRatio',
            'branches',
            'branchId'
        ));
    }

    /**
     * Laporan Aset & Sewa
     */
    public function assetRentalReport(Request $request): View
    {
        $branchId = $request->input('branch_id');

        $assets = CooperativeAsset::with(['rentals', 'branch'])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->get();

        $totalAssetCost = (float) $assets->sum('purchase_cost');
        $totalRentalIncome = (float) RentalTransaction::when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereIn('payment_status', ['paid', 'partially_paid'])
            ->sum('paid_amount');

        $rentalsCount = RentalTransaction::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->count();

        $branches = Branch::where('is_active', true)->get();

        return view('admin.reports.asset_rental_report', compact(
            'assets',
            'totalAssetCost',
            'totalRentalIncome',
            'rentalsCount',
            'branches',
            'branchId'
        ));
    }

    /**
     * Laporan SHU
     */
    public function shuReport(Request $request): View
    {
        $distributions = ShuDistribution::with(['branch', 'creator', 'allocations.member'])
            ->latest('fiscal_year')
            ->get();

        return view('admin.reports.shu_report', compact('distributions'));
    }
}
