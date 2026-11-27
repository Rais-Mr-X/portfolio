<?php

use App\Http\Middleware\Administrateur;
use App\Http\Middleware\ProtegerContreLesRobots;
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
        $middleware->alias(['administrateur' => Administrateur::class]);
        // Alwaysdata termine le HTTPS sur son proxy : on lui fait confiance pour l'adresse et le protocole d'origine.
        $middleware->trustProxies(at: '*');
        $middleware->web(append: [ProtegerContreLesRobots::class, 'throttle:navigation']);
        $middleware->redirectGuestsTo(fn (): string => route('connexion'));
        $middleware->redirectUsersTo(fn (): string => route('administration.tableau-de-bord'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
