<?php

namespace App\Http\Middleware;

use App\Models\SecurityLog;
use Closure;
use Illuminate\Http\Request;

/**
 * Defense-in-depth HTTP security headers and active XSS / SQLi / traversal guard.
 */
class SecurityHeadersAndFirewall
{
    private const BLOCKED_PATTERNS = [
        '/<script\b[^>]*>/i',
        '/javascript\s*:/i',
        '/\bunion\s+(all\s+)?select\b/i',
        '/\binformation_schema\b/i',
        '/\b(sleep|benchmark)\s*\(\s*\d+/i',
        '/\.\.[\/\\\\]\.\.[\/\\\\]/',
    ];

    public function handle(Request $request, Closure $next)
    {
        if ($this->hasMaliciousPayload($request)) {
            try {
                SecurityLog::create([
                    'user_id' => $request->user()?->id,
                    'event_type' => 'firewall_blocked',
                    'severity' => 'danger',
                    'description' => 'Blocked suspicious payload on /' . ltrim($request->path(), '/'),
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_strimwidth((string) $request->userAgent(), 0, 250, '…'),
                ]);
            } catch (\Throwable) {
            }

            abort(403, 'Request blocked by ERP Security Firewall.');
        }

        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=()');
        $response->headers->remove('X-Powered-By');

        return $response;
    }

    private function hasMaliciousPayload(Request $request): bool
    {
        $inputs = array_merge($request->query(), $request->except(['_token', '_method', 'password', 'password_confirmation']));

        return $this->scanArray($inputs);
    }

    private function scanArray(array $data): bool
    {
        foreach ($data as $value) {
            if (is_array($value)) {
                if ($this->scanArray($value)) {
                    return true;
                }
                continue;
            }
            if (! is_string($value) || $value === '') {
                continue;
            }
            foreach (self::BLOCKED_PATTERNS as $pattern) {
                if (preg_match($pattern, $value)) {
                    return true;
                }
            }
        }

        return false;
    }
}
