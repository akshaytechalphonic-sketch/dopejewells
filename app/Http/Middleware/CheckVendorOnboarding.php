<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVendorOnboarding
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('seller')->user();

        if ($user) {
            // If active, prevent going back to onboarding unless it's a specific view
            if ($user->status === 'active') {
                if ($request->routeIs('seller.onboarding*')) {
                    return redirect()->route('seller.dashboard');
                }
                return $next($request);
            }

            // If onboarding is not completed (step < 7)
            if ($user->onboarding_step < 7 && !$request->routeIs('seller.onboarding*')) {
                return redirect()->route('seller.onboarding');
            }

            // If onboarding is completed but waiting for admin approval (status is pending_approval)
            if ($user->onboarding_step == 7 && $user->status !== 'active' && !$request->routeIs('seller.onboarding*')) {
                 return redirect()->route('seller.onboarding');
            }
        }

        return $next($request);
    }
}
