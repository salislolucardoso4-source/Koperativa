<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'loan_product_id' => 'required|exists:loan_products,id',
            'principal_amount' => 'required|numeric|min:1',
            'tenor_months' => 'required|integer|min:1',
            'purpose' => 'required|string',
            'collaterals' => 'nullable|array',
            'collaterals.*.type' => 'required|in:sertifikadu_rai,bpkb_veikulu,konsignasaun_salariu,avalista',
            'collaterals.*.owner_name' => 'required|string|max:255',
            'collaterals.*.estimated_value' => 'required|numeric|min:0',
            'collaterals.*.description' => 'nullable|string',
            'collaterals.*.document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ];
    }
}
