<?php

namespace App\Console\Commands;

use App\Domain\Dialogue\Infrastructure\AzureSpeechSynthesizer;
use App\Models\DialogueLesson;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

#[Signature('dialogues:generate-audio
    {--lesson= : Slug bài hội thoại cần tạo âm thanh}
    {--all : Tạo âm thanh cho tất cả bài chưa bị xóa, kể cả bài nháp}
    {--force : Tạo lại cả những file đã có}
    {--dry-run : Xem kế hoạch, không gọi Azure hoặc ghi dữ liệu}')]
#[Description('Tạo MP3 từng câu và toàn đoạn hội thoại bằng Azure Speech')]
class GenerateDialogueAudioCommand extends Command
{
    public function handle(AzureSpeechSynthesizer $speech): int
    {
        if ((bool) $this->option('lesson') === (bool) $this->option('all')) {
            $this->error('Truyền --lesson=<slug> hoặc --all.');

            return self::FAILURE;
        }

        $lessons = DialogueLesson::query()
            ->when($this->option('lesson'), fn (Builder $query): Builder => $query->where('slug', $this->option('lesson')))
            ->with(['lines.speaker'])->orderBy('sort_order')->orderBy('id')->get();

        if ($lessons->isEmpty()) {
            $this->error('Không tìm thấy bài hội thoại.');

            return self::FAILURE;
        }

        try {
            if (! $this->option('dry-run')) {
                $speech->validateConfiguration();
            }

            foreach ($lessons as $lesson) {
                $this->generateLesson($lesson, $speech);
            }
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function generateLesson(DialogueLesson $lesson, AzureSpeechSynthesizer $speech): void
    {
        if (! preg_match('/^[a-z0-9][a-z0-9-]*$/D', $lesson->slug) || $lesson->lines->isEmpty()) {
            throw new RuntimeException('Bài phải có slug hợp lệ và ít nhất một câu: '.$lesson->slug);
        }

        $segments = [];
        foreach ($lesson->lines as $line) {
            if ($line->speaker === null || $line->speaker->trashed()) {
                throw new RuntimeException('Nhân vật không tồn tại hoặc đã bị xóa ở câu '.$line->position.'.');
            }

            $voice = $line->speaker->voice_name ?? match ($line->speaker->code) {
                'A' => config('services.azure_speech.voice_a'),
                'B' => config('services.azure_speech.voice_b'),
                default => null,
            };
            $segments[] = ['text' => $line->text, 'voice' => (string) $voice];
        }

        $fullSsml = $speech->ssml($segments, $lesson->language, true);
        $fullPath = $this->path($lesson->slug, 'full', $fullSsml);
        $this->info($lesson->slug.' — '.$lesson->lines->count().' câu và 1 bản toàn đoạn');

        if ($this->option('dry-run')) {
            $this->line('Dry run: không gọi Azure, không ghi file hoặc database.');

            return;
        }

        if ($lesson->audio_path !== null && $lesson->audio_path !== $fullPath) {
            $lesson->update(['audio_path' => null]);
        }

        foreach ($lesson->lines as $index => $line) {
            $ssml = $speech->ssml([$segments[$index]], $lesson->language);
            $path = $this->path($lesson->slug, 'lines/'.str_pad((string) $line->position, 3, '0', STR_PAD_LEFT), $ssml);
            $disk = Storage::disk($line->audio_disk);

            if ($line->audio_path !== null && $line->audio_path !== $path) {
                $line->update(['audio_path' => null]);
            }

            $generated = $this->writeAudio($disk, $path, $ssml, $speech);
            if ($line->audio_path !== $path) {
                $line->update(['audio_path' => $path]);
            }
            $this->line('Câu '.$line->position.': '.($generated ? 'đã tạo' : 'đã có').' — '.$path);
        }

        $generated = $this->writeAudio(Storage::disk($lesson->audio_disk), $fullPath, $fullSsml, $speech);
        if ($lesson->audio_path !== $fullPath) {
            $lesson->update(['audio_path' => $fullPath]);
        }
        $this->line('Toàn đoạn: '.($generated ? 'đã tạo' : 'đã có').' — '.$fullPath);
    }

    private function path(string $slug, string $part, string $ssml): string
    {
        $fingerprint = substr(hash('sha256', AzureSpeechSynthesizer::OUTPUT_FORMAT."\n".$ssml), 0, 20);

        return 'dialogues/'.$slug.'/'.$part.'-'.$fingerprint.'.mp3';
    }

    private function writeAudio(Filesystem $disk, string $path, string $ssml, AzureSpeechSynthesizer $speech): bool
    {
        if (! $this->option('force') && $disk->exists($path)) {
            return false;
        }

        if (! $disk->put($path, $speech->synthesize($ssml))) {
            throw new RuntimeException('Không lưu được file '.$path.'.');
        }

        return true;
    }
}
