<?php
declare(strict_types=1);

final class Report
{
    public static function create(int $userId, string $type, string $title, string $summary): int
    {
        $stmt = Database::getInstance()->connection()->prepare('INSERT INTO reports (user_id,title,report_type,summary) VALUES (?,?,?,?)');
        $stmt->execute([$userId, SecurityUtils::cleanText($title,160), $type, $summary]);
        return (int)Database::getInstance()->connection()->lastInsertId();
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::getInstance()->connection()->prepare('SELECT * FROM reports WHERE user_id=? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
