<?php
declare(strict_types=1);

final class SecurityAlert
{
    public static function create(int $userId, string $title, string $message, string $severity = 'info', ?int $activityId = null): int
    {
        $stmt = Database::getInstance()->connection()->prepare('INSERT INTO security_alerts (user_id,source_activity_id,title,message,severity) VALUES (?,?,?,?,?)');
        $stmt->execute([$userId, $activityId, SecurityUtils::cleanText($title,150), SecurityUtils::cleanText($message,500), $severity]);
        return (int)Database::getInstance()->connection()->lastInsertId();
    }

    public static function unreadCount(int $userId): int
    {
        $stmt = Database::getInstance()->connection()->prepare('SELECT COUNT(*) FROM security_alerts WHERE user_id=? AND read_at IS NULL');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function latest(int $userId, int $limit = 5): array
    {
        $limit = max(1,min(20,$limit));
        $stmt = Database::getInstance()->connection()->prepare("SELECT * FROM security_alerts WHERE user_id=? ORDER BY created_at DESC LIMIT $limit");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
