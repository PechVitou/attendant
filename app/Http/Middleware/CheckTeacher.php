<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckTeacher
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || !$user->profile || $user->profile->user_type_id != 1) {
            // User is either not logged in, or not a teacher (user_type_id 1)
            return redirect('/login')->with('error', 'Access denied.');
        }

        return $next($request);
    }
}