<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|exists:branches,id',
            'group_name' => 'nullable|string|max:150',
            'full_name' => 'required|string|max:255',
            'id_card_type' => 'required|in:BI,Kartaun Eleitorál,Pasaporte',
            'id_card_number' => 'required|string|max:50|unique:members,id_card_number',
            'gender' => 'required|in:M,F',
            'birth_date' => 'required|date|before:today',
            'phone' => 'required|string|max:20',
            'occupation' => 'required|string|max:100',
            'monthly_income' => 'required|numeric|min:0',
            'municipality' => 'required|string|max:100',
            'administrative_post' => 'required|string|max:100',
            'suco' => 'required|string|max:100',
            'aldeia' => 'required|string|max:100',
            'address_detail' => 'required|string',
            'photo' => 'nullable|image|max:2048',
            'id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'nullable|string|min:6|confirmed',
        ];
    }
}
