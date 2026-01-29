<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;

class RedirectToAdminLogin extends Authenticate
{
    /**
     * Handle an unauthenticated user.
     */
    protected function redirectTo($request): ?string
    {
        if (!$request->expectsJson()) {
            return route('admin_login'); // Your admin login route
        }
        
        return null;
    }
}