<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class UploadHelper
{
    /** Aturan validasi gambar unggahan (maks. 4 MB), dipakai semua modul. */
    public const IMAGE_RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public')
            ?: throw new RuntimeException('Gagal menyimpan file.');
    }

    /**
     * Simpan gambar sebagai WebP (kualitas 82, lebar dibatasi $maxWidth) agar ringan; transparansi dipertahankan.
     * Bila ekstensi GD/WebP tidak ada atau gambar tidak terbaca, file asli disimpan apa adanya.
     */
    public static function storeImage(UploadedFile $file, string $directory, int $maxWidth = 1600): string
    {
        if (! function_exists('imagewebp')) {
            return self::store($file, $directory);
        }

        $data = @file_get_contents($file->getRealPath());
        $image = $data === false ? false : @imagecreatefromstring($data);

        if ($image === false) {
            return self::store($file, $directory);
        }

        imagepalettetotruecolor($image);

        if (imagesx($image) > $maxWidth) {
            $image = imagescale($image, $maxWidth) ?: $image;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, 82);
        $webp = (string) ob_get_clean();

        $path = trim($directory, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $webp) || throw new RuntimeException('Gagal menyimpan file.');

        return $path;
    }

    public static function delete(?string $path): void
    {
        // URL penuh (foto placeholder dari seeder) bukan file di disk, jadi dilewati.
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }

    /** URL tampil untuk path tersimpan: URL penuh dipakai apa adanya; kosong menghasilkan null. */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }
}
