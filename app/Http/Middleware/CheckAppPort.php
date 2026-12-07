<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAppPort
{
    public function handle(
        Request $request,
        Closure $next,
        string $port
    ): Response {

        $applicationPort = (int) $request->server->get('SERVER_PORT', $request->getPort());
        $isTrustedTunnelRequest = $request->isFromTrustedProxy()
            && $request->headers->has('X-Forwarded-Proto');

        if ($applicationPort !== (int) $port && ! $isTrustedTunnelRequest) {
            abort(403, 'Akses tidak diizinkan melalui port ini.');
        }

        return $next($request);
    }
}
