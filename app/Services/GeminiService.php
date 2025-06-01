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
        // URL base de la API (sin “models/” para que podamos concatenar luego)
        $this->http = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com/v1beta/',
            'timeout'  => 15,                 // segundos
        ]);
    }

       public function chat(string $prompt): string
    {
        try {
            $model = config('services.gemini.model'); // ej. gemini-1.5-flash
            $path  = "models/{$model}:generateContent";

            $response = $this->http->post($path, [
                'query' => ['key' => config('services.gemini.key')],
                'json'  => [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                ],
            ]);

            // Cuerpo en string
            $raw = $response->getBody()->getContents();

            // Quita fences tipo ```json ... ```
            $raw = trim($raw, "`\n\r ");

            // Decodifica a array
            $data = json_decode($raw, true);

            // Extrae el texto de la primera candidatura
            return Arr::get($data, 'candidates.0.content.parts.0.text', '');
        } catch (\Throwable $e) {
            // Log detallado para depurar (aparecerá en storage/logs/laravel.log)
            Log::error('[GeminiService] '.$e->getMessage());
            return '';                 // devolvemos vacío para que la vista lo ignore
        }
    }
}
