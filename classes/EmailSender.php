<?php
declare(strict_types=1);

final class EmailSender
{
    public static function isConfigured(): bool
    {
        $enabled = strtolower(trim((string)(getenv('SEBASATHI_MAIL_ENABLED') ?: 'false')));
        $sender = getenv('SEBASATHI_RESET_FROM') ?: '';
        $apiKey = trim((string)(getenv('SEBASATHI_RESEND_API_KEY') ?: ''));

        return $enabled === 'true'
            && filter_var($sender, FILTER_VALIDATE_EMAIL) !== false
            && $apiKey !== '';
    }

    public static function sendText(string $recipient, string $subject, string $body): bool
    {
        if (strtolower(trim((string)(getenv('SEBASATHI_MAIL_ENABLED') ?: 'false'))) !== 'true') {
            error_log('সেবাসাথী email delivery is disabled.');
            return false;
        }

        $sender = getenv('SEBASATHI_RESET_FROM') ?: '';
        if (!filter_var($sender, FILTER_VALIDATE_EMAIL)) {
            error_log('সেবাসাথী email delivery is not configured with a valid SEBASATHI_RESET_FROM address.');
            return false;
        }

        $apiKey = trim((string)(getenv('SEBASATHI_RESEND_API_KEY') ?: ''));
        if ($apiKey === '') {
            error_log('সেবাসাথী email delivery is enabled but SEBASATHI_RESEND_API_KEY is missing.');
            return false;
        }

        return self::sendWithResend($apiKey, $sender, $recipient, $subject, $body);
    }

    private static function sendWithResend(string $apiKey, string $sender, string $recipient, string $subject, string $body): bool
    {
        $payload = json_encode([
            'from' => 'SebaSathi Support <'.$sender.'>',
            'to' => [$recipient],
            'subject' => $subject,
            'text' => $body,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if (!is_string($payload)) {
            error_log('সেবাসাথী password reset email request could not be encoded.');
            return false;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Authorization: Bearer {$apiKey}\r\nContent-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $payload,
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ]);

        $response = @file_get_contents('https://api.resend.com/emails', false, $context);
        $statusLine = $http_response_header[0] ?? '';
        if (preg_match('/\s2\d\d\s/', $statusLine) === 1 && is_string($response)) {
            return true;
        }

        $status = preg_match('/\s(\d{3})\s/', $statusLine, $matches) === 1 ? $matches[1] : 'unavailable';
        error_log('সেবাসাথী password reset email provider request failed with HTTP status '.$status.'.');
        return false;
    }
}
