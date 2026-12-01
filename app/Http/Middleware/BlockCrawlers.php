<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Every address link is a live scan, so a crawler following them never stops: GPTBot alone ran ~8k scans
 * a day and grew the database to 8.7 GB. Runs before the session starts, so bots don't add session rows either.
 */
class BlockCrawlers
{
    public function handle(Request $request, Closure $next)
    {
        if (preg_match('/bot|crawl|spider|slurp|facebookexternalhit|bingpreview/i', (string) $request->userAgent())) {
            abort(403);
        }

        return $next($request);
    }
}
