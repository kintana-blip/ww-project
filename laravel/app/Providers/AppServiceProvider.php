<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // En dev local, configurer correctement les URLs
        if (app()->environment('local')) {
            // Vérifier l'en-tête Host pour déterminer si c'est Codespaces
            $host = request()->getHost() ?? env('HTTP_HOST');
            
            if ($host && str_contains($host, 'github.dev')) {
                // Codespaces - forcer HTTPS et le domaine correct
                URL::forceScheme('https');
                URL::forceRootUrl('https://' . $host);
            }
        }
    }
}
