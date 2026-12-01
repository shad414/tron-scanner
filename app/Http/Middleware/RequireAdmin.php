<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * History and Telegram watches show other visitors' scans and chat IDs, so on a public site
 * they sit behind ADMIN_PASSWORD and/or ADMIN_IPS (e.g. the office). With neither set (local use) they stay open.
 */
class RequireAdmin
{
    public static function isAdmin(Request $request): bool
    {
        $ips = config('services.tron.admin_ips') ?: [];
        if ($ips && in_array($request->ip(), $ips, true)) {
            return true;
        }
        if ($request->hasSession() && $request->session()->get('admin_ok')) {
            return true;
        }

        return ! $ips && ! config('services.tron.admin_password');
    }

    public function handle(Request $request, Closure $next)
    {
        if (! self::isAdmin($request)) {
            if (! config('services.tron.admin_password')) {
                abort(403, 'ئەم بەشە تەنها لە ئۆفیسەوە دەکرێتەوە.');
            }

            return redirect()->guest(route('login', ['admin' => 1]));
        }

        return $next($request);
    }
}
