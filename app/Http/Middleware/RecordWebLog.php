<?php

namespace App\Http\Middleware;

use App\Models\WebLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordWebLog
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethodSafe() || $request->user()) {
            WebLog::create([
                'user_id' => $request->user()?->id,
                'method' => $request->method(),
                'path' => '/' . ltrim($request->path(), '/'),
                'action' => $request->route()?->getName(),
                'status_code' => $response->getStatusCode(),
                'ip_address' => $this->clientIp($request),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return $response;
    }

    private function clientIp(Request $request): ?string
    {
        $forwarded = $request->headers->get('CF-Connecting-IP')
            ?: $request->headers->get('True-Client-IP')
            ?: $request->headers->get('X-Real-IP');

        if ($forwarded && filter_var(trim($forwarded), FILTER_VALIDATE_IP)) {
            return trim($forwarded);
        }

        foreach ($request->getClientIps() as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP) && !in_array($ip, ['127.0.0.1', '::1'], true)) {
                return $ip;
            }
        }

        return $request->ip();
    }
}
