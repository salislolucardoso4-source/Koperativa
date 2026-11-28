<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShuDistributionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fiscal_year' => 'required|integer|min:2020|max:2050',
            'total_net_profit' => 'required|numeric|min:1',
            'member_saving_pool_percent' => 'required|numeric|min:0|max:100',
            'member_loan_pool_percent' => 'required|numeric|min:0|max:100',
            'reserve_fund_percent' => 'required|numeric|min:0|max:100',
            'branch_id' => 'nullable|exists:branches,id',
        ];
    }
}
