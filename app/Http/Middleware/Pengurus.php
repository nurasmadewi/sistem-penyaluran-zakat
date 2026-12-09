<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Pengurus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! User::query()->exists()) {
            return redirect('/setup');
        }
        if (! $request->user()) {
            return redirect('/login');
        }

        return $next($request);
    }
}
