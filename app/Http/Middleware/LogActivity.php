<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate($request, $response)
    {
        if (Auth::check()) {
            $path = $request->path();
            
            if ($path === 'login' && $request->isMethod('post') && $response->getStatusCode() === 302) {
                if (session()->has('login_errors') || !$response->isRedirect('/dashboard')) {
                    return;
                }
                ActivityLogger::logAuth('Login', 'User login ke sistem');
            }
            
            if ($path === 'logout' && $request->isMethod('post')) {
                ActivityLogger::logAuth('Logout', 'User logout dari sistem');
            }
        }
    }
}