<?php

namespace App\Http\Requests;

use App\Enums\MealTime;
use Illuminate\Foundation\Http\FormRequest;

class FoodScanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'meal_time' => ['required', 'string', 'in:'.implode(',', array_column(MealTime::cases(), 'value'))],
            'consumed_at' => ['sometimes', 'nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Foto makanan wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran gambar maksimal 5MB.',
            'meal_time.required' => 'Waktu makan wajib dipilih.',
            'meal_time.in' => 'Waktu makan tidak valid.',
        ];
    }
}
