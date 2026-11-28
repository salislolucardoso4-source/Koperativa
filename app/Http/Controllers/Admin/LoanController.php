<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CollectibilityStatus;
use App\Enums\LoanStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PayInstallmentRequest;
use App\Http\Requests\StoreLoanApplicationRequest;
use App\Models\Branch;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\LoanProduct;
use App\Models\Member;
use App\Repositories\Contracts\LoanRepositoryInterface;
use App\Services\LoanWorkflowService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function __construct(
        protected LoanRepositoryInterface $loanRepository,
        protected LoanWorkflowService $loanWorkflowService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->input('search'),
            'status' => $request->input('status'),
            'collectibility' => $request->input('collectibility'),
            'branch_id' => $request->input('branch_id'),
        ];

        $loans = $this->loanRepository->getAllPaginated(15, $filters);
        $branches = Branch::where('is_active', true)->get();
        $statuses = LoanStatus::cases();
        $collectibilities = CollectibilityStatus::cases();

        return view('admin.loans.index', compact('loans', 'branches', 'statuses', 'collectibilities', 'filters'));
    }

    public function create(): View
    {
        $members = Member::where('status', 'active')->get();
        $products = LoanProduct::all();

        return view('admin.loans.create', compact('members', 'products'));
    }

    public function store(StoreLoanApplicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $collaterals = $request->input('collaterals', []);

        // Process collateral files if present
        if ($request->hasFile('collaterals')) {
            $files = $request->file('collaterals');
            foreach ($files as $index => $fileArray) {
                if (!empty($fileArray['document'])) {
                    $collaterals[$index]['document'] = $fileArray['document'];
                }
            }
        }

        try {
            $loan = $this->loanWorkflowService->submitApplication($data, $collaterals);

            return redirect()->route('admin.loans.show', $loan->id)
                ->with('success', "Proposta kréditu {$loan->loan_number} submete ho susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id): View
    {
        $loan = $this->loanRepository->findById($id);
        if (!$loan) {
            abort(404, 'Dadus kréditu la hetan.');
        }

        return view('admin.loans.show', compact('loan'));
    }

    public function survey(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);

        try {
            $this->loanWorkflowService->surveyLoan($loan, Auth::id());
            return redirect()->back()->with('success', 'Kréditu marka ona hanesan analizadu / surveyed!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function approve(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);

        try {
            $this->loanWorkflowService->approveLoan($loan, Auth::id());
            return redirect()->back()->with('success', 'Kréditu hetan ona aprovasaun!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);

        try {
            $this->loanWorkflowService->rejectLoan($loan);
            return redirect()->back()->with('warning', 'Kréditu rejeitadu.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function disburse(int $id): RedirectResponse
    {
        $loan = Loan::findOrFail($id);

        try {
            $this->loanWorkflowService->disburseLoan($loan, Auth::id());
            return redirect()->back()->with('success', "Kréditu {$loan->loan_number} dezemborsa ona ho susesu! Jadwál prestasaun no jurnál kontabilidade jera ona.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function payInstallment(PayInstallmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $installment = $this->loanWorkflowService->payInstallment(
                installmentId: (int) $data['installment_id'],
                paymentAmount: (float) $data['amount'],
                receivedBy: Auth::id()
            );

            return redirect()->route('admin.loans.receipt', $installment->id)
                ->with('success', "Pagamentu prestasaun #{$installment->installment_number} montante \${$data['amount']} susesu!");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function receipt(int $installmentId, Request $request): View
    {
        $installment = LoanInstallment::with(['loan.member.branch', 'loan.loanProduct', 'receiver'])
            ->findOrFail($installmentId);

        $format = $request->query('format', 'thermal'); // 'thermal' (80mm) or 'a4'

        return view('admin.loans.receipt', compact('installment', 'format'));
    }
}
