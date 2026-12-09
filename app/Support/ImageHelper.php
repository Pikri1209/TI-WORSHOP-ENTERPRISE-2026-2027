<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    public static function thumbRelativePath(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }
        $name = pathinfo($relativePath, PATHINFO_FILENAME);
        return $name !== '' ? "produk/thumbs/{$name}.jpg" : null;
    }

    public static function hdRelativePath(?string $relativePath): ?string
    {
        if (! $relativePath) {
            return null;
        }
        $name = pathinfo($relativePath, PATHINFO_FILENAME);
        return $name !== '' ? "produk/hd/{$name}.jpg" : null;
    }

    /**
     * Generate compressed JPEG thumbnail and HD web copy for a public product image.
     */
    public static function generateVariants(?string $relativePath): void
    {
        if (! $relativePath || ! function_exists('imagejpeg')) {
            return;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($relativePath)) {
            return;
        }

        $srcFull = $disk->path($relativePath);
        $thumbRel = self::thumbRelativePath($relativePath);
        $hdRel = self::hdRelativePath($relativePath);

        if ($thumbRel) {
            self::resizeToJpeg($srcFull, $disk->path($thumbRel), 520, 80);
        }
        if ($hdRel && filesize($srcFull) > 150 * 1024) {
            self::resizeToJpeg($srcFull, $disk->path($hdRel), 1100, 84);
        }
    }

    public static function deleteVariants(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }
        $disk = Storage::disk('public');
        foreach ([$relativePath, self::thumbRelativePath($relativePath), self::hdRelativePath($relativePath)] as $path) {
            if ($path && $disk->exists($path)) {
                $disk->delete($path);
            }
        }
    }

    private static function resizeToJpeg(string $srcPath, string $destPath, int $maxDim, int $quality): bool
    {
        $info = @getimagesize($srcPath);
        if (! $info || empty($info[0]) || empty($info[1])) {
            return false;
        }

        [$w, $h] = [$info[0], $info[1]];
        $mime = $info['mime'] ?? '';

        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($srcPath),
            'image/png'  => @imagecreatefrompng($srcPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($srcPath) : null,
            'image/gif'  => @imagecreatefromgif($srcPath),
            default      => null,
        };

        if (! $src) {
            return false;
        }

        // Fix EXIF orientation on JPEGs from phone cameras
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($srcPath);
            $orientation = $exif['Orientation'] ?? 1;
            $rotated = match ($orientation) {
                3 => imagerotate($src, 180, 0),
                6 => imagerotate($src, -90, 0),
                8 => imagerotate($src, 90, 0),
                default => null,
            };
            if ($rotated) {
                imagedestroy($src);
                $src = $rotated;
                $w = imagesx($src);
                $h = imagesy($src);
            }
        }

        $scale = ($w > $maxDim || $h > $maxDim) ? min($maxDim / $w, $maxDim / $h) : 1.0;
        $newW = max(1, (int) round($w * $scale));
        $newH = max(1, (int) round($h * $scale));

        $dst = imagecreatetruecolor($newW, $newH);
        // White background for transparent PNGs
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);

        $dir = dirname($destPath);
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        imageinterlace($dst, true);
        $ok = @imagejpeg($dst, $destPath, $quality);

        imagedestroy($src);
        imagedestroy($dst);

        return $ok;
    }
}
