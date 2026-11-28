<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\LoanStatus;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use App\Repositories\Contracts\LoanRepositoryInterface;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Repositories\Contracts\SavingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected MemberRepositoryInterface $memberRepository,
        protected SavingRepositoryInterface $savingRepository,
        protected LoanRepositoryInterface $loanRepository
    ) {}

    public function index(Request $request): View
    {
        $user = Auth::user();
        $isSuperAdmin = method_exists($user, 'hasRole') && $user->hasRole('super_admin');

        $activeBranchId = $isSuperAdmin ? session('active_branch_id') : $user->branch_id;
        $branchFilterId = (!empty($activeBranchId) && $activeBranchId !== 'all') ? (int) $activeBranchId : null;

        // Info boxes stats
        $totalActiveMembers = $this->memberRepository->countActive($branchFilterId);
        $totalSavingsBalance = $this->savingRepository->getTotalBalance($branchFilterId);
        $totalLoanPortfolio = $this->loanRepository->getTotalActivePortfolio($branchFilterId);
        $nplRatio = $this->loanRepository->getNplRatio($branchFilterId);

        // Chart.js: 12 months comparison Deposits vs Disbursements
        $chartLabels = [];
        $depositsData = [];
        $disbursementsData = [];

        $now = Carbon::now();
        for ($i = 11; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $year = (int) $monthDate->format('Y');
            $month = (int) $monthDate->format('m');
            $chartLabels[] = $monthDate->format('M Y');

            // Deposits
            $depQuery = SavingTransaction::where('type', 'deposit')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $month);
            if ($branchFilterId) {
                $depQuery->where('branch_id', $branchFilterId);
            }
            $depositsData[] = round((float) $depQuery->sum('amount'), 2);

            // Loan Disbursements
            $loanQuery = Loan::whereIn('status', [LoanStatus::DISBURSED->value, LoanStatus::PAID_OFF->value])
                ->whereYear('disbursed_at', $year)
                ->whereMonth('disbursed_at', $month);
            if ($branchFilterId) {
                $loanQuery->where('branch_id', $branchFilterId);
            }
            $disbursementsData[] = round((float) $loanQuery->sum('principal_amount'), 2);
        }

        // Recent Savings Transactions
        $recentTransactionsQuery = SavingTransaction::with(['memberSaving.member', 'branch'])
            ->latest('transaction_date')
            ->take(6);
        if ($branchFilterId) {
            $recentTransactionsQuery->where('branch_id', $branchFilterId);
        }
        $recentTransactions = $recentTransactionsQuery->get();

        // Recent Loans
        $recentLoansQuery = Loan::with(['member', 'loanProduct', 'branch'])
            ->latest()
            ->take(5);
        if ($branchFilterId) {
            $recentLoansQuery->where('branch_id', $branchFilterId);
        }
        $recentLoans = $recentLoansQuery->get();

        $branches = Branch::where('is_active', true)->get();
        $currentBranch = $branchFilterId ? Branch::find($branchFilterId) : null;

        return view('admin.dashboard', compact(
            'totalActiveMembers',
            'totalSavingsBalance',
            'totalLoanPortfolio',
            'nplRatio',
            'chartLabels',
            'depositsData',
            'disbursementsData',
            'recentTransactions',
            'recentLoans',
            'branches',
            'currentBranch',
            'isSuperAdmin'
        ));
    }

    public function switchBranch(Request $request): RedirectResponse
    {
        $branchId = $request->input('branch_id');

        if ($branchId === 'all' || empty($branchId)) {
            session()->forget('active_branch_id');
        } else {
            session(['active_branch_id' => (int) $branchId]);
        }

        return redirect()->back()->with('success', 'Sukursál atuál atualiza ho susesu!');
    }
}
