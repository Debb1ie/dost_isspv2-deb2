<?php

namespace App\Http\Middleware;

use App\Models\UserProfileModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserFirstLoginMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // checkUserFirstLogin
        $checkUser = UserProfileModel::find(auth()->id());
        if ($checkUser) return $next($request);
        return redirect()->route('first-login');
    }
}
