<?php

namespace App\Http\Middleware;

use Closure;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class CheckAge
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // أولاً: تحقق أن المستخدم مسجل دخول
        // if (!Auth::check()) {
        //     return redirect()->route('login');
        // }

        $age = Auth::user()->age;

        if ($age < 18) {
            return redirect()->route('ajax.offer.all');
        }

        return $next($request);
    }
}
