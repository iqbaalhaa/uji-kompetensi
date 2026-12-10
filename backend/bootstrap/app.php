<?php

use App\Http\Middleware\CekPeran;
use App\Http\Responses\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Halaman login ada di "/" (route 'login'); "/login" hanya untuk POST.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo('/dashboard');
        $middleware->alias(['peran' => CekPeran::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Pesan bawaan Gate berbahasa Inggris; ganti ke Bahasa Indonesia.
        $exceptions->map(fn (AuthorizationException $e) => $e->getMessage() === 'This action is unauthorized.'
            ? new AuthorizationException(request()->is('api/*')
                ? 'Anda tidak berhak mengakses data ini.'
                : 'Anda tidak berhak melakukan tindakan ini.')
            : $e);

        $json = fn (Request $request) => $request->is('api/*') || $request->expectsJson();
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $json($request));
        $exceptions->render(fn (Throwable $e, Request $request) => $json($request) ? ApiResponse::dariException($e) : null);
    })->create();
