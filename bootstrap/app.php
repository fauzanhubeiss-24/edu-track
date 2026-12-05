<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class, // nama middleware untuk role admin
        ]);

        $middleware->redirectGuestsTo('/login'); // jika belum login, arahkan ke halaman login
    })
    ->withExceptions(function (Exceptions $exceptions): void { // Mengatur penanganan error Laravel
    $exceptions->shouldRenderJsonWhen( // Menentukan error ditampilkan dalam format JSON
        fn (Request $request) => $request->is('api/*') || $request->expectsJson(), // Mengecek URL API atau request yang meminta JSON
    );
    })->create(); // Membuat konfigurasi aplikasi Laravel
