<?php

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
        // Faire confiance à tous les domaines en développement
        $middleware->trustHosts(at: ['.*']);
        
        // Faire confiance aux en-têtes de proxy (pour Codespaces)
        $middleware->trustProxies(at: '*');
        
        // Corriger les URLs pour Codespaces
        $middleware->append(\App\Http\Middleware\FixUrlForCodespaces::class);
        
        // Ajouter la middleware admin
        $middleware->alias('admin', \App\Http\Middleware\IsAdmin::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
