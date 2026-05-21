<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Generar un nonce único por request para CSP inline scripts
        $nonce = Str::random(24);
        app()->instance('csp_nonce', $nonce);

        /** @var Response $response */
        $response = $next($request);

        $headers = config('security.headers');

        // Reemplazar el placeholder {nonce} con el nonce real
        $csp = str_replace('{nonce}', $nonce, $headers['csp']);

        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('X-Frame-Options', $headers['x_frame_options']);
        $response->headers->set('X-Content-Type-Options', $headers['x_content_type_options']);
        $response->headers->set('Referrer-Policy', $headers['referrer_policy']);
        $response->headers->set('Permissions-Policy', $headers['permissions_policy']);

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', $headers['hsts']);
        }

        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
