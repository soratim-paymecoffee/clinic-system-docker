<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*'),
        );

        // Catch "foreign key constraint" DB errors (e.g. trying to delete a
        // room/medicine/doctor/etc that still has invoices or appointments
        // pointing at it) and show a friendly message instead of a 500 page.
        $exceptions->render(function (\Illuminate\Database\QueryException $e, Request $request) {
            $isForeignKeyViolation = str_contains($e->getMessage(), 'foreign key constraint')
                || $e->getCode() === '23503'; // PostgreSQL FK violation SQLSTATE

            if ($isForeignKeyViolation && $request->method() === 'DELETE') {
                return back()->with('error', 'This record can\'t be deleted because it is still linked to other records (e.g. invoices or appointments). Remove those first.');
            }
        });
    })->create();
