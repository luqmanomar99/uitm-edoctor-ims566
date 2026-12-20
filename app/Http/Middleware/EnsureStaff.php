<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allows only Pusat Kesihatan UiTM consultants (doctor, counselor, quit_consultant).
 */
class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('warning', 'Please log in with your UiTM Staff ID to continue.');
        }

        if (!Auth::user()->isStaff()) {
            return redirect()->route('home')
                ->with('danger', 'Access denied. That page is only for Pusat Kesihatan UiTM consultants.');
        }

        return $next($request);
    }
}
