<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DiscordService
{
    public static function sendError($endpoint, $method, $message, $ip)
    {
        $webhookUrl = env('DISCORD_WEBHOOK_URL');
        if (!$webhookUrl) return;

        Http::post($webhookUrl, [
            'embeds' => [[
                'title'       => '🚨 Error 500 detectado',
                'color'       => 15158332,
                'fields'      => [
                    ['name' => 'Endpoint',  'value' => $endpoint,            'inline' => true],
                    ['name' => 'Método',    'value' => $method,              'inline' => true],
                    ['name' => 'IP',        'value' => $ip,                  'inline' => true],
                    ['name' => 'Error',     'value' => $message,             'inline' => false],
                    ['name' => 'Fecha',     'value' => now()->toDateTimeString(), 'inline' => true],
                ],
            ]],
        ]);
    }

    public static function sendRateLimit($endpoint, $ip, $attempts)
    {
        $webhookUrl = env('DISCORD_WEBHOOK_URL');
        if (!$webhookUrl) return;

        Http::post($webhookUrl, [
            'embeds' => [[
                'title'  => '⚠️ Rate Limit excedido',
                'color'  => 16776960,
                'fields' => [
                    ['name' => 'Endpoint',  'value' => $endpoint,            'inline' => true],
                    ['name' => 'IP',        'value' => $ip,                  'inline' => true],
                    ['name' => 'Intentos',  'value' => $attempts,            'inline' => true],
                    ['name' => 'Timestamp', 'value' => now()->toDateTimeString(), 'inline' => true],
                ],
            ]],
        ]);
    }
}
