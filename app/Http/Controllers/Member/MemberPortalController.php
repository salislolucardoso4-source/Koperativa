<?php

declare(strict_types=1);

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanApplicationRequest;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\LoanProduct;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use App\Models\ShuMemberAllocation;
use App\Services\LoanWorkflowService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberPortalController extends Controller
{
    public function __construct(
        protected LoanWorkflowService $loanWorkflowService
    ) {}

    private function getLoggedInMember(): Member
    {
        $user = Auth::user();
        $member = Member::withoutGlobalScopes()->where('user_id', $user->id)->first();

        if (!$member) {
            abort(403, "Konta utilizadór ne'e seidauk liga ba dadus membru kooperativa nian.");
        }

        return $member;
    }

    public function dashboard(): View
    {
        $member = $this->getLoggedInMember();

        $savings = MemberSaving::withoutGlobalScopes()
            ->with('savingType')
            ->where('member_id', $member->id)
            ->get();

        $activeLoans = Loan::withoutGlobalScopes()
            ->with(['loanProduct', 'installments'])
            ->where('member_id', $member->id)
            ->whereIn('status', ['submitted', 'surveyed', 'approved', 'disbursed'])
            ->get();

        $recentTransactions = SavingTransaction::withoutGlobalScopes()
            ->whereIn('member_saving_id', $savings->pluck('id'))
            ->latest('transaction_date')
            ->take(8)
            ->get();

        $totalSavings = $savings->sum('balance');
        $totalLoanRemaining = $activeLoans->where('status', 'disbursed')->sum('remaining_principal');

        return view('member.dashboard', compact(
            'member',
            'savings',
            'activeLoans',
            'recentTransactions',
            'totalSavings',
            'totalLoanRemaining'
        ));
    }

    public function statement(int $savingId): View
    {
        $member = $this->getLoggedInMember();

        $saving = MemberSaving::withoutGlobalScopes()
            ->with(['savingType', 'member.branch'])
            ->where('member_id', $member->id)
            ->findOrFail($savingId);

        $transactions = SavingTransaction::withoutGlobalScopes()
            ->where('member_saving_id', $saving->id)
            ->orderBy('transaction_date', 'asc')
            ->get();

        return view('member.statement', compact('saving', 'transactions', 'member'));
    }

    public function loans(): View
    {
        $member = $this->getLoggedInMember();

        $loans = Loan::withoutGlobalScopes()
            ->with(['loanProduct', 'installments'])
            ->where('member_id', $member->id)
            ->latest()
            ->get();

        return view('member.loans', compact('member', 'loans'));
    }

    public function loanSchedule(int $loanId): View
    {
        $member = $this->getLoggedInMember();

        $loan = Loan::withoutGlobalScopes()
            ->with(['loanProduct', 'installments', 'collaterals'])
            ->where('member_id', $member->id)
            ->findOrFail($loanId);

        return view('member.loan_schedule', compact('loan', 'member'));
    }

    public function createLoanApplication(): View
    {
        $member = $this->getLoggedInMember();
        $products = LoanProduct::all();

        return view('member.apply_loan', compact('member', 'products'));
    }

    public function storeLoanApplication(Request $request): RedirectResponse
    {
        $member = $this->getLoggedInMember();

        $validated = $request->validate([
            'loan_product_id' => 'required|exists:loan_products,id',
            'principal_amount' => 'required|numeric|min:50',
            'tenor_months' => 'required|integer|min:1',
            'purpose' => 'required|string',
            'collateral_type' => 'required|in:sertifikadu_rai,bpkb_veikulu,konsignasaun_salariu,avalista',
            'collateral_owner' => 'required|string',
            'collateral_value' => 'required|numeric|min:0',
            'collateral_description' => 'nullable|string',
            'collateral_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        $collaterals = [
            [
                'type' => $validated['collateral_type'],
                'owner_name' => $validated['collateral_owner'],
                'estimated_value' => (float) $validated['collateral_value'],
                'description' => $validated['collateral_description'] ?? null,
                'document' => $request->file('collateral_document'),
            ]
        ];

        try {
            $loan = $this->loanWorkflowService->submitApplication([
                'member_id' => $member->id,
                'loan_product_id' => (int) $validated['loan_product_id'],
                'principal_amount' => (float) $validated['principal_amount'],
                'tenor_months' => (int) $validated['tenor_months'],
                'purpose' => $validated['purpose'],
                'branch_id' => $member->branch_id,
            ], $collaterals);

            return redirect()->route('member.loans')
                ->with('success', "Proposta kréditu {$loan->loan_number} submete ona! Ekipa kooperativa sei halo kontaktu ba etapa survey.");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function shu(): View
    {
        $member = $this->getLoggedInMember();

        $allocations = ShuMemberAllocation::with('distribution')
            ->where('member_id', $member->id)
            ->latest('id')
            ->get();

        $totalShuReceived = $allocations->where('is_paid', true)->sum('total_shu');

        return view('member.shu', compact('member', 'allocations', 'totalShuReceived'));
    }

    public function savingReceipt(int $trxId): View
    {
        $member = $this->getLoggedInMember();

        $trx = SavingTransaction::withoutGlobalScopes()
            ->with(['memberSaving.savingType', 'memberSaving.member.branch', 'creator'])
            ->whereHas('memberSaving', fn ($q) => $q->where('member_id', $member->id))
            ->findOrFail($trxId);

        return view('admin.savings.receipt', compact('trx'));
    }

    public function loanReceipt(int $installmentId): View
    {
        $member = $this->getLoggedInMember();

        $installment = LoanInstallment::withoutGlobalScopes()
            ->with(['loan.member.branch', 'loan.loanProduct', 'receiver'])
            ->whereHas('loan', fn ($q) => $q->where('member_id', $member->id))
            ->findOrFail($installmentId);

        return view('admin.loans.receipt', compact('installment'));
    }
}
