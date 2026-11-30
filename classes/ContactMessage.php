<?php
declare(strict_types=1);

final class ContactMessage
{
    public static function create(?int $userId, string $name, string $email, string $departmentKey, string $subject, string $body): int
    {
        $stmt = Database::getInstance()->connection()->prepare('INSERT INTO contact_messages (user_id,sender_name,sender_email,department_key,subject,message_body) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$userId, SecurityUtils::cleanText($name,120), mb_strtolower(trim($email),'UTF-8'), $departmentKey, SecurityUtils::cleanText($subject,160), trim($body)]);
        return (int)Database::getInstance()->connection()->lastInsertId();
    }
}
