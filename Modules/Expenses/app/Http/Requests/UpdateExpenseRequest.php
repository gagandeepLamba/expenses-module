<?php

namespace Modules\Expenses\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categories = ['travel','office','food','software','other'];

        return [
            'title' => ['sometimes','string','max:255'],
            'amount' => ['sometimes','numeric','min:0'],
            'category' => ['sometimes','string', Rule::in($categories)],
            'expense_date' => ['sometimes','date'],
            'notes' => ['nullable','string'],
        ];
    }
}
