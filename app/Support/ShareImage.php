<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Throwable;

/**
 * Image de partage (Facebook, WhatsApp, X...) : 1200 x 630 avec le logo de la
 * Croisade toujours présent. La photo de la page est recadrée et reçoit le logo
 * dans un médaillon ; sans photo, on produit une carte avec le logo en grand.
 * Les images sont générées une seule fois puis servies depuis public/uploads/share.
 */
class ShareImage
{
    private const WIDTH = 1200;
    private const HEIGHT = 630;
    private const VERSION = 'v1';
    private const DIRECTORY = 'uploads/share';
    private const LOGO = 'asset_frontend/images/logoce.png';
    private const DEFAULT_BACKGROUND = 'asset_frontend/images/hero-bg-3.jpg';
    private const MAX_PIXELS = 40_000_000;

    public static function url(?string $imageUrl): string
    {
        $fallback = $imageUrl ?: asset(self::LOGO);

        if (! function_exists('imagecreatetruecolor')) {
            return $fallback;
        }

        try {
            $source = self::localPath($imageUrl);
            $isPhoto = $source && ! str_ends_with(str_replace('\\', '/', $source), self::LOGO);
            $base = $isPhoto ? $source : public_path(self::DEFAULT_BACKGROUND);

            if (! is_file($base) || ! is_file(public_path(self::LOGO))) {
                return $fallback;
            }

            $name = md5(self::VERSION.'|'.$base.'|'.filemtime($base).'|'.($isPhoto ? 'photo' : 'card')).'.jpg';
            $target = public_path(self::DIRECTORY.'/'.$name);

            if (! is_file($target)) {
                File::ensureDirectoryExists(dirname($target));
                if (! self::render($base, $target, $isPhoto)) {
                    return $fallback;
                }
            }

            return asset(self::DIRECTORY.'/'.$name);
        } catch (Throwable $e) {
            report($e);

            return $fallback;
        }
    }

    /** Convertit une URL du site en chemin dans public/ (null si externe ou introuvable). */
    private static function localPath(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));
        $basePath = rtrim((string) parse_url(asset('/'), PHP_URL_PATH), '/');
        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        $host = parse_url($url, PHP_URL_HOST);
        if ($host && $host !== parse_url(asset('/'), PHP_URL_HOST) && $host !== request()->getHost()) {
            return null;
        }

        $public = realpath(public_path());
        $full = realpath(public_path(ltrim($path, '/')));

        if (! $full || ! $public || ! str_starts_with($full, $public) || ! is_file($full)) {
            return null;
        }

        $info = @getimagesize($full);
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
            return null;
        }

        return $info[0] * $info[1] <= self::MAX_PIXELS ? $full : null;
    }

    private static function load(string $path)
    {
        return match (@getimagesize($path)[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            IMAGETYPE_GIF => @imagecreatefromgif($path),
            default => false,
        };
    }

    private static function render(string $basePath, string $target, bool $isPhoto): bool
    {
        $base = self::load($basePath);
        $logo = self::load(public_path(self::LOGO));
        if (! $base || ! $logo) {
            return false;
        }

        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagealphablending($canvas, true);

        // Photo recadrée pour remplir 1200 x 630 (comme object-fit: cover).
        [$sw, $sh] = [imagesx($base), imagesy($base)];
        $scale = max(self::WIDTH / $sw, self::HEIGHT / $sh);
        $cw = (int) round(self::WIDTH / $scale);
        $ch = (int) round(self::HEIGHT / $scale);
        imagecopyresampled($canvas, $base, 0, 0, (int) (($sw - $cw) / 2), (int) (($sh - $ch) / 2), self::WIDTH, self::HEIGHT, $cw, $ch);

        if ($isPhoto) {
            // Dégradé sombre en bas pour faire ressortir le médaillon.
            for ($y = 0; $y < 200; $y++) {
                $alpha = (int) (127 - (80 * $y / 200));
                $color = imagecolorallocatealpha($canvas, 8, 12, 24, max(0, $alpha));
                imageline($canvas, 0, self::HEIGHT - 200 + $y, self::WIDTH, self::HEIGHT - 200 + $y, $color);
            }
            self::badge($canvas, $logo, 150, 40, self::HEIGHT - 40 - 150 - 12);
        } else {
            // Carte de marque : fond assombri et logo centré en grand.
            imagefilledrectangle($canvas, 0, 0, self::WIDTH, self::HEIGHT, imagecolorallocatealpha($canvas, 8, 12, 24, 30));
            $size = 330;
            self::badge($canvas, $logo, $size, (int) ((self::WIDTH - $size) / 2), (int) ((self::HEIGHT - $size) / 2) - 6);
        }

        // Bande aux couleurs du site (#28a6d8).
        imagefilledrectangle($canvas, 0, self::HEIGHT - 12, self::WIDTH, self::HEIGHT, imagecolorallocate($canvas, 40, 166, 216));

        imageinterlace($canvas, true);
        $ok = imagejpeg($canvas, $target, 86);

        imagedestroy($canvas);
        imagedestroy($base);
        imagedestroy($logo);

        return $ok && is_file($target);
    }

    /** Logo dans un médaillon blanc rond, en haute qualité (dessiné en 2x puis réduit). */
    private static function badge($canvas, $logo, int $size, int $x, int $y): void
    {
        $scale = 2;
        $big = $size * $scale;
        $layer = imagecreatetruecolor($big, $big);
        imagesavealpha($layer, true);
        imagealphablending($layer, false);
        imagefill($layer, 0, 0, imagecolorallocatealpha($layer, 0, 0, 0, 127));
        imagealphablending($layer, true);

        imagefilledellipse($layer, (int) ($big / 2), (int) ($big / 2), $big, $big, imagecolorallocate($layer, 255, 255, 255));
        $inner = (int) ($big * 0.86);
        $offset = (int) (($big - $inner) / 2);
        imagecopyresampled($layer, $logo, $offset, $offset, 0, 0, $inner, $inner, imagesx($logo), imagesy($logo));

        imagecopyresampled($canvas, $layer, $x, $y, 0, 0, $size, $size, $big, $big);
        imagedestroy($layer);
    }
}
