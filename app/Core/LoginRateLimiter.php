<?php

declare(strict_types=1);

final class LoginRateLimiter
{
    private const LIMIT = 5;
    private const WINDOW = 900;

    // Uses the direct peer address, not user-supplied proxy headers.
    public static function consume(string $scope, string $address): int
    {
        if (!in_array($scope, ['admin', 'member'], true)) throw new RuntimeException('Invalid limiter scope.');
        if (!filter_var($address, FILTER_VALIDATE_IP)) $address = 'unknown';
        $dir = PROJECT_ROOT . '/storage/rate-limits';
        if ((!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) || !is_writable($dir)) throw new RuntimeException('Rate limit storage unavailable.');
        $file = $dir . '/' . hash('sha256', $scope . "\0" . $address) . '.json';
        $handle = @fopen($file, 'c+');
        if (!$handle) throw new RuntimeException('Rate limit storage unavailable.');
        @chmod($file, 0600);
        try {
            if (!flock($handle, LOCK_EX)) throw new RuntimeException('Rate limit lock unavailable.');
            $content = stream_get_contents($handle, 8193);
            if ($content === false || strlen($content) > 8192) throw new RuntimeException('Invalid rate limit data.');
            $timestamps = $content === '' ? [] : json_decode($content, true, 16, JSON_THROW_ON_ERROR);
            if (!is_array($timestamps)) throw new RuntimeException('Invalid rate limit data.');
            $now = time();
            $recent = [];
            foreach ($timestamps as $timestamp) {
                if (!is_int($timestamp)) throw new RuntimeException('Invalid rate limit data.');
                if ($timestamp > $now - self::WINDOW) $recent[] = $timestamp;
            }
            if (count($recent) >= self::LIMIT) return max(1, min(self::WINDOW, $recent[0] + self::WINDOW - $now));
            $recent[] = $now;
            $encoded = json_encode($recent, JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $encoded) !== strlen($encoded) || !fflush($handle)) throw new RuntimeException('Rate limit write failed.');
            return 0;
        } finally { flock($handle, LOCK_UN); fclose($handle); }
    }
}
