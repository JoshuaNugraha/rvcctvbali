<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class RedirectToCanonicalUrl
{
    /**
     * Redirect www, insecure HTTP, and /index.php requests to the canonical non-www HTTPS URL.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->isCanonicalEnforcementEnabled()) {
            return $next($request);
        }

        if ($request->is('.well-known/*')) {
            return $next($request);
        }

        $host = strtolower($request->getHost());
        if ($this->isLocalOrIpHost($host)) {
            return $next($request);
        }

        $canonicalHost = preg_replace('/^www\./', '', $host) ?? $host;
        $isHttps = $this->isSecureRequest($request);
        $requestUri = $request->getRequestUri();
        $canonicalUri = $this->stripIndexPhpFromUri($requestUri);
        $isReadMethod = in_array($request->method(), ['GET', 'HEAD'], true);
        $hasIndexPhp = $isReadMethod && $canonicalUri !== $requestUri;

        if ($canonicalHost !== $host || ! $isHttps || $hasIndexPhp) {
            $statusCode = $isReadMethod ? 301 : 308;
            $targetUri = $hasIndexPhp ? $canonicalUri : $requestUri;

            return redirect()->away("https://{$canonicalHost}{$targetUri}", $statusCode);
        }

        URL::forceScheme('https');

        return $next($request);
    }

    /**
     * Determine whether canonical URL redirection is enabled for the active environment.
     */
    private function isCanonicalEnforcementEnabled(): bool
    {
        $configured = config('app.force_canonical_url');

        if ($configured === null || $configured === '') {
            return app()->isProduction();
        }

        return filter_var($configured, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Determine whether the incoming request arrived over HTTPS directly or via a reverse proxy.
     */
    private function isSecureRequest(Request $request): bool
    {
        if ($request->isSecure()) {
            return true;
        }

        $forwardedProto = (string) $request->header('X-Forwarded-Proto', '');
        $firstProto = strtolower(trim(explode(',', $forwardedProto)[0]));

        return $firstProto === 'https';
    }

    /**
     * Skip canonical redirects on localhost, IP addresses, and local development domains.
     */
    private function isLocalOrIpHost(string $host): bool
    {
        if ($host === '' || $host === 'localhost') {
            return true;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return true;
        }

        foreach (['.test', '.local', '.localhost'] as $localSuffix) {
            if (str_ends_with($host, $localSuffix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Remove a redundant leading /index.php segment while preserving path and query parameters.
     */
    private function stripIndexPhpFromUri(string $requestUri): string
    {
        $cleanedUri = preg_replace('#^/index\.php(?=/|\?|$)#i', '', $requestUri) ?? $requestUri;

        if ($cleanedUri === '' || str_starts_with($cleanedUri, '?')) {
            return '/'.$cleanedUri;
        }

        return $cleanedUri;
    }
}
