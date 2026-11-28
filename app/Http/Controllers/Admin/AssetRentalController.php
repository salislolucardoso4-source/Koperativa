<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CooperativeAsset;
use App\Models\Member;
use App\Models\RentalTransaction;
use App\Services\AssetRentalService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssetRentalController extends Controller
{
    public function __construct(
        protected AssetRentalService $assetRentalService
    ) {}

    // -------------------------------------------------------------
    // Assets CRUD
    // -------------------------------------------------------------
    public function index(Request $request): View
    {
        $assets = CooperativeAsset::with('branch')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        $rentals = RentalTransaction::with(['asset', 'member', 'branch'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.assets.index', compact('assets', 'rentals'));
    }

    public function createAsset(): View
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.assets.create', compact('branches'));
    }

    public function storeAsset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'required|numeric|min:0',
            'rental_rate_daily' => 'required|numeric|min:0',
            'rental_rate_hourly' => 'nullable|numeric|min:0',
            'condition' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        $branch = Branch::findOrFail($validated['branch_id']);
        $cleanCode = str_replace('-', '', strtoupper($branch->code));
        $assetCode = 'AST-' . $cleanCode . '-' . rand(1000, 9999);

        CooperativeAsset::create([
            ...$validated,
            'asset_code' => $assetCode,
            'rental_rate_hourly' => $validated['rental_rate_hourly'] ?? 0.00,
            'status' => 'available',
        ]);

        return redirect()->route('admin.assets.index')->with('success', "Aset {$validated['name']} grava ho susesu!");
    }

    public function editAsset(int $id): View
    {
        $asset = CooperativeAsset::findOrFail($id);
        $branches = Branch::where('is_active', true)->get();
        return view('admin.assets.edit', compact('asset', 'branches'));
    }

    public function updateAsset(Request $request, int $id): RedirectResponse
    {
        $asset = CooperativeAsset::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'required|numeric|min:0',
            'rental_rate_daily' => 'required|numeric|min:0',
            'rental_rate_hourly' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance,damaged,disposed',
            'condition' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        $asset->update($validated);

        return redirect()->route('admin.assets.index')->with('success', "Dadus aset {$asset->asset_code} atualiza ho susesu!");
    }

    // -------------------------------------------------------------
    // Rentals Management
    // -------------------------------------------------------------
    public function rentalIndex(Request $request): View
    {
        $rentals = RentalTransaction::with(['asset', 'member', 'branch', 'creator'])
            ->when($request->filled('rental_status'), fn ($q) => $q->where('rental_status', $request->rental_status))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->payment_status))
            ->latest()
            ->paginate(15);

        return view('admin.rentals.index', compact('rentals'));
    }

    public function createRental(): View
    {
        $assets = CooperativeAsset::where('status', 'available')->get();
        $members = Member::where('status', 'active')->orderBy('full_name')->get();
        $branches = Branch::where('is_active', true)->get();

        return view('admin.rentals.create', compact('assets', 'members', 'branches'));
    }

    public function storeRental(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'asset_id' => 'required|exists:cooperative_assets,id',
            'member_id' => 'nullable|exists:members,id',
            'renter_name' => 'required|string|max:255',
            'renter_phone' => 'required|string|max:50',
            'renter_identity_number' => 'nullable|string|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'rate_type' => 'required|in:daily,hourly',
            'duration_units' => 'required|numeric|min:1',
            'deposit_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'initial_paid' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer',
            'notes' => 'nullable|string',
        ]);

        try {
            $rental = $this->assetRentalService->createRental($validated, Auth::id());

            return redirect()->route('admin.rentals.show', $rental->id)
                ->with('success', "Transasaun aluguer {$rental->invoice_number} rejista ona ho susesu!");
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function showRental(int $id): View
    {
        $rental = RentalTransaction::with(['asset', 'member', 'branch', 'creator'])->findOrFail($id);
        return view('admin.rentals.show', compact('rental'));
    }

    public function payRental(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        try {
            $rental = $this->assetRentalService->receivePayment($id, (float) $request->amount, Auth::id());

            return redirect()->route('admin.rentals.show', $rental->id)
                ->with('success', "Pagamentu aluguer sebesar \$" . number_format((float) $request->amount, 2) . " rejista ho susesu!");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function completeRental(int $id): RedirectResponse
    {
        try {
            $rental = $this->assetRentalService->completeRental($id);
            return redirect()->route('admin.rentals.show', $rental->id)
                ->with('success', "Aluguer finaliza ona no aset fila fali ba disponivel!");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function receiptRental(int $id): View
    {
        $rental = RentalTransaction::with(['asset', 'member', 'branch', 'creator'])->findOrFail($id);
        return view('admin.rentals.receipt', compact('rental'));
    }
}
