<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (method_exists($response, 'header')) {
            $response->header('X-Frame-Options', 'SAMEORIGIN');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('X-XSS-Protection', '1; mode=block');
            $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
            
            // Content Security Policy
            $csp = "default-src 'self'; "
                 . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com; "
                 . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net https://cdn.jsdelivr.net https://unpkg.com; "
                 . "font-src 'self' data: https://fonts.gstatic.com https://fonts.bunny.net; "
                 . "img-src 'self' data: https:; "
                 . "media-src 'self' https: data: blob:; "
                 . "connect-src 'self' https:; "
                 . "frame-src 'self' https://www.google.com https://maps.google.com;";
                 
            $response->header('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
