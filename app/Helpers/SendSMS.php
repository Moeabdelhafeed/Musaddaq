<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendSMS
{
    /**
     * Auto-detect SMS type based on message content:
     * - If contains Arabic characters → type = 4
     * - If all English + special characters → type = 3
     * - If all English (no special chars) → type = 1
     */
    private static function detectType(string $message): int
    {
        // Check if message contains Arabic characters (Arabic Unicode range: 0600-06FF)
        $hasArabic = preg_match('/[\x{0600}-\x{06FF}]/u', $message);
        
        if ($hasArabic) {
            return 4; // Arabic message
        }
        
        // Check if message contains special characters (non-alphanumeric, non-space)
        // Exclude common punctuation that might be in English messages
        $hasSpecialChars = preg_match('/[^a-zA-Z0-9\s.,!?\-()]/u', $message);
        
        if ($hasSpecialChars) {
            return 3; // English + special characters
        }
        
        return 1; // Plain English (numbers and letters only)
    }

    public static function send(string $to, string $message, ?int $type = null): array
    {
        $base = rtrim(env('AMS_BASE_URL'), '/');
        $url  = $base . '/websms';

        // Basic validation (matches doc expectations)
        $to = preg_replace('/\s+/', '', $to); // remove spaces

        // Auto-detect type if not provided
        if ($type === null) {
            $type = self::detectType($message);
            Log::info('AMS SMS type auto-detected', [
                'detected_type' => $type,
                'message_preview' => mb_substr($message, 0, 60),
            ]);
        }

        // NOTE: doc says "&" and "#" are restricted in text
        if (str_contains($message, '&') || str_contains($message, '#')) {
            Log::warning('AMS SMS blocked due to restricted characters (& or #)', [
                'to' => $to,
                'type' => $type,
                'message_preview' => mb_substr($message, 0, 60),
            ]);

            return [
                'success' => false,
                'error'   => 'Message contains restricted characters (& or #).',
            ];
        }

        $params = [
            'user'       => env('AMS_USER'),
            'pass'       => env('AMS_PASS'),
            'sid'        => env('AMS_SENDER'),
            'mno'        => $to,
            'type'       => $type,
            'text'       => $message,
            'respformat' => 'json',
        ];

        // ✅ Log request (don’t log the password)
        Log::info('AMS SMS sending request', [
            'url'    => $url,
            'params' => array_merge($params, ['pass' => '***']),
            'full_query_preview' => $url . '?' . http_build_query(array_merge($params, ['pass' => '***'])),
        ]);

        try {
            $response = Http::timeout(20)
                ->retry(2, 300) // retry twice with 300ms delay (optional)
                ->get($url, $params);

            $status = $response->status();
            $raw    = $response->body();

            // ✅ Log response
            Log::info('AMS SMS response', [
                'http_status' => $status,
                'raw'         => $raw,
                'json'        => $response->json(),
            ]);

            // AMS JSON success example: {"Response":["1912181513205684021"]}
            $json = $response->json();
            $messageId = null;

            if (is_array($json) && isset($json['Response'][0])) {
                $messageId = $json['Response'][0];
            }

            return [
                'success'    => $response->successful() && $messageId !== null,
                'message_id' => $messageId,
                'http_status'=> $status,
                'data'       => $json,
                'raw'        => $raw,
            ];
        } catch (\Throwable $e) {
            Log::error('AMS SMS exception', [
                'error' => $e->getMessage(),
                'url'   => $url,
                'to'    => $to,
                'type'  => $type,
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Check delivery status by message id (respid) - matches /websmsstatus in doc.
     */
    public static function status(string $messageId): array
    {
        $base = rtrim(env('AMS_BASE_URL'), '/');
        $url  = $base . '/websmsstatus';

        Log::info('AMS SMS status request', [
            'url' => $url,
            'respid' => $messageId,
        ]);

        try {
            $response = Http::timeout(20)->get($url, [
                'respid' => $messageId,
            ]);

            Log::info('AMS SMS status response', [
                'http_status' => $response->status(),
                'raw' => $response->body(),
            ]);

            return [
                'success' => $response->successful(),
                'http_status' => $response->status(),
                'raw' => trim($response->body()), // e.g. DELIVRD / ATES / UNDELIV ...
            ];
        } catch (\Throwable $e) {
            Log::error('AMS SMS status exception', [
                'error' => $e->getMessage(),
                'respid' => $messageId,
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
}
