<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanAccessDashboard
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canAccessDashboard()) {
            return redirect()
                ->route('frontend.home')
                ->with('error', 'لا يمكنك الوصول إلى لوحة التحكم.');
        }

        return $next($request);
    }
}
