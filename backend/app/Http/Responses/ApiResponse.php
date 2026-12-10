<?php

namespace App\Http\Responses;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Format respons API seragam.
 * Sukses: {success: true, message, data, meta?}   Galat: {success: false, message, errors?}
 */
class ApiResponse
{
    public static function sukses(string $message, mixed $data = null, int $status = 200, ?array $meta = null): JsonResponse
    {
        $isi = ['success' => true, 'message' => $message, 'data' => $data];
        if ($meta !== null) {
            $isi['meta'] = $meta;
        }

        return response()->json($isi, $status);
    }

    public static function galat(string $message, int $status, ?array $errors = null, array $headers = []): JsonResponse
    {
        $isi = ['success' => false, 'message' => $message];
        if ($errors !== null) {
            $isi['errors'] = $errors;
        }

        return response()->json($isi, $status, $headers);
    }

    /**
     * Ubah exception menjadi respons galat seragam. Dipanggil dari bootstrap/app.php untuk request API/JSON.
     * Pesan exception asli tidak pernah dikirim untuk galat 5xx; detailnya tetap dicatat di log oleh Laravel.
     */
    public static function dariException(Throwable $e): ?JsonResponse
    {
        return match (true) {
            $e instanceof HttpResponseException => null, // respons sudah jadi, biarkan Laravel memakainya
            $e instanceof AuthenticationException => self::galat('Token tidak ada, tidak valid, atau sudah kedaluwarsa.', 401),
            $e instanceof ValidationException => self::galat('Data yang dikirim tidak valid.', 422, $e->errors()),
            $e instanceof HttpExceptionInterface => self::dariHttpException($e),
            default => self::galat('Terjadi kesalahan pada server.', 500),
        };
    }

    private static function dariHttpException(HttpExceptionInterface $e): JsonResponse
    {
        $kode = $e->getStatusCode();
        $pesan = match ($kode) {
            403 => $e->getMessage() ?: 'Anda tidak berhak mengakses data ini.',
            404 => 'Data tidak ditemukan.',
            405 => 'Metode HTTP tidak didukung untuk alamat ini.',
            419 => 'Sesi telah berakhir. Muat ulang halaman.',
            429 => 'Terlalu banyak permintaan. Coba lagi nanti.',
            503 => 'Layanan sedang dalam pemeliharaan.',
            default => $kode >= 500 ? 'Terjadi kesalahan pada server.' : 'Permintaan tidak dapat diproses.',
        };

        return self::galat($pesan, $kode, null, $e->getHeaders());
    }
}
