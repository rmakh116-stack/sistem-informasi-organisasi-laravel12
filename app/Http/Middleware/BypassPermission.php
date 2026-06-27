<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BypassPermission
{
    /**
     * Fallback middleware when Spatie Permission is unavailable.
     * Logs a warning so developers are aware that permission checks are bypassed.
     */
    public function handle(Request $request, Closure $next, ...$args)
    {
        Log::warning('BypassPermission: Spatie Permission tidak tersedia. Permission check dilewati.', [
            'url' => $request->fullUrl(),
            'user_id' => $request->user()?->id,
            'required' => $args,
        ]);

        return $next($request);
    }
}
