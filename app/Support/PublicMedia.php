<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicMedia
{
    public static function store(UploadedFile $file, string $directory, ?string $fileName = null): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        $targetDir = public_path($directory);

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $original = $fileName ?: $file->getClientOriginalName();
        $extension = pathinfo($original, PATHINFO_EXTENSION);
        $baseName = pathinfo($original, PATHINFO_FILENAME);
        $safeBase = Str::slug($baseName) ?: 'fichier';
        $finalName = time().'_'.$safeBase.($extension ? '.'.$extension : '');

        $file->move($targetDir, $finalName);

        return $directory.'/'.$finalName;
    }

    public static function storeAs(UploadedFile $file, string $directory, string $fileName): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        $targetDir = public_path($directory);

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $file->move($targetDir, $fileName);

        return $directory.'/'.$fileName;
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $fullPath = public_path(ltrim(str_replace('\\', '/', $relativePath), '/'));

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public static function exists(?string $relativePath): bool
    {
        if (! $relativePath) {
            return false;
        }

        return is_file(public_path(ltrim(str_replace('\\', '/', $relativePath), '/')));
    }

    public static function path(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        return public_path(ltrim(str_replace('\\', '/', $relativePath), '/'));
    }

    public static function url(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }

        return asset(ltrim(str_replace('\\', '/', $relativePath), '/'));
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
