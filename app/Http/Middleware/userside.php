<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class userside
{
    public function handle(Request $request, Closure $next): Response
    {   
        if (Auth::check() && Auth::user()->user_type == 'user') {
            return $next($request);
        } elseif (Auth::check() && Auth::user()->user_type == 'admin') {
            return redirect('/admin/adminpanel');
        }

        return redirect('/login');
    }
}