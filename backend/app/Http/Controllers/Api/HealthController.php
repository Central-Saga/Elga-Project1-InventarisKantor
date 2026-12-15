<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $databaseOk = false;

        try {
            DB::connection()->getPdo();
            $databaseOk = true;
        } catch (Throwable) {
            $databaseOk = false;
        }

        $status = $databaseOk ? 'ok' : 'degraded';

        return response()->json([
            'status' => $status,
            'checks' => [
                'database' => $databaseOk ? 'ok' : 'error',
            ],
            'timestamp' => now()->toIso8601String(),
        ], $databaseOk ? 200 : 503);
    }
}
