<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockBadBots
{
    private const BLOCKED_PATTERNS = [
        'sqlmap',
        'nikto',
        'nmap',
        'masscan',
        'acunetix',
        'nessus',
        'zgrab',
        'gobuster',
        'dirbuster',
        'wpscan',
        'nuclei',
        'havij',
        'python-requests/',
        'scrapy',
        'libwww-perl',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = strtolower(trim((string) $request->userAgent()));

        foreach (self::BLOCKED_PATTERNS as $pattern) {
            if ($userAgent !== '' && str_contains($userAgent, $pattern)) {
                abort(403, 'Access denied.');
            }
        }

        return $next($request);
    }
}
