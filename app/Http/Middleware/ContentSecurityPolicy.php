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

        
        // modern web application
        // $response->headers->set('Access-Control-Allow-Origin', 'https://your-frontend.com');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        $response->headers->set('Access-Control-Allow-Origin', '*');

        // csp
        $response->headers->set('Content-Security-Policy-Report-Only', "default-src 'self'; script-src 'self' https://trusted-scripts.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com https://fonts.bunny.net; frame-ancestors 'self'; connect-src 'self'");

        // anti click jacking, x-content
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=()');
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');


        if ($request->isMethod('OPTIONS')) {
            return response()->json([], 204);
        }
        
        // user agent fuzzer
        $userAgent = $request->header('User-Agent');

        // Block requests with empty or missing User-Agent
        if (empty($userAgent)) {
            return response()->json(['error' => 'User-Agent is required'], 400);
        }

        // Block requests with suspicious patterns (basic regex check)
        if (preg_match('/(sqlmap|acunetix|curl|wget|python|scanner|bot|fuzzer|attack)/i', $userAgent)) {
            return response()->json(['error' => 'Invalid User-Agent'], 403);
        }



        return $response;

        
        // uncomment in prod server
        // $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' https://trusted-scripts.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; font-src 'self' https://fonts.bunny.net; default-src 'self';");

    }
}
