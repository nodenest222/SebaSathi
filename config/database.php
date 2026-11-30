<?php
declare(strict_types=1);

// XAMPP local development defaults only. Use private environment settings for deployment.
define('DB_HOST', getenv('SEBASATHI_DB_HOST') ?: (getenv('SENTRIX_DB_HOST') ?: '127.0.0.1'));
// Keep the existing local schema name as the default so saved XAMPP data is preserved.
define('DB_NAME', getenv('SEBASATHI_DB_NAME') ?: (getenv('SENTRIX_DB_NAME') ?: 'sentrix_db'));
define('DB_USER', getenv('SEBASATHI_DB_USER') ?: (getenv('SENTRIX_DB_USER') ?: 'root'));
define('DB_PASS', getenv('SEBASATHI_DB_PASS') ?: (getenv('SENTRIX_DB_PASS') ?: ''));
