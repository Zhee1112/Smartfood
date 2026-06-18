<?php

namespace App\Http\Requests;

use App\Enums\FitnessGoal;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'weight_kg' => ['sometimes', 'nullable', 'numeric', 'min:20', 'max:300'],
            'height_cm' => ['sometimes', 'nullable', 'numeric', 'min:100', 'max:250'],
            'fitness_goal' => ['sometimes', 'nullable', 'string', 'in:'.implode(',', array_column(FitnessGoal::cases(), 'value'))],
            'daily_calorie_target' => ['sometimes', 'nullable', 'integer', 'min:500', 'max:10000'],
            'daily_protein_target' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:500'],
            'daily_carbs_target' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:1000'],
            'daily_fat_target' => ['sometimes', 'nullable', 'integer', 'min:10', 'max:500'],
            'diet_method' => ['sometimes', 'nullable', 'string', 'max:255'],
            'diet_schedule' => ['sometimes', 'nullable', 'string', 'max:255'],
            'diet_active' => ['sometimes', 'boolean'],
            'meal_reminder_active' => ['sometimes', 'boolean'],
            'reminder_time' => ['sometimes', 'nullable', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'weight_kg.min' => 'Berat badan minimal 20 kg.',
            'weight_kg.max' => 'Berat badan maksimal 300 kg.',
            'height_cm.min' => 'Tinggi badan minimal 100 cm.',
            'height_cm.max' => 'Tinggi badan maksimal 250 cm.',
            'fitness_goal.in' => 'Fitness goal tidak valid.',
            'daily_calorie_target.min' => 'Target kalori minimal 500.',
            'daily_calorie_target.max' => 'Target kalori maksimal 10000.',
        ];
    }
}
