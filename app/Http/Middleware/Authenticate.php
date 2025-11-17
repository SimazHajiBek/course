<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{


    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {

            if ($request->is('teacher/*')) {
                return route('teacher.login');
            }

            if ($request->is('student/*')) {
                return route('student.login');
            }

            return route('login'); // صفحة تسجيل دخول العامة
        }
    }
}
