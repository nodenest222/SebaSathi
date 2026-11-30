<?php
declare(strict_types=1);

final class FirewallRule
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->connection();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM firewall_rules ORDER BY port_number IS NULL,port_number,rule_id')->fetchAll();
    }

    public function evaluate(int $port, string $protocol = 'TCP'): array
    {
        $stmt = $this->db->prepare("SELECT * FROM firewall_rules WHERE is_enabled=1 AND (port_number=? OR port_number IS NULL) AND protocol IN (?, 'ANY') ORDER BY port_number IS NULL ASC LIMIT 1");
        $stmt->execute([$port, $protocol]);
        $rule = $stmt->fetch();
        if (!$rule) {
            return ['decision' => 'block', 'rule_name' => 'No matching sample rule', 'explanation' => 'Unmatched traffic is blocked in this local rule simulation.'];
        }
        return ['decision' => $rule['decision'], 'rule_name' => $rule['rule_name'], 'explanation' => $rule['explanation']];
    }

    public function __destruct()
    {
        unset($this->db);
    }
}
