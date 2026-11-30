<?php
declare(strict_types=1);

final class User
{
    private PDO $db;
    private ?array $record;

    public function __construct(?int $userId = null)
    {
        $this->db = Database::getInstance()->connection();
        $this->record = null;
        if ($userId !== null) {
            $stmt = $this->db->prepare('SELECT user_id,full_name,email,role,account_status,created_at FROM users WHERE user_id=?');
            $stmt->execute([$userId]);
            $this->record = $stmt->fetch() ?: null;
        }
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::getInstance()->connection()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $stmt->execute([mb_strtolower(trim($email), 'UTF-8')]);
        return $stmt->fetch() ?: null;
    }

    public static function register(string $name, string $email, string $password): int
    {
        $stmt = Database::getInstance()->connection()->prepare(
            'INSERT INTO users (full_name,email,password_hash) VALUES (?,?,?)'
        );
        $stmt->execute([
            SecurityUtils::cleanText($name, 120),
            mb_strtolower(trim($email), 'UTF-8'),
            password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int)Database::getInstance()->connection()->lastInsertId();
    }

    public static function all(): array
    {
        return Database::getInstance()->connection()->query(
            'SELECT user_id,full_name,email,role,account_status,created_at FROM users ORDER BY created_at DESC'
        )->fetchAll();
    }

    public static function updateAccount(int $userId, string $role, string $status): void
    {
        if (!in_array($role, ['student','admin'], true) || !in_array($status, ['active','inactive'], true)) {
            throw new InvalidArgumentException('Invalid account role or status.');
        }
        $stmt = Database::getInstance()->connection()->prepare('UPDATE users SET role=?,account_status=? WHERE user_id=?');
        $stmt->execute([$role, $status, $userId]);
    }

    public function getRecord(): ?array
    {
        return $this->record;
    }

    public function __destruct()
    {
        $this->record = null;
    }
}
