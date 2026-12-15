<?php

namespace App\Http\Middleware;

use Phaseolies\Support\Facades\Auth;
use Phaseolies\Middleware\Contracts\Middleware;
use Phaseolies\Http\Response;
use Phaseolies\Http\Request;
use Closure;
use Phaseolies\Http\Exceptions\HttpResponseException;

class Authenticate implements Middleware
{
    /**
     * Handle an incoming request
     *
     * @param Request $request
     * @param \Closure(\Phaseolies\Http\Request) $next
     * @return \Phaseolies\Http\Response
     */
    public function __invoke(Request $request, Closure $next): Response
    {
        foreach (config('auth.actors') as $actor => $_) {
            if (Auth::actor($actor)->check()) {
                return $next($request);
            }
        }

        if ($request->prefersJsonResponse() || $request->wantsJson()) {
            throw new HttpResponseException('Unauthenticated', 401);
        }

        $this->setIntendedUrl($request);

        return redirect('/login');
    }

    /**
     * Stores the current full URL in the session to allow redirection
     *
     * @param Request $request
     * @return void
     */
    public function setIntendedUrl(Request $request): void
    {
        if ($request->getMethod() === 'GET') {
            $request->session()->put('url.intended', $request->fullUrl());
        }
    }
}
