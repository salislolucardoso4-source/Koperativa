<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Repositories\Contracts\AccountingRepositoryInterface;
use App\Services\AccountingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function __construct(
        protected AccountingRepositoryInterface $accountingRepository,
        protected AccountingService $accountingService
    ) {}

    public function index(): View
    {
        $accounts = $this->accountingRepository->getAllAccounts();
        return view('admin.accounting.index', compact('accounts'));
    }

    public function journals(Request $request): View
    {
        $filters = [
            'journal_number' => $request->input('journal_number'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'branch_id' => $request->input('branch_id'),
        ];

        $journals = $this->accountingRepository->getJournalsPaginated(15, $filters);
        $branches = Branch::where('is_active', true)->get();

        return view('admin.accounting.journals', compact('journals', 'branches', 'filters'));
    }

    public function createJournal(): View
    {
        $accounts = $this->accountingRepository->getAllAccounts();
        $branches = Branch::where('is_active', true)->get();

        return view('admin.accounting.create_journal', compact('accounts', 'branches'));
    }

    public function storeJournal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'journal_date' => 'required|date',
            'description' => 'required|string|max:255',
            'entries' => 'required|array|min:2',
            'entries.*.coa_id' => 'required|exists:chart_of_accounts,id',
            'entries.*.debit' => 'required|numeric|min:0',
            'entries.*.credit' => 'required|numeric|min:0',
        ]);

        try {
            $journal = $this->accountingService->recordJournal(
                branchId: (int) $validated['branch_id'],
                date: $validated['journal_date'],
                description: $validated['description'],
                entries: $validated['entries'],
                referenceType: 'Manual',
                referenceId: null,
                createdBy: Auth::id()
            );

            return redirect()->route('admin.accounting.journals')
                ->with('success', "Jurnál {$journal->journal_number} grava ho susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function ledger(Request $request): View
    {
        $coaCode = $request->input('coa_code', '1-101');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $account = $this->accountingRepository->findByCode($coaCode) ?? ChartOfAccount::first();
        $accounts = $this->accountingRepository->getAllAccounts();

        $entries = $account ? $this->accountingRepository->getGeneralLedger($account->code, $startDate, $endDate) : collect();

        return view('admin.accounting.ledger', compact('account', 'accounts', 'entries', 'startDate', 'endDate'));
    }
}
