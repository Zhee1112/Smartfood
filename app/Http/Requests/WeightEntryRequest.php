<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WeightEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'weight_kg' => ['required', 'numeric', 'min:20', 'max:300'],
            'recorded_at' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'weight_kg.required' => 'Berat badan wajib diisi.',
            'weight_kg.min' => 'Berat badan minimal 20 kg.',
            'weight_kg.max' => 'Berat badan maksimal 300 kg.',
        ];
    }
}
