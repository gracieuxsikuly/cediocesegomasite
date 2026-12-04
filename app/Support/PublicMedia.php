<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicMedia
{
    public static function store(UploadedFile $file, string $directory, ?string $fileName = null): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        self::ensureDirectory($directory);

        $original = $fileName ?: ($file->getClientOriginalName() ?: 'fichier');
        $extension = pathinfo($original, PATHINFO_EXTENSION) ?: $file->getClientOriginalExtension();
        $baseName = pathinfo($original, PATHINFO_FILENAME);
        $safeBase = Str::slug($baseName) ?: 'fichier';
        $finalName = time().'_'.$safeBase.($extension ? '.'.strtolower($extension) : '');

        return self::persist($file, $directory, $finalName);
    }

    public static function storeAs(UploadedFile $file, string $directory, string $fileName): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        self::ensureDirectory($directory);

        return self::persist($file, $directory, $fileName);
    }

    /**
     * Persist a Livewire/HTTP uploaded file into public/{directory}.
     * Never uses UploadedFile::move() (fails with Livewire temp files).
     */
    private static function persist(UploadedFile $file, string $directory, string $fileName): string
    {
        $relative = $directory.'/'.$fileName;
        $destination = public_path($relative);

        File::ensureDirectoryExists(dirname($destination));

        // 1) Best path for Livewire TemporaryUploadedFile
        try {
            if (method_exists($file, 'storeAs')) {
                $stored = $file->storeAs($directory, $fileName, 'public_root');
                if (is_string($stored) && $stored !== '' && is_file(public_path($stored))) {
                    return str_replace('\\', '/', $stored);
                }
            }
        } catch (\Throwable) {
            // continue with fallbacks
        }

        // 2) Copy from temporary real path
        $source = method_exists($file, 'getRealPath') ? $file->getRealPath() : null;
        if ((! $source || ! is_readable($source)) && method_exists($file, 'getPathname')) {
            $source = $file->getPathname();
        }

        if ($source && is_readable($source)) {
            if (@copy($source, $destination) || File::copy($source, $destination)) {
                return $relative;
            }

            $contents = @file_get_contents($source);
            if ($contents !== false) {
                File::put($destination, $contents);
                if (is_file($destination)) {
                    return $relative;
                }
            }
        }

        // 3) Stream fallback
        try {
            $stream = fopen($file->getPathname(), 'rb');
            if ($stream !== false) {
                $contents = stream_get_contents($stream);
                fclose($stream);
                if ($contents !== false) {
                    File::put($destination, $contents);
                    if (is_file($destination)) {
                        return $relative;
                    }
                }
            }
        } catch (\Throwable) {
            // ignore
        }

        throw new RuntimeException('Impossible d\'enregistrer le fichier dans public/'.$relative);
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        // Support both old storage paths and new public paths.
        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public static function exists(?string $relativePath): bool
    {
        if (! $relativePath) {
            return false;
        }

        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        return is_file(public_path($relativePath));
    }

    public static function path(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        return public_path($relativePath);
    }

    public static function url(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        return asset($relativePath);
    }

    /** Comme url(), mais encode chaque segment (espaces, apostrophes, accents...). */
    public static function encodedUrl(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        return asset(implode('/', array_map('rawurlencode', explode('/', $relativePath))));
    }

    public static function download(?string $relativePath, ?string $name = null): ?BinaryFileResponse
    {
        if (! self::exists($relativePath)) {
            return null;
        }

        return response()->download(self::path($relativePath), $name);
    }

    public static function ensureDirectory(string $directory): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        $targetDir = public_path($directory);

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        return $targetDir;
    }
}
