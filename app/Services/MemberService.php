<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\SavingType;
use App\Models\User;
use App\Repositories\Contracts\MemberRepositoryInterface;
use App\Repositories\Contracts\SavingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MemberService
{
    public function __construct(
        protected MemberRepositoryInterface $memberRepository,
        protected SavingRepositoryInterface $savingRepository
    ) {}

    /**
     * Register a new member (pending approval).
     */
    public function registerMember(array $data, ?UploadedFile $photo = null, ?UploadedFile $idDoc = null): Member
    {
        return DB::transaction(function () use ($data, $photo, $idDoc) {
            $branchId = (int) ($data['branch_id'] ?? 1);
            $cifNumber = $this->memberRepository->generateCif($branchId);

            $photoPath = null;
            if ($photo) {
                $photoPath = $photo->store('members/photos', 'public');
            }

            $idDocPath = null;
            if ($idDoc) {
                $idDocPath = $idDoc->store('members/documents', 'public');
            }

            $userId = null;
            if (!empty($data['email']) && !empty($data['password'])) {
                $user = User::create([
                    'branch_id' => $branchId,
                    'name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'password' => Hash::make($data['password']),
                    'is_active' => true,
                ]);
                $user->assignRole('member');
                $userId = $user->id;
            }

            $member = $this->memberRepository->create([
                'branch_id' => $branchId,
                'group_name' => $data['group_name'] ?? null,
                'user_id' => $userId,
                'cif_number' => $cifNumber,
                'full_name' => $data['full_name'],
                'id_card_type' => $data['id_card_type'],
                'id_card_number' => $data['id_card_number'],
                'gender' => $data['gender'],
                'birth_date' => $data['birth_date'],
                'phone' => $data['phone'],
                'occupation' => $data['occupation'],
                'monthly_income' => $data['monthly_income'] ?? 0.00,
                'municipality' => $data['municipality'],
                'administrative_post' => $data['administrative_post'],
                'suco' => $data['suco'],
                'aldeia' => $data['aldeia'],
                'address_detail' => $data['address_detail'],
                'photo_path' => $photoPath,
                'id_document_path' => $idDocPath,
                'qr_token' => (string) Str::uuid(),
                'status' => $data['status'] ?? MemberStatus::PENDING->value,
                'joined_at' => ($data['status'] ?? null) === MemberStatus::ACTIVE->value ? Carbon::today() : null,
            ]);

            // If created as active directly, initialize default savings
            if ($member->status === MemberStatus::ACTIVE) {
                $this->initializeDefaultSavings($member);
            }

            return $member;
        });
    }

    /**
     * Approve member registration and initialize savings accounts.
     */
    public function approveMember(Member $member): Member
    {
        return DB::transaction(function () use ($member) {
            $member->update([
                'status' => MemberStatus::ACTIVE->value,
                'joined_at' => $member->joined_at ?? Carbon::today(),
            ]);

            $this->initializeDefaultSavings($member);

            return $member->fresh(['savings.savingType', 'branch', 'user']);
        });
    }

    /**
     * Create default savings accounts (Pokok, Wajib, Sukarela) for active member.
     */
    public function initializeDefaultSavings(Member $member): void
    {
        $defaultTypes = SavingType::whereIn('code', ['POKOK', 'WAJIB', 'SUKARELA'])->get();

        foreach ($defaultTypes as $type) {
            $existing = $member->savings()->where('saving_type_id', $type->id)->first();
            if (!$existing) {
                $accNumber = $this->savingRepository->generateAccountNumber($type->id, $member->branch_id);
                $this->savingRepository->createSavingAccount([
                    'branch_id' => $member->branch_id,
                    'member_id' => $member->id,
                    'saving_type_id' => $type->id,
                    'account_number' => $accNumber,
                    'balance' => 0.00,
                    'status' => 'active',
                ]);
            }
        }
    }
}
