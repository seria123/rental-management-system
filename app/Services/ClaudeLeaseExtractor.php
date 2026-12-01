<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Reads a lease agreement document with Claude and extracts the key
 * commercial terms (rent due day, rent amount, term dates).
 *
 * Returns an associative array on success, or null when the file type is
 * unsupported, the API is not configured, or extraction fails. Callers must
 * treat a null result as "nothing extracted" and keep existing values.
 */
class ClaudeLeaseExtractor
{
    /**
     * Extract lease terms from an uploaded agreement.
     *
     * @return array{payment_due_day: ?int, monthly_rent: ?float, start_date: ?string, end_date: ?string}|null
     */
    public function extract(string $absolutePath, string $extension): ?array
    {
        $key = config('services.anthropic.key');

        if (! $key || ! is_file($absolutePath)) {
            return null;
        }

        $contentBlock = $this->buildContentBlock($absolutePath, strtolower($extension));

        if ($contentBlock === null) {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => $key,
                'anthropic-version' => config('services.anthropic.version', '2023-06-01'),
                'content-type' => 'application/json',
            ])->acceptJson()->timeout(60)->post(
                rtrim((string) config('services.anthropic.uri', 'https://api.anthropic.com'), '/').'/v1/messages',
                [
                    'model' => config('services.anthropic.model', 'claude-sonnet-4-5'),
                    'max_tokens' => 1024,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => [
                                $contentBlock,
                                [
                                    'type' => 'text',
                                    'text' => 'Extract the rent payment terms from this lease agreement. '
                                        .'Respond with ONLY a JSON object (no markdown, no commentary) with these keys: '
                                        .'"payment_due_day" (integer 1-31: the day of each month rent must be paid), '
                                        .'"monthly_rent" (number), '
                                        .'"start_date" (YYYY-MM-DD), '
                                        .'"end_date" (YYYY-MM-DD). '
                                        .'If a value is not stated in the document, set it to null.',
                                ],
                            ],
                        ],
                    ],
                ],
            );
        } catch (\Throwable $e) {
            Log::warning('Claude lease extraction request failed: '.$e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning('Claude lease extraction returned '.$response->status().': '.$response->body());

            return null;
        }

        $text = $response->json('content.0.text');

        if (! is_string($text) || $text === '') {
            return null;
        }

        return $this->decode($text);
    }

    /**
     * Build the Anthropic content block for the given file.
     */
    private function buildContentBlock(string $absolutePath, string $extension): ?array
    {
        $data = base64_encode((string) file_get_contents($absolutePath));

        return match ($extension) {
            'pdf' => [
                'type' => 'document',
                'source' => [
                    'type' => 'base64',
                    'media_type' => 'application/pdf',
                    'data' => $data,
                ],
            ],
            'jpg', 'jpeg' => [
                'type' => 'image',
                'source' => [
                    'type' => 'base64',
                    'media_type' => 'image/jpeg',
                    'data' => $data,
                ],
            ],
            'png' => [
                'type' => 'image',
                'source' => [
                    'type' => 'base64',
                    'media_type' => 'image/png',
                    'data' => $data,
                ],
            ],
            default => null,
        };
    }

    /**
     * Decode and normalise the model's JSON response.
     *
     * @return array{payment_due_day: ?int, monthly_rent: ?float, start_date: ?string, end_date: ?string}|null
     */
    private function decode(string $text): ?array
    {
        $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($text));
        $data = json_decode((string) $text, true);

        if (! is_array($data)) {
            Log::warning('Claude lease extraction returned non-JSON: '.$text);

            return null;
        }

        $dueDay = isset($data['payment_due_day']) && is_numeric($data['payment_due_day'])
            ? (int) $data['payment_due_day']
            : null;

        if ($dueDay !== null) {
            $dueDay = max(1, min(31, $dueDay));
        }

        $monthlyRent = isset($data['monthly_rent']) && is_numeric($data['monthly_rent'])
            ? (float) $data['monthly_rent']
            : null;

        return [
            'payment_due_day' => $dueDay,
            'monthly_rent' => $monthlyRent,
            'start_date' => $this->normaliseDate($data['start_date'] ?? null),
            'end_date' => $this->normaliseDate($data['end_date'] ?? null),
        ];
    }

    private function normaliseDate(mixed $value): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        $timestamp = strtotime($value);

        return $timestamp === false ? null : date('Y-m-d', $timestamp);
    }
}