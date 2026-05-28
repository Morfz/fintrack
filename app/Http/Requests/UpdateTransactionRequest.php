<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'type'        => ['required', 'in:income,expense'],
            'amount'      => ['required', 'numeric', 'min:1', 'max:999999999'],
            'description' => ['required', 'string', 'max:255'],
            'note'        => ['nullable', 'string', 'max:1000'],
            'date'        => ['required', 'date'],
            'receipt'     => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'wallet'      => ['required', 'string', 'in:Cash,Bank,E-Wallet'],
        ];
    }
}
