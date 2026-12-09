<?php
final class Env
{
    private static array $v = [];

    public static function load(string $file): void
    {
        if (!is_file($file)) return;
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
            [$k, $val] = explode('=', $line, 2);
            self::$v[trim($k)] = trim(trim($val), "\"'");
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        $os = getenv($key);
        if ($os !== false && $os !== '') return $os;
        return (self::$v[$key] ?? '') !== '' ? self::$v[$key] : $default;
    }
}
