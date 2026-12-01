<?php

namespace Tests\Feature;

use App\Services\ClaudeLeaseExtractor;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ClaudeLeaseExtractorTest extends TestCase
{
    private function tempFile(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'lease_');
        file_put_contents($path, '%PDF-1.4 fake');

        return $path;
    }

    public function test_extracts_payment_due_day_from_model_json(): void
    {
        config(['services.anthropic.key' => 'test-key']);

        Http::fake([
            'api.anthropic.com/*' => Http::response([
                'content' => [
                    [
                        'type' => 'text',
                        'text' => '{"payment_due_day":5,"monthly_rent":1500,"start_date":"2026-10-01","end_date":"2027-09-30"}',
                    ],
                ],
            ], 200),
        ]);

        $result = (new ClaudeLeaseExtractor())->extract($this->tempFile(), 'pdf');

        $this->assertIsArray($result);
        $this->assertSame(5, $result['payment_due_day']);
        $this->assertSame(1500.0, $result['monthly_rent']);
        $this->assertSame('2026-10-01', $result['start_date']);
    }

    public function test_parses_markdown_fenced_json(): void
    {
        config(['services.anthropic.key' => 'test-key']);

        Http::fake([
            'api.anthropic.com/*' => Http::response([
                'content' => [
                    [
                        'type' => 'text',
                        'text' => "```json\n{\"payment_due_day\":12}\n```",
                    ],
                ],
            ], 200),
        ]);

        $result = (new ClaudeLeaseExtractor())->extract($this->tempFile(), 'pdf');

        $this->assertIsArray($result);
        $this->assertSame(12, $result['payment_due_day']);
    }

    public function test_returns_null_due_day_when_not_present(): void
    {
        config(['services.anthropic.key' => 'test-key']);

        Http::fake([
            'api.anthropic.com/*' => Http::response([
                'content' => [
                    ['type' => 'text', 'text' => '{"monthly_rent":1000}'],
                ],
            ], 200),
        ]);

        $result = (new ClaudeLeaseExtractor())->extract($this->tempFile(), 'pdf');

        $this->assertIsArray($result);
        $this->assertNull($result['payment_due_day']);
    }

    public function test_returns_null_for_non_json_response(): void
    {
        config(['services.anthropic.key' => 'test-key']);

        Http::fake([
            'api.anthropic.com/*' => Http::response([
                'content' => [
                    ['type' => 'text', 'text' => 'sorry, I cannot read this'],
                ],
            ], 200),
        ]);

        $this->assertNull((new ClaudeLeaseExtractor())->extract($this->tempFile(), 'pdf'));
    }

    public function test_returns_null_for_unsupported_extension(): void
    {
        config(['services.anthropic.key' => 'test-key']);

        Http::fake();

        $this->assertNull((new ClaudeLeaseExtractor())->extract($this->tempFile(), 'docx'));
        Http::assertNothingSent();
    }

    public function test_returns_null_when_key_missing(): void
    {
        config(['services.anthropic.key' => null]);

        Http::fake();

        $this->assertNull((new ClaudeLeaseExtractor())->extract($this->tempFile(), 'pdf'));
        Http::assertNothingSent();
    }
}