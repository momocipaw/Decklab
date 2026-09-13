<?php

clearstatcache();

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'customer.guest' => \App\Http\Middleware\RedirectIfCustomer::class,
        ]);

        // Redirect unauthenticated requests (auth:customer guard) to customer login page.
        // Without this, Laravel tries to redirect to route('login') which doesn't exist.
        $middleware->redirectGuestsTo(function ($request) {
            return route('customer.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\ErrorException $e) {
            if (str_contains($e->getMessage(), 'filemtime(): stat failed')) {
                clearstatcache();
                @mkdir(storage_path('framework/views'), 0777, true);
                return redirect(request()->fullUrl());
            }
        });
    })->create();
