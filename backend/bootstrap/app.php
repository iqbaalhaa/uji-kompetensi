<?php

use App\Http\Middleware\CekPeran;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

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
            ? new AuthorizationException('Anda tidak berhak melakukan tindakan ini.')
            : $e);
    })->create();
