<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShuDistributionRequest;
use App\Models\Branch;
use App\Models\ShuDistribution;
use App\Services\ShuDistributionService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShuController extends Controller
{
    public function __construct(
        protected ShuDistributionService $shuDistributionService
    ) {}

    public function index(): View
    {
        $distributions = ShuDistribution::with(['branch', 'creator', 'allocations'])
            ->latest('fiscal_year')
            ->paginate(15);

        return view('admin.shu.index', compact('distributions'));
    }

    public function create(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $currentYear = (int) date('Y');

        return view('admin.shu.create', compact('branches', 'currentYear'));
    }

    public function store(StoreShuDistributionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $distribution = $this->shuDistributionService->calculateShu(
                fiscalYear: (int) $data['fiscal_year'],
                netProfit: (float) $data['total_net_profit'],
                savingPoolPercent: (float) $data['member_saving_pool_percent'],
                loanPoolPercent: (float) $data['member_loan_pool_percent'],
                reserveFundPercent: (float) $data['reserve_fund_percent'],
                branchId: !empty($data['branch_id']) ? (int) $data['branch_id'] : null,
                createdBy: Auth::id()
            );

            return redirect()->route('admin.shu.show', $distribution->id)
                ->with('success', "Kalkulasaun esboso SHU Tinan Fiskál {$distribution->fiscal_year} susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id): View
    {
        $distribution = ShuDistribution::with(['branch', 'creator', 'allocations.member.branch'])
            ->findOrFail($id);

        return view('admin.shu.show', compact('distribution'));
    }

    public function finalize(int $id): RedirectResponse
    {
        $distribution = ShuDistribution::findOrFail($id);

        if ($distribution->status === 'distributed') {
            return redirect()->back()->with('warning', 'SHU ne\'e distribui ona uluk.');
        }

        try {
            $this->shuDistributionService->finalizeDistribution($distribution);

            return redirect()->route('admin.shu.show', $distribution->id)
                ->with('success', "SHU Tinan Fiskál {$distribution->fiscal_year} finaliza no transfere ona ba konta poupança voluntária membru sira!");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
