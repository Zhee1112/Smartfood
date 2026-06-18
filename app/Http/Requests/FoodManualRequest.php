<?php

namespace App\Http\Requests;

use App\Enums\MealTime;
use Illuminate\Foundation\Http\FormRequest;

class FoodManualRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'meal_time' => ['required', 'string', 'in:'.implode(',', array_column(MealTime::cases(), 'value'))],
            'calories' => ['required', 'integer', 'min:1', 'max:10000'],
            'protein' => ['required', 'integer', 'min:0', 'max:500'],
            'carbs' => ['required', 'integer', 'min:0', 'max:1000'],
            'fat' => ['required', 'integer', 'min:0', 'max:500'],
            'estimated_weight_g' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:5000'],
            'consumed_at' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama makanan wajib diisi.',
            'meal_time.required' => 'Waktu makan wajib dipilih.',
            'meal_time.in' => 'Waktu makan tidak valid.',
            'calories.required' => 'Kalori wajib diisi.',
            'calories.min' => 'Kalori minimal 1.',
            'protein.required' => 'Protein wajib diisi.',
            'carbs.required' => 'Karbohidrat wajib diisi.',
            'fat.required' => 'Lemak wajib diisi.',
        ];
    }
}
