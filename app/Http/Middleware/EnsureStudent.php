<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allows only UiTM students to submit or edit student consultation requests.
 */
class EnsureStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('warning', 'Please log in with your UiTM Student ID to continue.');
        }

        if (Auth::user()->isStaff()) {
            return redirect()->route('doctor.panel')
                ->with('warning', 'Please log in as a student to submit a new consultation request.');
        }

        return $next($request);
    }
}
