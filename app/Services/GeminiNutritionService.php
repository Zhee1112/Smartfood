<?php

namespace App\Services;

use Gemini\Client;
use Gemini\Data\InlineData;
use Gemini\Gemini;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class GeminiNutritionService
{
    private Client $client;

    private const PROMPT = <<<'PROMPT'
Anda adalah seorang ahli gizi (nutritionist) khusus makanan Indonesia.
Tugas Anda adalah menganalisis foto makanan yang dikirimkan, mengidentifikasi komponennya, mengestimasi berat (gram), kalori, dan makronutrisinya.

Kembalikan output 100% dalam format JSON murni seperti struktur di bawah ini tanpa markdown, tanpa teks pembuka, dan tanpa teks penutup:

{
  "total_calories": 0,
  "total_protein": 0,
  "total_carbs": 0,
  "total_fat": 0,
  "food_items": [
    {
      "name": "Nama komponen makanan (misal: Nasi Putih)",
      "estimated_weight_g": 150,
      "calories": 200,
      "protein": 4,
      "carbs": 44,
      "fat": 0.5
    }
  ]
}

Fokus pada makanan lokal Indonesia. Jika ada komponen yang tidak jelas, berikan estimasi paling mendekati berdasarkan porsi standar warteg/kantin.
PROMPT;

    public function __construct()
    {
        $this->client = Gemini::client(config('services.gemini.api_key'));
    }

    public function analyzeFoodImage(UploadedFile $image): array
    {
        $imageData = file_get_contents($image->getRealPath());
        $base64Image = base64_encode($imageData);

        $model = $this->client->generativeModel(model: 'gemini-1.5-flash');

        $response = $model->generateContent([
            self::PROMPT,
            InlineData::make(
                mimeType: $image->getMimeType(),
                data: $base64Image
            ),
        ]);

        $text = $response->text();

        Log::info('Gemini API Response', ['response' => $text]);

        return $this->parseResponse($text);
    }

    private function parseResponse(string $text): array
    {
        $text = trim($text);

        $text = preg_replace('/```json\s*/', '', $text);
        $text = preg_replace('/```\s*/', '', $text);

        $decoded = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Failed to parse Gemini response', ['text' => $text, 'error' => json_last_error_msg()]);

            return [
                'total_calories' => 0,
                'total_protein' => 0,
                'total_carbs' => 0,
                'total_fat' => 0,
                'food_items' => [],
                'parse_error' => true,
            ];
        }

        return [
            'total_calories' => (int) ($decoded['total_calories'] ?? 0),
            'total_protein' => (int) ($decoded['total_protein'] ?? 0),
            'total_carbs' => (int) ($decoded['total_carbs'] ?? 0),
            'total_fat' => (int) ($decoded['total_fat'] ?? 0),
            'food_items' => $decoded['food_items'] ?? [],
            'parse_error' => false,
        ];
    }
}
