<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyJwt
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('token');

        if (!$token) {
            return redirect('/')->withErrors(['token' => 'Please login to access this page.']);
        }

        try {
            \PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth::setToken($token)->authenticate();
        }
        catch (\Exception $e) {
            return redirect('/')->withErrors(['token' => 'Invalid or expired session. Please login again.']);
        }

        return $next($request);
    }
}
