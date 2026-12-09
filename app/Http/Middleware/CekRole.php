<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Determine whether the request comes directly from the local host machine
     * (127.0.0.1 / localhost) without going through an external tunnel or LAN IP.
     */
    public static function isLocalOwner(Request $request): bool
    {
        $remoteAddr = (string) $request->server('REMOTE_ADDR');
        $host = strtolower((string) $request->getHost());
        $hasProxyHeaders = $request->headers->has('X-Forwarded-For')
            || $request->headers->has('X-Forwarded-Host')
            || $request->headers->has('X-Real-IP')
            || $request->headers->has('Forwarded');

        return in_array($remoteAddr, ['127.0.0.1', '::1'], true)
            && in_array($host, ['127.0.0.1', 'localhost', '::1'], true)
            && ! $hasProxyHeaders;
    }

    /**
     * Determine whether internal roles (admin & supplier) may access from this request.
     * On local dev environments (LOCAL_ONLY_INTERNAL_ROLES=true), only localhost is allowed;
     * on hosted production deployments (LOCAL_ONLY_INTERNAL_ROLES=false), authenticated internal roles work.
     */
    public static function canAccessInternalRoles(Request $request): bool
    {
        if (! (bool) config('app.local_only_internal_roles', false)) {
            return true;
        }

        return self::isLocalOwner($request);
    }

    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! self::canAccessInternalRoles($request) && ! in_array($role, ['pembeli', 'penjual'], true)) {
            abort(403, 'Halaman Admin dan Supplier hanya dapat diakses dari perangkat pemilik (localhost).');
        }

        if ($request->user()?->role_aktor !== $role) {
            abort(403, 'Akses ditolak');
        }
        return $next($request);
    }
}
