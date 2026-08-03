<?php

namespace App\Services;

use App\Support\PublicMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;

class AudioCompressionService
{
    private const SIZE_THRESHOLD_BYTES = 40 * 1024 * 1024;

    public function storeProcessedAudio(UploadedFile $file, string $directory = 'emissions-radio-maria'): string
    {
        $originalSize = $file->getSize() ?: 0;
        $needsCompression = $originalSize > self::SIZE_THRESHOLD_BYTES;
        $ffmpeg = $this->resolveFfmpegBinary();

        if (! $ffmpeg) {
            if ($needsCompression) {
                Log::warning('FFmpeg introuvable: fichier audio volumineux stocke sans compression.');
            }

            $fileName = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();

            return PublicMedia::storeAs($file, $directory, $fileName);
        }

        $targetBitrate = $needsCompression
            ? $this->estimateTargetBitrate($file, 0.7)
            : '192k';

        $outputRelative = $directory.'/'.time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.mp4';
        $outputAbsolute = PublicMedia::path($outputRelative);

        PublicMedia::ensureDirectory($directory);

        $result = Process::timeout(300)->run([
            $ffmpeg,
            '-y',
            '-i', $file->getRealPath(),
            '-vn',
            '-c:a', 'aac',
            '-b:a', $targetBitrate,
            '-movflags', '+faststart',
            $outputAbsolute,
        ]);

        if (! $result->successful() || ! file_exists($outputAbsolute)) {
            Log::error('Compression audio echouee', [
                'error' => $result->errorOutput(),
                'output' => $result->output(),
            ]);

            throw new RuntimeException('La conversion/compression audio a echoue. Verifiez que FFmpeg est installe.');
        }

        return $outputRelative;
    }

    private function estimateTargetBitrate(UploadedFile $file, float $ratio): string
    {
        $duration = $this->probeDurationSeconds($file);

        if ($duration <= 0) {
            return '96k';
        }

        $targetBytes = max(1, (int) round(($file->getSize() ?: 0) * $ratio));
        $bitrateKbps = (int) max(48, min(192, round(($targetBytes * 8) / $duration / 1000)));

        return $bitrateKbps.'k';
    }

    private function probeDurationSeconds(UploadedFile $file): float
    {
        $ffprobe = $this->resolveFfprobeBinary();

        if (! $ffprobe) {
            return 0;
        }

        $result = Process::timeout(60)->run([
            $ffprobe,
            '-v', 'error',
            '-show_entries', 'format=duration',
            '-of', 'default=noprint_wrappers=1:nokey=1',
            $file->getRealPath(),
        ]);

        if (! $result->successful()) {
            return 0;
        }

        return (float) trim($result->output());
    }

    private function resolveFfmpegBinary(): ?string
    {
        return $this->resolveBinary(config('services.ffmpeg.bin', 'ffmpeg'));
    }

    private function resolveFfprobeBinary(): ?string
    {
        return $this->resolveBinary(config('services.ffmpeg.ffprobe', 'ffprobe'));
    }

    private function resolveBinary(string $binary): ?string
    {
        if (is_file($binary) && is_executable($binary)) {
            return $binary;
        }

        $command = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN'
            ? ['where', $binary]
            : ['command', '-v', $binary];

        $result = Process::run($command);

        if (! $result->successful()) {
            return null;
        }

        $path = trim(explode("\n", str_replace("\r", '', $result->output()))[0] ?? '');

        return $path !== '' ? $path : null;
    }
}
