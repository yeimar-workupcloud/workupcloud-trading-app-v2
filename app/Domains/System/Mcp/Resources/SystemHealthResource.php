<?php

namespace App\Domains\System\Mcp\Resources;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class SystemHealthResource extends Resource
{
    protected string $uri = 'system://health';

    protected string $name = 'system-health';

    protected string $description = 'Current system health status (DB, Cache).';

    public function handle(Request $request): Response|ResponseFactory
    {
        $dbStatus = 'ok';
        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $dbStatus = 'error';
        }

        $redisStatus = 'ok';
        try {
            Redis::connection()->ping();
        } catch (\Exception $e) {
            $redisStatus = 'error';
        }

        return Response::structured([
            'status' => ($dbStatus === 'ok' && $redisStatus === 'ok') ? 'healthy' : 'degraded',
            'database' => $dbStatus,
            'redis' => $redisStatus,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
