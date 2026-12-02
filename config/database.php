<?php
declare(strict_types=1);

// Local XAMPP defaults; production credentials come from runtime environment settings.
$databaseUrl = getenv('DATABASE_URL');
$databaseUrlParts = [];
if (is_string($databaseUrl) && $databaseUrl !== '') {
    $parsedUrl = parse_url($databaseUrl);
    if (is_array($parsedUrl) && in_array(strtolower((string)($parsedUrl['scheme'] ?? '')), ['mysql', 'mariadb'], true)) {
        $databaseUrlParts = $parsedUrl;
    }
}

$envValue = static function (string $name): string {
    $value = getenv($name);
    return $value === false ? '' : $value;
};

$dbHost = $envValue('SEBASATHI_DB_HOST') ?: $envValue('SENTRIX_DB_HOST');
$dbName = $envValue('SEBASATHI_DB_NAME') ?: $envValue('SENTRIX_DB_NAME');
$dbUser = $envValue('SEBASATHI_DB_USER') ?: $envValue('SENTRIX_DB_USER');
$dbPort = $envValue('SEBASATHI_DB_PORT') ?: $envValue('SENTRIX_DB_PORT');

define('DB_HOST', $dbHost !== '' ? $dbHost : (string)($databaseUrlParts['host'] ?? '127.0.0.1'));
define('DB_NAME', $dbName !== '' ? $dbName : rawurldecode(ltrim((string)($databaseUrlParts['path'] ?? 'sentrix_db'), '/')));
define('DB_USER', $dbUser !== '' ? $dbUser : rawurldecode((string)($databaseUrlParts['user'] ?? 'root')));

$dbPass = getenv('SEBASATHI_DB_PASS');
if ($dbPass === false) $dbPass = getenv('SENTRIX_DB_PASS');
if ($dbPass === false && isset($databaseUrlParts['pass'])) $dbPass = rawurldecode((string)$databaseUrlParts['pass']);
define('DB_PASS', $dbPass === false ? '' : $dbPass);

define('DB_PORT', $dbPort !== '' ? (int)$dbPort : (int)($databaseUrlParts['port'] ?? 3306));
