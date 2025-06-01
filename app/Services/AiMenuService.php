<?php

namespace App\Services;

use App\Models\{User, Dish};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use App\Services\GeminiService;

class AiMenuService
{
    public function suggestionsFor(User $user, Collection $dishes): array
    {
        /* 1) Lista de candidatos */
        $lista = $dishes->map(fn ($d) => "- {$d->name} (€{$d->price})")->implode("\n");

        /* 2) Generar prompt – añadimos las preferencias libres */
        $prefText = $user->preferences
            ? $user->preferences
            : 'Ninguna';

        $prompt = <<<PROMPT
Eres un maître. Devuelve **solo** un objeto JSON con:

{
  "recomendaciones": [
    { "plato": <string>, "justificacion": <string> }
  ],
  "textoMarketing": <string>
}

Datos cliente:
- Nombre: {$user->name}
- Vegetariano: {$user->vegetarian}
- Preferencias extra: {$prefText}

Platos candidatos:
$lista
PROMPT;

        /* 3) Llamar a Gemini */
        $raw = app(GeminiService::class)->chat($prompt);

        /* 4) Limpiar fences Markdown */
        $raw = trim($raw);
        $raw = preg_replace('/^```json|```$/i', '', $raw);
        $raw = trim($raw, " \n\r\t`");

        /* 5) Decodificar a array seguro */
        try {
            return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            Log::warning('[AiMenuService] JSON inválido: '.$e->getMessage(), ['raw' => $raw]);
            return [];   // evita error 500 en la vista
        }
    }
}
