<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protects the application with HTTP Basic Auth (ADMIN_USER / ADMIN_PASSWORD_HASH).
 * Applies to every environment. Without a configured password hash access is denied (503).
 */
class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = config('app.admin_user');
        $hash = config('app.admin_password_hash');

        if (blank($hash)) {
            abort(503, 'ADMIN_PASSWORD_HASH is not configured.');
        }

        $valid = hash_equals((string) $user, (string) $request->getUser())
            && Hash::check((string) $request->getPassword(), $hash);

        if (! $valid) {
            return response('Unauthorized', 401, ['WWW-Authenticate' => 'Basic realm="CookieSuite"']);
        }

        return $next($request);
    }
}
