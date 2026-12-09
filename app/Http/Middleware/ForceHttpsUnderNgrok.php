<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ForceHttpsUnderNgrok
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the request's host ends with '.ngrok-free.app'
        if (str_ends_with($request->getHost(), '.ngrok-free.app')) {
            // Force Laravel's URL generator to use HTTPS
            URL::forceScheme('https');
            
            // Optional: Force the request itself to be treated as secure
            $request->server->set('HTTPS', 'on');
        }
        return $next($request);
    }
}
