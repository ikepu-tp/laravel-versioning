<?php

namespace ikepu_tp\LaravelVersioning\app\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds `Cache-Control` and `ETag` to successful API responses
 * and answers `304 Not Modified` to a matching `If-None-Match`.
 */
class VersioningApiCacheMiddleware
{
    public function handle(Request $request, Closure $next, string $configKey = "api_cache_max_age"): Response
    {
        $response = $next($request);
        if (!$request->isMethodCacheable() || $response->getStatusCode() !== 200) return $response;

        $maxAge = config("versioning.{$configKey}", 60);
        if ($maxAge === null) return $response;

        $response->setEtag(md5((string) $response->getContent()));
        $response->headers->set("Cache-Control", "public, max-age=" . (int) $maxAge);
        $response->isNotModified($request);

        return $response;
    }
}
