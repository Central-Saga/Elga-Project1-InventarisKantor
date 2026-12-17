<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class EnsureIdempotency
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');
        if (! $key || ! $request->isMethod('POST')) {
            return $next($request);
        }

        $userId = $request->user()?->id ?? 'guest';
        $cacheKey = 'idempotency:'.sha1($userId.':'.$request->path().':'.$key);

        if ($cached = Cache::get($cacheKey)) {
            return response()->json($cached['body'], $cached['status'])
                ->header('X-Idempotent-Replay', 'true');
        }

        $response = $next($request);

        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
            $decoded = json_decode((string) $response->getContent(), true);
            if (is_array($decoded)) {
                Cache::put($cacheKey, [
                    'status' => $response->getStatusCode(),
                    'body' => $decoded,
                ], now()->addMinutes(10));
            }
        }

        return $response;
    }
}
