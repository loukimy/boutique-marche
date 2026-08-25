<?php
declare(strict_types=1);

namespace Doukkane\Helpers;

use Doukkane\Core\Database;

class AuditLogger
{
    public static function log(
        ?int    $userId,
        string  $action,
        string  $module,
        ?string $objet = null,
        ?string $ip = null
    ): void {
        $db = Database::getInstance()->getPdo();
        $stmt = $db->prepare(
            'INSERT INTO audit_logs (user_id, action, module, objet_concerne, adresse_ip) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $action,
            $module,
            $objet,
            $ip ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'),
        ]);
    }
}
