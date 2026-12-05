<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWwwAndHttp
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isLocal = app()->environment('local')
            || str_contains($request->getHost(), 'localhost')
            || str_contains($request->getHost(), '127.0.0.1');

        // Don't force HTTPS/www redirects on local
        if (!$isLocal) {
            $host = $request->getHost();
            $isWww = str_starts_with($host, 'www.');
            $isHttp = !$request->secure();

            if ($isWww || $isHttp) {
                $newHost = $isWww ? substr($host, 4) : $host;
                $newUrl = 'https://' . $newHost . $request->getRequestUri();
                return $this->withSecurityHeaders(redirect()->to($newUrl, 301), false);
            }
        }

        // ?page=1 is the same document as the clean URL. Redirect so it is not a second canonical.
        if ((string) $request->query('page') === '1') {
            $query = $request->query();
            unset($query['page']);
            $target = $request->url();
            if ($query !== []) {
                $target .= '?' . http_build_query($query);
            }
            return $this->withSecurityHeaders(redirect()->to($target, 301), !$isLocal && $request->secure());
        }

        $response = $next($request);

        return $this->withSecurityHeaders($response, !$isLocal && $request->secure());
    }

    /**
     * Apply security response headers used by SEO/security audits.
     */
    private function withSecurityHeaders(Response $response, bool $withHsts): Response
    {
        // Block MIME sniffing — browser must trust Content-Type only
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Limit what URL is sent as Referer (esp. HTTPS → HTTP / cross-origin)
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Prevent clickjacking — only this site may embed pages in iframes
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // HSTS only on live HTTPS (never localhost)
        if ($withHsts) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
