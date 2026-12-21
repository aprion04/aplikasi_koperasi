<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Apakah token gateway WhatsApp sudah dikonfigurasi.
     */
    public function isConfigured(): bool
    {
        return filled(config('services.fonnte.token'));
    }

    /**
     * Kirim pesan WhatsApp melalui gateway Fonnte.
     *
     * @return array{success: bool, message: string}
     */
    public function send(string $target, string $message): array
    {
        if (! $this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Token WhatsApp gateway belum dikonfigurasi. Isi FONNTE_TOKEN pada file .env.',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => config('services.fonnte.token'),
            ])
                ->acceptJson()
                ->timeout(20)
                ->post(config('services.fonnte.url'), [
                    'target' => $target,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            $body = $response->json() ?? [];
            $berhasil = $response->successful() && (($body['status'] ?? true) !== false);

            if ($berhasil) {
                return [
                    'success' => true,
                    'message' => 'Pesan WhatsApp berhasil dikirim.',
                ];
            }

            $alasan = $body['reason'] ?? $body['detail'] ?? 'Gagal mengirim pesan WhatsApp.';

            Log::warning('Fonnte gagal mengirim pesan', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['success' => false, 'message' => $alasan];
        } catch (\Throwable $e) {
            Log::error('Fonnte error: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'Gagal menghubungi gateway WhatsApp: '.$e->getMessage(),
            ];
        }
    }
}
