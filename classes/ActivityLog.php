<?php
declare(strict_types=1);

final class ActivityLog
{
    public static function record(?int $userId, string $action, string $description, ?string $entityType = null, ?int $entityId = null): int
    {
        $db = Database::getInstance()->connection();
        $stmt = $db->prepare('INSERT INTO activity_logs (user_id,action_type,description,entity_type,entity_id) VALUES (?,?,?,?,?)');
        $stmt->execute([$userId, SecurityUtils::cleanText($action, 60), SecurityUtils::cleanText($description, 500), $entityType, $entityId]);
        return (int)$db->lastInsertId();
    }

    public static function forUser(int $userId, int $limit = 15): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = Database::getInstance()->connection()->prepare("SELECT action_type,description,created_at FROM activity_logs WHERE user_id=? ORDER BY created_at DESC LIMIT $limit");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function recent(int $limit = 100): array
    {
        $limit = max(1, min(250, $limit));
        return Database::getInstance()->connection()->query("SELECT a.activity_id,a.action_type,a.description,a.created_at,u.full_name,u.email FROM activity_logs a LEFT JOIN users u ON u.user_id=a.user_id ORDER BY a.created_at DESC LIMIT $limit")->fetchAll();
    }
}
