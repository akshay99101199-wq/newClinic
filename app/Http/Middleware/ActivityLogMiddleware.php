<?php

namespace App\Http\Middleware;

use App\Models\Activitylog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check()) {
            $parameters = $request->input();

            unset(
                $parameters['_token'],
                $parameters['password'],
                $parameters['password_confirmation'],
                $parameters['confirm_password'],
                $parameters['aadhar_no'],
                $parameters['pan_no'],
                $parameters['account']
            );

            Activitylog::create([
                'userId' => auth()->id(),
                'ipAddress' => $request->ip(),
                'userAgent' => $request->userAgent(),
                'geoLocation' => null,
                'url' => $request->fullUrl(),
                'parameters' => json_encode([
                    'method' => $request->method(),
                    'route' => $request->route()?->getName(),
                    'path' => $request->path(),
                    'parameters' => $parameters,
                ]),
            ]);
        }

        return $response;
    }
}
