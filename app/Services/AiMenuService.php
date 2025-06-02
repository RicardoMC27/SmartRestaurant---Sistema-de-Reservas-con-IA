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
        /*listo a los candidatos */
        $lista = $dishes->map(fn($d) => "- {$d->name} (€{$d->price})")->implode("\n");

        /*genero el prompt – y metemos tambien las prefencias */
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

        /*llamamos Gemini */
        $raw = app(GeminiService::class)->chat($prompt);

        /*limpio Markdown */
        $raw = trim($raw);
        $raw = preg_replace('/^```json|```$/i', '', $raw);
        $raw = trim($raw, " \n\r\t`");

        /*convierto en un array seguro */
        try {
            return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            Log::warning('[AiMenuService] JSON inválido: ' . $e->getMessage(), ['raw' => $raw]);
            return [];
        }
    }
}
