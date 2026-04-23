<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AdminSetLocaleMiddleware;
use App\Http\Middleware\DelegateMiddleware;
use App\Http\Middleware\DelegationOwnerMiddleware;
use App\Http\Middleware\OtpVerifiedMiddleware;
use App\Http\Middleware\RateLimiterMiddleware;
use App\Http\Middleware\SetLocaleMiddleware;
use App\Http\Middleware\UserMiddleware;
use App\Http\Middleware\VerifiedMiddleware;
use App\Http\Middleware\XApiTokenMiddlleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

       $middleware->redirectGuestsTo(function(Request $request) {
        return route('login.form');
       });
       $middleware->redirectUsersTo(function(Request $request) {
        return route('admin.dashboard');
       });
        
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'user' => UserMiddleware::class,
            'verified' => VerifiedMiddleware::class,
            'otp' => OtpVerifiedMiddleware::class,
            'delegate' => DelegateMiddleware::class,
            'delegation.owner' => DelegationOwnerMiddleware::class,
        ]);

        $middleware->web(append:[
            AdminSetLocaleMiddleware::class,
        ]);
        $middleware->api(append:[
            'throttle:60,1',
            SetLocaleMiddleware::class,
            XApiTokenMiddlleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
      

$exceptions->render(function (ValidationException $e, $request) {
    // Only apply for API routes
    if ($request->is('api/*')) {
        // $firstMessage = collect($e->errors())->flatten()->first();

        return response()->json([
            'success' => false,
            'message' => __('api.something_went_wrong'), // first validation error
            'errors' => $e->errors(),   // all validation errors
            'data' => null,
        ], $e->status);
    }

    // Otherwise, let Laravel handle web validation normally
    return null;
});

    })->create();
