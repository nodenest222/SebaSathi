<?php
declare(strict_types=1);

final class ThreatRecord
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->connection();
    }

    public function lookupSample(string $ip): ?array
    {
        $stmt = $this->db->prepare('SELECT sample_ip,risk_level,category,explanation,is_sample FROM threat_records WHERE sample_ip=? LIMIT 1');
        $stmt->execute([$ip]);
        return $stmt->fetch() ?: null;
    }

    public function samples(): array
    {
        return $this->db->query('SELECT sample_ip,risk_level,category,explanation FROM threat_records WHERE is_sample=1 ORDER BY threat_id')->fetchAll();
    }

    public function __destruct()
    {
        unset($this->db);
    }
}
