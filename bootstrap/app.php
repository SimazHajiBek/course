<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Console\command\expiration;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        //web: __DIR__ . '/../routes/web.php',
        web: [
            __DIR__ . '/../routes/web.php',
            __DIR__ . '/../routes/student.php',   // ← أضف ملفك هنا
            __DIR__ . '/../routes/teacher.php',   // ← أضف ملفك هنا
        ],

        api: __DIR__ . '/../routes/api.php',   // 👈 أضف هذا السطر
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // إضافة Middleware الخاصة بـ mcamara
        $middleware->alias([
            'localize'              => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect'  => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect'  => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath'        => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
            'checkage'        => \App\Http\Middleware\CheckAge::class,
            'auth' => \App\Http\Middleware\Authenticate::class,

        ]);
    })
    ->withSchedule(function (Illuminate\Console\Scheduling\Schedule $schedule) {
        // هنا تضيف مهامك
        // $schedule->command('user:expire')->everyMinute();
        $schedule->command('notify:email')->everyMinute();
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
