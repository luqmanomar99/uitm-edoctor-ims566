<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isStaff()) {
            return redirect()->route('home')->with('error', 'Only medical officers or consultants can open the Duty Panel.');
        }

        return $next($request);
    }
}
