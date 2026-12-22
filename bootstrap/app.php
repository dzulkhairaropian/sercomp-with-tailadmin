<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

require_once __DIR__.'/../app/helpers.php';

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(prepend: [\App\Http\Middleware\UseDemoDatabase::class]);
        $middleware->redirectGuestsTo(fn () => portal_route(staff_portal().'.login'));

        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'workshop.staff' => \App\Http\Middleware\EnsureWorkshopStaff::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
