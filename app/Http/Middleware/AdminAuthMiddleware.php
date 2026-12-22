<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

/**
 * Demo-mode middleware for the admin panel.
 *
 * When the demo-admin account (identified by DEMO_ADMIN_EMAIL in .env) is
 * logged in, this middleware:
 *   - Blocks all write operations (POST, PUT, PATCH, DELETE) with a clear message.
 *   - Masks sensitive values (emails, phone numbers, system-flag secrets) in every
 *     outgoing HTML page and JSON response so the demo viewer never sees real data.
 *
 * Set DEMO_ADMIN_EMAIL=demoadmin@yourdomain.com in .env to enable.
 * Any other admin who logs in retains full unrestricted access.
 * The website and mobile app are completely unaffected.
 */
class AdminAuthMiddleware
{
    /** System-flag values loaded once per request (used for masking). */
    protected array $systemFlags = [];

    public function handle(Request $request, Closure $next)
    {
        $demoEmail = env('DEMO_ADMIN_EMAIL');

        // No demo email configured → every admin gets full access.
        if (empty($demoEmail)) {
            return $next($request);
        }

        $user = Auth::guard('web')->user();

        // Not the demo admin → full access.
        if (!$user || strtolower((string) $user->email) !== strtolower((string) $demoEmail)) {
            return $next($request);
        }

        // ── Demo admin is logged in ─────────────────────────────────────────

        // Block all write operations immediately.
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success'    => false,
                    'error'      => true,
                    'message'    => 'Demo admin has read-only access. You cannot modify data.',
                    'demo_mode'  => true,
                ], 403);
            }
            return back()->with('demo_mode_error', 'Demo admin has read-only access. You cannot modify data.');
        }

        // For read requests: load system-flag values, then mask sensitive data
        // in the outgoing response.
        $this->loadSystemFlags();

        $response = $next($request);

        $ct = $response->headers->get('Content-Type') ?? '';

        // Never touch binary image responses.
        if (str_starts_with($ct, 'image/')) {
            return $response;
        }

        // JSON response: mask sensitive fields.
        if ($this->isJsonResponse($response)) {
            $content = $this->getResponseContent($response);
            if ($content !== null && $content !== '') {
                $data = json_decode($content, true);
                if (is_array($data)) {
                    $masked = $this->maskJsonSafely($data);
                    return $this->setJsonResponseContent($response, $masked);
                }
            }
            return $response;
        }

        // HTML / plain-text response: freeze URLs first so they are never
        // mangled, then mask text, then restore URLs exactly.
        if ($this->isHtmlResponse($response)) {
            $content = $this->getResponseContent($response);
            if (!empty($content)) {
                [$frozenHtml, $tokenMap] = $this->freezeAllUrls($content);
                $masked                  = $this->maskInText($frozenHtml);
                $restored                = $this->restoreFrozenUrls($masked, $tokenMap);
                $response->setContent($restored);
            }
        }

        return $response;
    }

    // ──────────────────────────────────────────────────────────────────────────
    // System-flag loader
    // ──────────────────────────────────────────────────────────────────────────

    private function loadSystemFlags(): void
    {
        try {
            $this->systemFlags = DB::table('systemflag')
                ->pluck('value')
                ->filter(function ($v) {
                    // Only treat values as secrets if they are long enough to be
                    // API keys / tokens / certificates, and not just short config
                    // values like "1", "INR", "₹", "true" that would destroy HTML.
                    return is_string($v) && strlen($v) >= 20;
                })
                ->unique()
                ->values()
                ->all();
        } catch (\Throwable $e) {
            $this->systemFlags = [];
        }
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Response type helpers
    // ──────────────────────────────────────────────────────────────────────────

    private function isJsonResponse($response): bool
    {
        if ($response instanceof JsonResponse) {
            return true;
        }
        return str_contains($response->headers->get('Content-Type') ?? '', 'application/json');
    }

    private function isHtmlResponse($response): bool
    {
        $ct = $response->headers->get('Content-Type') ?? '';
        return str_contains($ct, 'text/html') || str_contains($ct, 'text/plain');
    }

    private function getResponseContent($response): ?string
    {
        try {
            return $response->getContent();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function setJsonResponseContent($response, array $data)
    {
        if ($response instanceof JsonResponse) {
            $response->setData($data);
            return $response;
        }

        $response->headers->set('Content-Type', 'application/json; charset=utf-8');
        $response->setContent(json_encode($data, JSON_UNESCAPED_UNICODE));
        return $response;
    }

    // ──────────────────────────────────────────────────────────────────────────
    // URL freezing / restoring (keeps asset/image URLs intact during masking)
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Replace every URL-bearing attribute with a placeholder token.
     * Returns [$htmlWithTokens, $tokenMap].
     */
    private function freezeAllUrls(string $html): array
    {
        $tokenMap = [];
        $counter  = 0;

        $save = function (string $url) use (&$tokenMap, &$counter): string {
            $token          = '__URL_TOKEN_' . ($counter++) . '__';
            $tokenMap[$token] = $url;
            return $token;
        };

        // <img src="…">, data-src, data-original
        $html = preg_replace_callback(
            '/(<img[^>]*?\s)(src|data-src|data-original)\s*=\s*([\'"])(.*?)\3/iu',
            static function ($m) use ($save) {
                return $m[1] . $m[2] . '=' . $m[3] . $save($m[4]) . $m[3];
            },
            $html
        );

        // srcset on <img> and <source>
        $html = preg_replace_callback(
            '/(<(?:img|source)[^>]*?\s)srcset\s*=\s*([\'"])(.*?)\2/iu',
            static function ($m) use ($save) {
                return $m[1] . 'srcset=' . $m[2] . $save($m[3]) . $m[2];
            },
            $html
        );

        // Inline CSS url(…)
        $html = preg_replace_callback(
            '/url\(\s*(?:([\'"])(.*?)\1|(.*?) )\s*\)/iu',
            static function ($m) use ($save) {
                $raw = isset($m[2]) && $m[2] !== '' ? $m[2] : trim((string) ($m[3] ?? ''));
                if ($raw === '') {
                    return $m[0];
                }
                return 'url(' . $save($raw) . ')';
            },
            $html
        );

        // Raw absolute / root-relative URLs
        $html = preg_replace_callback(
            '~(?<![A-Za-z0-9_])((?:https?://|/)[^\s\'"<>]+)~iu',
            static function ($m) use ($save) {
                return $save($m[1]);
            },
            $html
        );

        return [$html, $tokenMap];
    }

    private function restoreFrozenUrls(string $html, array $tokenMap): string
    {
        return empty($tokenMap) ? $html : strtr($html, $tokenMap);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // JSON masking
    // ──────────────────────────────────────────────────────────────────────────

    private function maskJsonSafely(array $data): array
    {
        // Keys whose values look like file paths / URLs — never mask these.
        $urlishKeys = [
            'image', 'image_url', 'avatar', 'logo', 'photo', 'thumbnail',
            'thumb', 'path', 'src', 'href', 'url', 'link', 'file',
            'filename', 'icon', 'banner', 'picture',
        ];

        $walker = function (&$node) use (&$walker, $urlishKeys): void {
            if (!is_array($node)) {
                return;
            }
            $isAssoc = $this->isAssoc($node);
            foreach ($node as $k => &$v) {
                if (is_array($v)) {
                    $walker($v);
                    continue;
                }
                if (!$isAssoc) {
                    $v = $this->maskSystemFlagValues((string) $v);
                    continue;
                }
                $lk = strtolower((string) $k);
                if (in_array($lk, $urlishKeys, true)) {
                    continue; // leave URLs untouched
                }
                if ($lk === 'email') {
                    $v = $this->maskEmail((string) $v);
                } elseif (in_array($lk, ['contactno', 'contact', 'mobile'], true)) {
                    $v = $this->maskPhone((string) $v);
                } else {
                    $v = $this->maskSystemFlagValues((string) $v);
                }
            }
        };

        $walker($data);
        return $data;
    }

    private function isAssoc(array $arr): bool
    {
        if ($arr === []) {
            return false;
        }
        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // HTML / plain-text masking
    // ──────────────────────────────────────────────────────────────────────────

    private function maskInText(string $text): string
    {
        // Mask system-flag secret values
        $text = $this->maskSystemFlagValues($text);

        // Mask email addresses
        $text = preg_replace_callback(
            '/[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}/',
            fn ($m) => $this->maskEmail($m[0]),
            $text
        );

        // Mask phone-like sequences (skip date/time strings)
        $text = preg_replace_callback(
            '/(\+?\d[\d\-\s]{7,}\d)/',
            function ($m) {
                $match = trim($m[0]);
                return $this->isDateTimeString($match) ? $match : $this->maskPhone($match);
            },
            $text
        );

        return $text;
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Masking helpers
    // ──────────────────────────────────────────────────────────────────────────

    private function maskEmail(string $email): string
    {
        if (empty($email) || !str_contains($email, '@')) {
            return $email;
        }

        [$local, $domain] = explode('@', $email, 2);
        $len = mb_strlen($local);

        $maskedLocal = $len <= 2
            ? str_repeat('X', $len)
            : str_repeat('X', max(0, $len - 2)) . mb_substr($local, -2);

        return $maskedLocal . '@' . $domain;
    }

    private function maskPhone(string $raw): string
    {
        if ($this->isDateTimeString($raw)) {
            return $raw;
        }

        $digits = preg_replace('/\D+/', '', $raw);
        if (strlen($digits) < 8) {
            return $raw;
        }

        $prefix  = preg_match('/^\+91/', $raw) ? '+91 ' : '';
        $last2   = substr($digits, -2);
        $masked  = str_repeat('X', max(8, strlen($digits) - 2)) . $last2;

        return trim($prefix . $masked);
    }

    private function maskSystemFlagValues(string $text): string
    {
        if (empty($this->systemFlags)) {
            return $text;
        }

        foreach ($this->systemFlags as $flag) {
            if ($flag === '' || $flag === null) {
                continue;
            }
            // Extra guard: skip anything under 20 chars in case it slipped through.
            if (strlen((string) $flag) < 20) {
                continue;
            }
            $escaped = preg_quote((string) $flag, '/');
            $text    = preg_replace("/$escaped/", '******', $text);
        }

        return $text;
    }

    private function isDateTimeString(string $value): bool
    {
        $datePatterns = [
            '/\b\d{1,2}[-\/]\d{1,2}[-\/]\d{2,4}\b/i',  // 24-09-2025 or 24/09/2025
            '/\b\d{4}[-\/]\d{1,2}[-\/]\d{1,2}\b/i',    // 2025-09-24
        ];

        foreach ($datePatterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }

        return (bool) preg_match('/\b(0?[1-9]|1[0-2]):[0-5][0-9]\s?(am|pm)\b/i', $value);
    }
}
