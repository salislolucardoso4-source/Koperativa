<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Branch;
use App\Models\CooperativeAsset;
use App\Models\RentalTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AssetRentalService
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Create an asset rental invoice/contract.
     */
    public function createRental(array $data, ?int $userId = null): RentalTransaction
    {
        $userId = $userId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($data, $userId) {
            /** @var CooperativeAsset $asset */
            $asset = CooperativeAsset::where('id', $data['asset_id'])->lockForUpdate()->firstOrFail();

            if ($asset->status !== 'available') {
                throw new InvalidArgumentException("Aset '{$asset->name}' la disponivel ba aluga (status: {$asset->status}).");
            }

            $branchId = (int) ($data['branch_id'] ?? $asset->branch_id);
            $branch = Branch::findOrFail($branchId);
            $cleanCode = str_replace('-', '', strtoupper($branch->code));
            $invoiceNumber = 'INV-RNT-' . $cleanCode . '-' . Carbon::now()->format('Ymd') . '-' . rand(1000, 9999);

            $rateType = $data['rate_type'] ?? 'daily';
            $durationUnits = (float) ($data['duration_units'] ?? 1.0);
            $ratePerUnit = $rateType === 'hourly' ? (float) $asset->rental_rate_hourly : (float) $asset->rental_rate_daily;

            $rentalFee = round($durationUnits * $ratePerUnit, 2);
            $depositAmount = round((float) ($data['deposit_amount'] ?? 0.0), 2);
            $discountAmount = round((float) ($data['discount_amount'] ?? 0.0), 2);
            $totalAmount = round(max(0.0, $rentalFee + $depositAmount - $discountAmount), 2);
            $initialPaid = round((float) ($data['initial_paid'] ?? 0.0), 2);

            $paymentStatus = 'unpaid';
            if ($initialPaid >= $totalAmount && $totalAmount > 0) {
                $paymentStatus = 'paid';
            } elseif ($initialPaid > 0) {
                $paymentStatus = 'partially_paid';
            }

            $rental = RentalTransaction::create([
                'branch_id' => $branchId,
                'asset_id' => $asset->id,
                'member_id' => $data['member_id'] ?? null,
                'invoice_number' => $invoiceNumber,
                'renter_type' => !empty($data['member_id']) ? 'member' : 'non_member',
                'renter_name' => $data['renter_name'],
                'renter_phone' => $data['renter_phone'],
                'renter_identity_number' => $data['renter_identity_number'] ?? null,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'duration_units' => $durationUnits,
                'rate_type' => $rateType,
                'rate_per_unit' => $ratePerUnit,
                'rental_fee' => $rentalFee,
                'deposit_amount' => $depositAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => $initialPaid,
                'payment_status' => $paymentStatus,
                'rental_status' => 'active',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            // Update asset status
            $asset->update(['status' => 'rented']);

            // Auto-journaling if initial payment made
            if ($initialPaid > 0.0) {
                $rentalPortion = min($initialPaid, max(0.0, $rentalFee - $discountAmount));
                $depositPortion = max(0.0, $initialPaid - $rentalPortion);

                $this->accountingService->recordAssetRentalPayment(
                    branchId: $branchId,
                    rentalPaid: $rentalPortion,
                    depositPaid: $depositPortion,
                    invoiceNumber: $invoiceNumber,
                    rentalId: $rental->id,
                    renterName: $rental->renter_name,
                    userId: $userId
                );
            }

            return $rental->load(['asset', 'member', 'branch', 'creator']);
        });
    }

    /**
     * Process an additional payment for a rental invoice.
     */
    public function receivePayment(int $rentalId, float $amount, ?int $userId = null): RentalTransaction
    {
        if ($amount <= 0.0) {
            throw new InvalidArgumentException("Montante pagamentu tenke boot liu $0.00.");
        }

        $userId = $userId ?? Auth::id() ?? 1;

        return DB::transaction(function () use ($rentalId, $amount, $userId) {
            /** @var RentalTransaction $rental */
            $rental = RentalTransaction::where('id', $rentalId)->lockForUpdate()->firstOrFail();

            $newPaid = round((float) $rental->paid_amount + $amount, 2);
            $paymentStatus = $newPaid >= (float) $rental->total_amount ? 'paid' : 'partially_paid';

            $rental->update([
                'paid_amount' => $newPaid,
                'payment_status' => $paymentStatus,
            ]);

            // Auto journal entry for rental payment
            $this->accountingService->recordAssetRentalPayment(
                branchId: $rental->branch_id,
                rentalPaid: $amount,
                depositPaid: 0.00,
                invoiceNumber: $rental->invoice_number,
                rentalId: $rental->id,
                renterName: $rental->renter_name,
                userId: $userId
            );

            return $rental->fresh(['asset', 'member']);
        });
    }

    /**
     * Complete rental and return asset to available.
     */
    public function completeRental(int $rentalId): RentalTransaction
    {
        return DB::transaction(function () use ($rentalId) {
            /** @var RentalTransaction $rental */
            $rental = RentalTransaction::where('id', $rentalId)->lockForUpdate()->firstOrFail();
            $asset = $rental->asset;

            $rental->update(['rental_status' => 'completed']);
            $asset->update(['status' => 'available']);

            return $rental->fresh(['asset']);
        });
    }
}
