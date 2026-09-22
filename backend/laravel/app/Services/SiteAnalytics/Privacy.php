<?php

namespace App\Services\SiteAnalytics;

class Privacy
{
    public static function text(?string $value, int $max = 80): ?string
    {
        if (! $value) return null;
        $value = trim(preg_replace('/\s+/u', ' ', strip_tags(rawurldecode($value))));
        // Conservative rejection: email, long digit sequences, credentials and opaque tokens.
        if (preg_match('/@|\d[\d\s.()\/-]{6,}\d|(?:token|password|senha|cpf|cnpj|secret|authorization|bearer|session|email|document|code)\s*[:=]|[a-z0-9_\-]{32,}/iu', $value)) return null;
        return mb_substr($value, 0, $max);
    }
    public static function path(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);
        // Only institutional paths: arbitrary URL segments can themselves contain personal data.
        if (! in_array($path, config('site_analytics.paths'), true)) return '/other';
        return in_array($path, ['/index.php', '/index.html'], true) ? '/' : $path;
    }
    public static function source(?string $referrer): string
    {
        if (! $referrer) return 'direct';
        $host = strtolower(parse_url($referrer, PHP_URL_HOST) ?: '');
        foreach (['google.com' => 'Google', 'google.com.br' => 'Google', 'bing.com' => 'Bing', 'instagram.com' => 'Instagram', 'facebook.com' => 'Facebook', 'linkedin.com' => 'LinkedIn'] as $domain => $label) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) return $label;
        }
        // Do not retain arbitrary subdomains, paths or queries.
        return $host ? 'referral' : 'unknown';
    }
}
