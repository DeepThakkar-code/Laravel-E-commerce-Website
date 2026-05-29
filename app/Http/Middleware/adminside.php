<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class adminside
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->user_type == 'admin') {
            return $next($request);
        } elseif (Auth::check() && Auth::user()->user_type == 'user') {
            return redirect('/');
        }

        return redirect('/login');
    }
}