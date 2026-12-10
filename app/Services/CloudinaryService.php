<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integrasi ringan Cloudinary Signed Upload API (tanpa SDK berat).
 * Mengunggah gambar dari form admin ke Cloudinary dan mengembalikan secure_url (HTTPS)
 * yang sudah dioptimasi otomatis (f_auto,q_auto -> WebP/kompresi otomatis).
 */
class CloudinaryService
{
    public function isConfigured(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.api_key'))
            && filled(config('services.cloudinary.api_secret'));
    }

    /**
     * Unggah gambar ke Cloudinary (atau simpan lokal bila kredensial Cloudinary belum diisi saat dev/test).
     */
    public function uploadImage(UploadedFile $file, string $subFolder = 'umum'): string
    {
        if (! $this->isConfigured()) {
            return $this->storeLocalFallback($file, $subFolder);
        }

        $cloudName = (string) config('services.cloudinary.cloud_name');
        $apiKey = (string) config('services.cloudinary.api_key');
        $apiSecret = (string) config('services.cloudinary.api_secret');
        $rootFolder = trim((string) config('services.cloudinary.folder', 'sistem-pakar-bawang'), '/');
        $folder = $rootFolder.'/'.trim($subFolder, '/');

        $timestamp = time();
        $paramsToSign = [
            'folder' => $folder,
            'timestamp' => $timestamp,
        ];
        ksort($paramsToSign);

        $signatureBase = collect($paramsToSign)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');
        $signature = sha1($signatureBase.$apiSecret);

        $endpoint = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";

        $response = Http::timeout(30)
            ->attach(
                'file',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName() ?: 'upload.webp'
            )
            ->post($endpoint, [
                'api_key' => $apiKey,
                'timestamp' => $timestamp,
                'folder' => $folder,
                'signature' => $signature,
            ]);

        if (! $response->successful()) {
            $errMsg = $response->json('error.message') ?: $response->body();
            throw new RuntimeException('Gagal mengunggah foto ke Cloudinary: '.$errMsg);
        }

        $secureUrl = (string) $response->json('secure_url');
        if ($secureUrl === '') {
            throw new RuntimeException('Cloudinary tidak mengembalikan URL foto.');
        }

        // Sisipkan optimasi delivery otomatis (f_auto,q_auto) agar selalu ringan di HP petani
        return str_replace('/image/upload/', '/image/upload/f_auto,q_auto/', $secureUrl);
    }

    protected function storeLocalFallback(UploadedFile $file, string $subFolder): string
    {
        $ext = $file->getClientOriginalExtension() ?: 'webp';
        $filename = uniqid($subFolder.'_', true).'.'.$ext;
        $targetDir = public_path('images/uploads');

        if (! is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        $file->move($targetDir, $filename);

        return 'images/uploads/'.$filename;
    }
}
