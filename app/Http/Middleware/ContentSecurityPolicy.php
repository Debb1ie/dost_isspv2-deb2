<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Content-Security-Policy-Report-Only', "default-src 'self'; script-src 'self' https://trusted-scripts.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; font-src 'self' https://fonts.bunny.net; default-src 'self'; frame-ancestors 'self';");

        // uncomment in prod server
        // $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' https://trusted-scripts.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; font-src 'self' https://fonts.bunny.net; default-src 'self';");


        return $response;

    }
}
