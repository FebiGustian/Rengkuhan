<?php

namespace App\Http\Middleware;

use App\Services\IngatLoginService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PulihkanLogin
{
    public function __construct(private readonly IngatLoginService $ingatLogin) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('auth_id')) {
            $this->ingatLogin->pulihkan($request);
        }

        return $next($request);
    }
}
