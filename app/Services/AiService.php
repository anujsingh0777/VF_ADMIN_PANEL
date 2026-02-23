<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\AiSetting;

class AiService
{
    public function generateResponse($messages)
    {
        $settings = AiSetting::first();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $settings->openai_key,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => $settings->model,
            'temperature' => (float) $settings->temperature,
            'messages' => $messages
        ]);

        return $response->json();
    }
}