<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class Gambar
{
    /**
     * Perkecil gambar (maks 1200 px, rasio tetap, tidak diperbesar),
     * simpan sebagai JPG ke disk 'public', lalu kembalikan path-nya.
     */
    public static function simpan(UploadedFile $file, string $folder, int $maks = 1200, int $kualitas = 80): string
    {
        $manager = new ImageManager(new Driver());

        $gambar = $manager->read($file->getRealPath());
        $gambar->scaleDown(width: $maks, height: $maks);

        $path = $folder . '/' . Str::uuid() . '.jpg';
        Storage::disk('public')->put($path, (string) $gambar->toJpeg(quality: $kualitas));

        return $path;
    }
}