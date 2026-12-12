<?php

namespace App\Domain\Dialogue\Infrastructure;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use RuntimeException;

class AzureSpeechSynthesizer
{
    public const OUTPUT_FORMAT = 'audio-24khz-48kbitrate-mono-mp3';

    private ?float $lastRequestAt = null;

    public function validateConfiguration(): void
    {
        if (trim((string) config('services.azure_speech.key')) === '') {
            throw new RuntimeException('Thiếu AZURE_SPEECH_KEY trong cấu hình.');
        }

        if (! preg_match('/^[a-z0-9]+$/D', (string) config('services.azure_speech.region'))) {
            throw new RuntimeException('AZURE_SPEECH_REGION phải là mã vùng, ví dụ southeastasia.');
        }
    }

    /** @param list<array{text: string, voice: string}> $segments */
    public function ssml(array $segments, string $language, bool $withPauses = false): string
    {
        $escape = fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $body = '';

        foreach ($segments as $index => $segment) {
            if (trim($segment['text']) === '' || trim($segment['voice']) === '') {
                throw new RuntimeException('Câu thoại và giọng đọc không được để trống.');
            }

            $pause = $withPauses && $index < count($segments) - 1 ? '<break time="600ms"/>' : '';
            $body .= '<voice name="'.$escape($segment['voice']).'">'.$escape($segment['text']).$pause.'</voice>';
        }

        $ssml = '<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis" xml:lang="'.$escape($language).'">'.$body.'</speak>';

        if (strlen($ssml) > 64000) {
            throw new RuntimeException('Bài hội thoại quá dài cho một yêu cầu SSML; cần chia bài nhỏ hơn.');
        }

        return $ssml;
    }

    public function synthesize(string $ssml): string
    {
        $this->validateConfiguration();

        if ($this->lastRequestAt !== null) {
            $remainingMilliseconds = (int) ceil(3100 - (microtime(true) - $this->lastRequestAt) * 1000);
            if ($remainingMilliseconds > 0) {
                Sleep::for($remainingMilliseconds)->milliseconds();
            }
        }
        $this->lastRequestAt = microtime(true);

        try {
            $response = Http::connectTimeout(10)->timeout(60)
                ->withOptions(['allow_redirects' => false])
                ->withHeaders([
                    'Ocp-Apim-Subscription-Key' => config('services.azure_speech.key'),
                    'X-Microsoft-OutputFormat' => self::OUTPUT_FORMAT,
                    'User-Agent' => 'pmd-hsk-dialogue-audio',
                ])
                ->withBody($ssml, 'application/ssml+xml')
                ->post('https://'.config('services.azure_speech.region').'.tts.speech.microsoft.com/cognitiveservices/v1');
        } catch (ConnectionException) {
            throw new RuntimeException('Không kết nối được Azure Speech. Kiểm tra mạng và region rồi chạy lại để tiếp tục.');
        }

        if (! $response->successful()) {
            $hint = match ($response->status()) {
                401, 403 => 'Kiểm tra key, region và quyền truy cập tài nguyên Speech.',
                429 => 'Đã chạm giới hạn tốc độ hoặc quota. Chờ rồi chạy lại để tiếp tục.',
                default => 'Kiểm tra giọng đọc và trạng thái Azure Speech rồi chạy lại.',
            };
            throw new RuntimeException('Azure Speech trả HTTP '.$response->status().'. '.$hint);
        }

        if ($response->body() === '' || ! str_starts_with(strtolower($response->header('Content-Type')), 'audio/')) {
            throw new RuntimeException('Azure Speech không trả về dữ liệu âm thanh hợp lệ.');
        }

        return $response->body();
    }
}
