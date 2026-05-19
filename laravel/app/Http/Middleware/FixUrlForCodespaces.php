<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;

class FixUrlForCodespaces
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        Log::info('FixUrlForCodespaces - Host: ' . $host . ', Scheme: ' . $request->getScheme());
        
        // Si le domaine contient github.dev (Codespaces)
        if (str_contains($host, 'github.dev')) {
            // Forcer HTTPS et le domaine Codespaces pour toutes les URLs générées
            $url = 'https://' . $host;
            
            Log::info('Configuring for Codespaces: ' . $url);
            
            config(['app.url' => $url]);
            URL::forceRootUrl($url);
            URL::forceScheme('https');
        }

        return $next($request);
    }
}

