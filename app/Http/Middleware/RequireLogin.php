<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('member_id')
        ) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses fitur Cookspace.');
        }

        return $next($request);
    }
}