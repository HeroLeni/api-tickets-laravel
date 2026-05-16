<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use App\Services\DiscordService;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(10)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    DiscordService::sendRateLimit(
                        $request->path(),
                        $request->ip(),
                        $headers['X-RateLimit-Limit'] ?? 10
                    );

                    return response()->json([
                        'success' => false,
                        'message' => 'Demasiadas solicitudes. Intenta en un momento.'
                    ], 429, $headers);
                });
        });
    }
}
