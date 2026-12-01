<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Reads a lease agreement document with OpenAI (ChatGPT) and extracts the key
 * commercial terms (rent due day, rent amount, term dates) using the Responses
 * API, which accepts both PDF and image inputs.
 *
 * Returns an associative array on success, or null when the file type is
 * unsupported, the API is not configured, or extraction fails. Callers must
 * treat a null result as "nothing extracted" and keep existing values.
 */
class OpenAiLeaseExtractor
{
    /**
     * Extract lease terms from an uploaded agreement.
     *
     * @return array{payment_due_day: ?int, monthly_rent: ?float, start_date: ?string, end_date: ?string}|null
     */
    public function extract(string $absolutePath, string $extension): ?array
    {
        $key = config('services.openai.key');

        if (! $key || ! is_file($absolutePath)) {
            return null;
        }

        $content = $this->buildInputContent($absolutePath, strtolower($extension));

        if ($content === null) {
            return null;
        }

        $content[] = [
            'type' => 'input_text',
            'text' => 'Extract the rent payment terms from this lease agreement. '
                .'Respond with ONLY a JSON object (no markdown, no commentary) with these keys: '
                .'"payment_due_day" (integer 1-31: the day of each month rent must be paid), '
                .'"monthly_rent" (number), '
                .'"start_date" (YYYY-MM-DD), '
                .'"end_date" (YYYY-MM-DD). '
                .'If a value is not stated in the document, set it to null.',
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$key,
                'Content-Type' => 'application/json',
            ])->acceptJson()->timeout(60)->post(
                rtrim((string) config('services.openai.uri', 'https://api.openai.com'), '/').'/v1/responses',
                [
                    'model' => config('services.openai.model', 'gpt-4o'),
                    'max_output_tokens' => 1024,
                    'input' => [
                        [
                            'role' => 'user',
                            'content' => $content,
                        ],
                    ],
                ],
            );
        } catch (\Throwable $e) {
            Log::warning('OpenAI lease extraction request failed: '.$e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning('OpenAI lease extraction returned '.$response->status().': '.$response->body());

            return null;
        }

        $text = $this->responseText($response->json('output'));

        if ($text === null || $text === '') {
            return null;
        }

        return $this->decode($text);
    }

    /**
     * Build the Responses API input content (file/image) for the given file.
     *
     * @return array<int, array<string, mixed>>|null
     */
    private function buildInputContent(string $absolutePath, string $extension): ?array
    {
        $data = base64_encode((string) file_get_contents($absolutePath));

        return match ($extension) {
            'pdf' => [[
                'type' => 'input_file',
                'filename' => 'lease_agreement.pdf',
                'file_data' => 'data:application/pdf;base64,'.$data,
            ]],
            'jpg', 'jpeg' => [[
                'type' => 'input_image',
                'image_url' => 'data:image/jpeg;base64,'.$data,
            ]],
            'png' => [[
                'type' => 'input_image',
                'image_url' => 'data:image/png;base64,'.$data,
            ]],
            default => null,
        };
    }

    /**
     * Pull the assistant text out of a Responses API output array.
     */
    private function responseText(mixed $output): ?string
    {
        if (! is_array($output)) {
            return null;
        }

        $parts = [];

        foreach ($output as $item) {
            if (! is_array($item) || ($item['type'] ?? null) !== 'message') {
                continue;
            }

            foreach ($item['content'] ?? [] as $block) {
                if (is_array($block) && isset($block['text']) && is_string($block['text'])) {
                    $parts[] = $block['text'];
                }
            }
        }

        return $parts === [] ? null : implode("\n", $parts);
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
            Log::warning('OpenAI lease extraction returned non-JSON: '.$text);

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