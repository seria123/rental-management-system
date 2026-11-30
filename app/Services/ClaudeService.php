<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class ClaudeService
{
    public function __construct(
        private ?string $apiKey = null,
        private ?string $model = null,
        private ?string $version = null,
        private ?string $baseUri = null,
    ) {
        $this->apiKey ??= config('services.anthropic.key');
        $this->model ??= config('services.anthropic.model');
        $this->version ??= config('services.anthropic.version');
        $this->baseUri ??= config('services.anthropic.uri');
    }

    public function isConfigured(): bool
    {
        return filled($this->apiKey);
    }

    public function sendMessage(string $prompt, int $maxTokens = 1024, string $role = 'user'): array
    {
        $response = Http::baseUrl((string) $this->baseUri)
            ->withHeaders([
                'x-api-key' => (string) $this->apiKey,
                'anthropic-version' => (string) $this->version,
                'content-type' => 'application/json',
            ])
            ->acceptJson()
            ->post('/v1/messages', [
                'model' => $this->model,
                'max_tokens' => $maxTokens,
                'messages' => [
                    ['role' => $role, 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return $response->json() ?? [];
    }

    public function ping(): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        try {
            $this->sendMessage('Reply with the single word: ok', 5);
        } catch (Throwable) {
            return false;
        }

        return true;
    }
}