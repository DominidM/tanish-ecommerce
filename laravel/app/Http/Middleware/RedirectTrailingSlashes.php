<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectTrailingSlashes
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();

        if (
            $request->isMethod('GET')
            && $path !== '/'
            && str_ends_with($path, '/')
        ) {
            $query = $request->getQueryString();
            $target = rtrim($path, '/').($query ? '?'.$query : '');

            return redirect()->to($target, 301);
        }

        return $next($request);
    }
}
