<?php
declare(strict_types=1);

final class SecurityUtils
{
    public const APP_LABEL = 'SEBASATHI';
    private static int $validationCount = 0;

    public static function cleanText(string $value, int $maxLength = 500): string
    {
        self::$validationCount++;
        $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');
        return mb_substr($value, 0, $maxLength, 'UTF-8');
    }

    public static function escape(string|int|null $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        return is_string($token) && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function validationCount(): int
    {
        return self::$validationCount;
    }
}
