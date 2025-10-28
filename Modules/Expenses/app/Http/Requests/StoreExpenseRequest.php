<?php

namespace Modules\Expenses\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // no auth required per instructions
    }

    public function rules(): array
    {
        $categories = ['travel','office','food','software','other']; // sample enum-like list

        return [
            'title' => ['required','string','max:255'],
            'amount' => ['required','numeric','min:0'],
            'category' => ['required','string', Rule::in($categories)],
            'expense_date' => ['required','date'],
            'notes' => ['nullable','string'],
        ];
    }
}
