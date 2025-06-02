<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    /** @var Client */
    protected Client $http;

    public function __construct()
    {
        //URL base de la API
        $this->http = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com/v1beta/',
            'timeout'  => 15,                 // segundos
        ]);
    }

       public function chat(string $prompt): string
    {
        try {
            $model = config('services.gemini.model');
            $path  = "models/{$model}:generateContent";

            $response = $this->http->post($path, [
                'query' => ['key' => config('services.gemini.key')],
                'json'  => [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                ],
            ]);

            $raw = $response->getBody()->getContents();

            $raw = trim($raw, "`\n\r ");

            $data = json_decode($raw, true);

            return Arr::get($data, 'candidates.0.content.parts.0.text', '');
        } catch (\Throwable $e) {
            Log::error('[GeminiService] '.$e->getMessage());
            return '';
        }
    }
}
