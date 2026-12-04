<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/SecurityUtils.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/ThreatRecord.php';
require_once __DIR__ . '/../classes/FirewallRule.php';
require_once __DIR__ . '/../classes/ActivityLog.php';
require_once __DIR__ . '/../classes/SecurityAlert.php';
require_once __DIR__ . '/../classes/Report.php';
require_once __DIR__ . '/../classes/ContactMessage.php';
require_once __DIR__ . '/../classes/EmailSender.php';

date_default_timezone_set('Asia/Dhaka');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store');
ini_set('session.use_strict_mode', '1');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https',
        'samesite' => 'Lax',
        'path' => '/',
        'domain' => '',
    ]);
    session_start();
}

function app_base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (preg_match('#/(public|auth|dashboard|admin|learning-lab|security-lab|api)$#', $dir, $match, PREG_OFFSET_CAPTURE)) {
        return rtrim(substr($dir, 0, $match[0][1]), '/');
    }
    return rtrim($dir, '/');
}

function app_url(string $path = ''): string
{
    $base = app_base_path();
    $path = ltrim($path, '/');
    // EthioDeploy serves this project from public/. Strip the repository's
    // public/ prefix only at the hosted root; keep it for XAMPP subfolder URLs.
    if ($base === '' && str_starts_with($path, 'public/')) {
        $path = substr($path, strlen('public/'));
    }
    return $base . ($path === '' ? '' : '/' . $path);
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function require_login(): void
{
    if (current_user() === null) {
        if (str_ends_with((string)($_SERVER['SCRIPT_NAME'] ?? ''), '/dashboard/service-request.php')) {
            $department = $_GET['department'] ?? 'account_login';
            if (is_string($department) && in_array($department, ['account_login', 'learning_progress', 'website_technical'], true)) {
                $_SESSION['return_after_login'] = app_url('dashboard/service-request.php?department=' . rawurlencode($department));
            }
        }
        set_flash('info', 'Please log in to open the dashboard.');
        header('Location: ' . app_url('auth/login.php'));
        exit;
    }
    $now = time();
    if (isset($_SESSION['last_activity']) && $now - (int)$_SESSION['last_activity'] > 1800) {
        unset($_SESSION['user'], $_SESSION['last_activity']);
        session_regenerate_id(true);
        set_flash('info', 'Your session expired. Please log in again.');
        header('Location: ' . app_url('auth/login.php'));
        exit;
    }
    $stmt = Database::getInstance()->connection()->prepare('SELECT full_name,email,role,account_status FROM users WHERE user_id=?');
    $stmt->execute([(int)current_user()['user_id']]);
    $account = $stmt->fetch();
    if (!$account || $account['account_status'] !== 'active') {
        unset($_SESSION['user'], $_SESSION['last_activity']);
        session_regenerate_id(true);
        set_flash('error', 'This account is not active. Please contact the project administrator.');
        header('Location: ' . app_url('auth/login.php'));
        exit;
    }
    $_SESSION['user']['full_name'] = $account['full_name'];
    $_SESSION['user']['email'] = $account['email'];
    $_SESSION['user']['role'] = $account['role'];
    $_SESSION['last_activity'] = $now;
}

function require_admin(): void
{
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        $pageTitle = 'Access denied';
        require __DIR__ . '/header.php';
        echo '<section class="panel"><h1>Admin access required</h1><p>Your account does not have the admin role.</p><a class="button" href="' . SecurityUtils::escape(app_url('dashboard/index.php')) . '">Return to dashboard</a></section>';
        require __DIR__ . '/footer.php';
        exit;
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' . SecurityUtils::escape(SecurityUtils::csrfToken()) . '">';
}

function verify_csrf_request(): bool
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    return SecurityUtils::verifyCsrf(is_string($token) ? $token : null);
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function record_submission(int $userId, string $module, string $input, string $result, string $issueLocation = ''): void
{
    $stmt = Database::getInstance()->connection()->prepare(
        'INSERT INTO demo_submissions (user_id,module_key,input_summary,issue_location,result_summary) VALUES (?,?,?,?,?)'
    );
    $stmt->execute([$userId, $module, SecurityUtils::cleanText($input, 500), SecurityUtils::cleanText($issueLocation, 160), SecurityUtils::cleanText($result, 700)]);
}

function support_department_label(array $submission): string
{
    $summary = (string)($submission['input_summary'] ?? '');
    if (preg_match('/^Department: ([^;]+); Support area: ([^;]+)/u', $summary, $matches)) {
        return trim($matches[1]).' — '.trim($matches[2]);
    }
    return ucwords(str_replace('_', ' ', (string)($submission['module_key'] ?? 'support request')));
}

function support_ticket_details(array $submission): string
{
    $summary = (string)($submission['input_summary'] ?? '');
    if (preg_match('/(?:^|; )Details: (.*)$/u', $summary, $matches)) {
        return trim($matches[1]);
    }
    return $summary;
}

function support_ticket_priority(array $submission): string
{
    if (preg_match('/(?:^|; )Priority: (low|normal|urgent)(?:;|$)/i', (string)($submission['input_summary'] ?? ''), $matches)) {
        return ucfirst(strtolower($matches[1]));
    }
    return 'Normal';
}

function support_department_name(array $departments, string $key): string
{
    if (isset($departments[$key]['name'])) {
        return (string)$departments[$key]['name'];
    }
    return match ($key) {
        'cybersecurity' => 'Account & Login Support',
        'domain_network' => 'Website & Technical Support',
        'firewall_web' => 'Website & Technical Support',
        default => 'General support',
    };
}

function support_ticket_progress(string $status): array
{
    return match ($status) {
        'reviewed' => ['stage' => 2, 'label' => 'Under review'],
        'closed' => ['stage' => 3, 'label' => 'Resolved'],
        default => ['stage' => 1, 'label' => 'Received'],
    };
}

function app_setting(string $key, string $fallback = ''): string
{
    try {
        $stmt = Database::getInstance()->connection()->prepare('SELECT setting_value FROM app_settings WHERE setting_key=?');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        return $value === false ? $fallback : (string)$value;
    } catch (Throwable) {
        return $fallback;
    }
}
