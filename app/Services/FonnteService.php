<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public function sendMessage(string $target, string $message): bool
    {
        $token = env('FONNTE_TOKEN');

        if (!$token) {
            Log::warning('Fonnte token is not set. WhatsApp message was not sent.');
            return false;
        }

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Authorization' => $token,
                ])->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully to ' . $target);
                return true;
            }

            Log::error('Fonnte API error: ' . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error('Fonnte Exception: ' . $e->getMessage());
            return false;
        }
    }
}
