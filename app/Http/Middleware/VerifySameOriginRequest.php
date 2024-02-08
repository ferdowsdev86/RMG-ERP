<?php

namespace App\Http\Middleware;

use Closure;

class VerifySameOriginRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (stripos($request->headers->get('referer'), config('app.url')) !== 0) {
            $message = 'We received this request comming from outside the system.';
            if ($request->wantsJson()) {
                return response()->json(['type' => 'error', 'message' => $message], 403);
            }

            return abort(403, $message);
        }
        
        return $next($request);
    }
}
