<?php
declare(strict_types=1);

namespace Doukkane\Middleware;

use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;

class PermissionMiddleware
{
    public static function check(Request $request, string $permission): bool
    {
        $user = $request->user ?? null;
        if (!$user) {
            Response::error('Non authentifié', 401);
            return false;
        }

        $db   = Database::getInstance()->getPdo();
        $stmt = $db->prepare(
            'SELECT COUNT(*) FROM role_permissions rp
             JOIN permissions p ON p.id = rp.permission_id
             WHERE rp.role_id = ? AND p.cle = ?'
        );
        $stmt->execute([$user['role_id'], $permission]);
        $has = (int) $stmt->fetchColumn() > 0;

        if (!$has) {
            Response::error('Permission refusée : ' . $permission, 403);
            return false;
        }

        return true;
    }
}
