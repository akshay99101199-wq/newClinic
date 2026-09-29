<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authmiddileware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to access this page');
        }

        $user = Auth::user();
        if (! $user->clinic_id) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'You do not have a Clinic Branch assigned');
        }

        return $next($request);
    }
}
