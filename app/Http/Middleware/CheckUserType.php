<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserType
{
    /**
     * Handle an incoming request.
     * $types is an array of allowed user_type_id(s).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$types
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$types)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Make sure user has profile loaded and user_type_id in allowed types
        if ($user->profile && in_array($user->profile->user_type_id, $types)) {
            return $next($request);
        }

        // Otherwise redirect or abort
        abort(403, 'Unauthorized');
    }
}