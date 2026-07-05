<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    // Paths to skip tracking
    protected array $except = [
        'admin*', 'login', 'register', 'logout',
        '*.css', '*.js', '*.ico', '*.png', '*.jpg',
        'sitemap.xml', 'robots.txt', 'feed',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track GET requests with 2xx responses for public pages
        if ($request->isMethod('GET') && $response->getStatusCode() < 300 && !$this->shouldExclude($request)) {
            try {
                $userAgent = $request->userAgent() ?? '';
                PageView::create([
                    'url'        => $request->fullUrl(),
                    'path'       => $request->path(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $userAgent,
                    'referer'    => $request->headers->get('referer'),
                    'device'     => PageView::detectDevice($userAgent),
                    'browser'    => PageView::detectBrowser($userAgent),
                ]);
            } catch (\Throwable $e) {
                // Silent fail — never break the site for tracking
            }
        }

        return $response;
    }

    protected function shouldExclude(Request $request): bool
    {
        $path = $request->path();
        foreach ($this->except as $pattern) {
            if ($path === $pattern || str_ends_with($pattern, '*') && str_starts_with($path, rtrim($pattern, '*'))) {
                return true;
            }
        }
        return false;
    }
}
