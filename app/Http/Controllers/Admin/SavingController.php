<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSavingTransactionRequest;
use App\Models\Branch;
use App\Models\Member;
use App\Models\MemberSaving;
use App\Models\SavingTransaction;
use App\Models\SavingType;
use App\Repositories\Contracts\SavingRepositoryInterface;
use App\Services\SavingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SavingController extends Controller
{
    public function __construct(
        protected SavingRepositoryInterface $savingRepository,
        protected SavingService $savingService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->input('search'),
            'saving_type_id' => $request->input('saving_type_id'),
            'status' => $request->input('status'),
            'branch_id' => $request->input('branch_id'),
        ];

        $savings = $this->savingRepository->getAllPaginated(15, $filters);
        $savingTypes = SavingType::all();
        $branches = Branch::where('is_active', true)->get();

        return view('admin.savings.index', compact('savings', 'savingTypes', 'branches', 'filters'));
    }

    public function show(int $id): View
    {
        $saving = $this->savingRepository->findById($id);
        if (!$saving) {
            abort(404, 'Konta poupança la hetan.');
        }

        $transactions = $this->savingRepository->getTransactions($saving->id, 20);

        return view('admin.savings.show', compact('saving', 'transactions'));
    }

    public function createDeposit(Request $request): View
    {
        $selectedSavingId = $request->input('saving_id');
        $selectedSaving = $selectedSavingId ? MemberSaving::with(['member', 'savingType'])->find($selectedSavingId) : null;
        $savings = MemberSaving::with(['member', 'savingType'])->where('status', 'active')->get();
        $savingTypes = SavingType::orderBy('id')->get();

        return view('admin.savings.deposit', compact('savings', 'selectedSaving', 'savingTypes'));
    }

    public function storeDeposit(StoreSavingTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $trx = $this->savingService->deposit(
                memberSavingId: (int) $data['member_saving_id'],
                amount: (float) $data['amount'],
                note: $data['reference_note'] ?? null,
                userId: Auth::id()
            );

            return redirect()->route('admin.savings.receipt', $trx->id)
                ->with('success', "Depózitu \${$trx->amount} ba konta {$trx->memberSaving->account_number} susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function createWithdrawal(Request $request): View
    {
        $selectedSavingId = $request->input('saving_id');
        $selectedSaving = $selectedSavingId ? MemberSaving::with(['member', 'savingType'])->find($selectedSavingId) : null;
        $savings = MemberSaving::with(['member', 'savingType'])
            ->where('status', 'active')
            ->whereHas('savingType', fn ($q) => $q->where('is_withdrawable', true))
            ->get();

        return view('admin.savings.withdrawal', compact('savings', 'selectedSaving'));
    }

    public function storeWithdrawal(StoreSavingTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $trx = $this->savingService->withdraw(
                memberSavingId: (int) $data['member_saving_id'],
                amount: (float) $data['amount'],
                note: $data['reference_note'] ?? null,
                userId: Auth::id()
            );

            return redirect()->route('admin.savings.receipt', $trx->id)
                ->with('success', "Levantamentu \${$trx->amount} husi konta {$trx->memberSaving->account_number} susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function createTermDeposit(): View
    {
        $members = Member::where('status', 'active')->get();
        $termProduct = SavingType::where('code', 'BERJANGKA')->first();

        return view('admin.savings.term_deposit', compact('members', 'termProduct'));
    }

    public function storeTermDeposit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'saving_type_id' => 'required|exists:saving_types,id',
            'initial_deposit' => 'required|numeric|min:100',
            'tenor_months' => 'required|integer|in:3,6,12,24,36',
        ]);

        try {
            $account = $this->savingService->openTermDeposit(
                memberId: (int) $validated['member_id'],
                savingTypeId: (int) $validated['saving_type_id'],
                initialDeposit: (float) $validated['initial_deposit'],
                tenorMonths: (int) $validated['tenor_months'],
                userId: Auth::id()
            );

            return redirect()->route('admin.savings.show', $account->id)
                ->with('success', "Depózitu a Prazu (Berjangka) ho Númeru: {$account->account_number} loke ho susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function receipt(int $id, Request $request): View
    {
        $transaction = SavingTransaction::with(['memberSaving.member.branch', 'memberSaving.savingType', 'creator', 'branch'])
            ->findOrFail($id);

        $format = $request->query('format', 'thermal'); // 'thermal' (80mm) or 'a4'

        return view('admin.savings.receipt', compact('transaction', 'format'));
    }
}
