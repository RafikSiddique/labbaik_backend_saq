<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPortalAuth
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) $request->session()->get('admin_portal_authenticated', false)) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
