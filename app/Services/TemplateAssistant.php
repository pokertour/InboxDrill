<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use UnexpectedValueException;

class TemplateAssistant
{
    public function enabled(): bool
    {
        return filled(config('inboxdrill.ai.key'));
    }

    public function draft(string $brief, string $locale): array
    {
        $response = Http::withToken(config('inboxdrill.ai.key'))
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(25)
            ->post('https://api.openai.com/v1/responses', [
                'model' => config('inboxdrill.ai.model'),
                'store' => false,
                'instructions' => 'Write a plain-text internal communications email. Do not impersonate anyone or ask for credentials. Reply in '.($locale === 'fr' ? 'French.' : 'English.'),
                'input' => $brief,
                'max_output_tokens' => 1600,
                'text' => ['format' => [
                    'type' => 'json_schema',
                    'name' => 'email_draft',
                    'strict' => true,
                    'schema' => [
                        'type' => 'object',
                        'properties' => ['subject' => ['type' => 'string'], 'body' => ['type' => 'string']],
                        'required' => ['subject', 'body'],
                        'additionalProperties' => false,
                    ],
                ]],
            ])->throw();

        $text = collect($response->json('output', []))
            ->where('type', 'message')->pluck('content')->flatten(1)->firstWhere('type', 'output_text');

        if (! isset($text['text'])) {
            throw new UnexpectedValueException('No draft in the AI response.');
        }

        return Validator::make(json_decode($text['text'], true, flags: JSON_THROW_ON_ERROR), [
            'subject' => ['required', 'string', 'max:180', 'not_regex:/[\r\n]/'],
            'body' => 'required|string|max:12000',
        ])->validate();
    }
}
