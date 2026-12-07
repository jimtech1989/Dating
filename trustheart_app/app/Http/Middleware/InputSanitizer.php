<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Recursive input sanitiser (XSS defence-in-depth): strips script vectors
 * from all request input before validation. Blade still escapes output; this
 * blocks payloads stored raw by accident (e.g. JSON columns).
 */
class InputSanitizer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        $request->merge($this->scrub($request->except(['_token', '_method'])));

        return $next($request);
    }

    /** @param  array<string, mixed>  $input */
    protected function scrub(array $input): array
    {
        foreach ($input as $key => $value) {
            if (is_array($value)) {
                $input[$key] = $this->scrub($value);
            } elseif (is_string($value)) {
                $input[$key] = $this->scrubString($value);
            }
        }

        return $input;
    }

    protected function scrubString(string $value): string
    {
        // Strip <script>/<iframe>/<object> blocks and on* handlers, javascript: URIs.
        $value = preg_replace('#<\s*(script|iframe|object|embed|form|meta|link)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $value) ?? $value;
        $value = preg_replace('#<\s*(script|iframe|object|embed|meta|link)[^>]*/?>#is', '', $value) ?? $value;
        $value = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $value) ?? $value;
        $value = preg_replace('/javascript\s*:/i', '', $value) ?? $value;
        $value = preg_replace('/vbscript\s*:/i', '', $value) ?? $value;
        $value = preg_replace('/data\s*:\s*text\/html/i', '', $value) ?? $value;

        return $value;
    }
}
