<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores an uploaded raster image as a resized WebP on the "custom" disk.
 * SVG, animated GIF or anything GD cannot read is stored untouched.
 */
class ImageStore
{
    public const MAX_WIDTH = 1600;

    public const QUALITY = 78;

    public static function store(UploadedFile $file, string $dir): string
    {
        $image = self::load($file);

        if (! $image) {
            return $file->store($dir, 'custom');
        }

        $image = self::fit($image);
        $path = trim($dir, '/').'/'.Str::random(40).'.webp';

        ob_start();
        imagewebp($image, null, self::QUALITY);
        $data = ob_get_clean();

        Storage::disk('custom')->put($path, $data);

        return $path;
    }

    private static function load(UploadedFile $file): ?\GdImage
    {
        if (! function_exists('imagewebp') || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        $image = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if (! $image) {
            return null;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        return $image;
    }

    private static function fit(\GdImage $image): \GdImage
    {
        if (imagesx($image) <= self::MAX_WIDTH) {
            return $image;
        }

        return imagescale($image, self::MAX_WIDTH) ?: $image;
    }
}
