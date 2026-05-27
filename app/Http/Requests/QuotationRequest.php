<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class QuotationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, Rule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'age'         => ['required', 'string'],
            'currency_id' => ['required', Rule::in(config('quotation.currencies')),],
            'start_date'  => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today',],
            'end_date'    => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ];
    }

    /**
     * Throws an error in case of selecting expired day as start date.
     */
    public function messages(): array
    {
        return [
            'start_date.after_or_equal' =>
                'The trip start date cannot be in the past.',
            'age.required' =>
                'Age selection is required.',
            'currency_id.required' =>
                'Currency selection is required.',
            'start_date.required' =>
                'Start date selection is required.',
            'end_date.required' =>
                'End date selection is required.'
        ];
    }
}
