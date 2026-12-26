<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class EvidenceUploadService
{
    private const ALLOWED_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Simpan bukti foto keluhan pelanggan ke disk privat (bukan disk public).
     */
    public function store(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();
        if ($realPath === false || @getimagesize($realPath) === false) {
            throw new InvalidArgumentException('File yang diunggah bukan gambar valid.');
        }

        $mime = (string) $file->getMimeType();
        if (! array_key_exists($mime, self::ALLOWED_EXTENSIONS)) {
            throw new InvalidArgumentException('Format gambar harus JPG, PNG, atau WEBP.');
        }

        $extension = self::ALLOWED_EXTENSIONS[$mime];
        $directory = 'evidence/'.now('Asia/Jakarta')->format('Y/m');
        $filename = Str::uuid()->toString().'.'.$extension;

        $path = $file->storeAs($directory, $filename, 'local');

        if ($path === false) {
            throw new InvalidArgumentException('Gagal menyimpan bukti foto.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk('local')->delete($path);
        }
    }
}
