<?php
declare(strict_types=1);

namespace Doukkane\Middleware;

use Doukkane\Core\Config;
use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;

class AuthMiddleware
{
    public static function handle(Request $request): ?array
    {
        session_start();

        if (empty($_SESSION['user_id'])) {
            Response::error('Non authentifié', 401);
            return null;
        }

        $db   = Database::getInstance()->getPdo();
        $stmt = $db->prepare('SELECT u.*, r.nom AS role_nom FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? AND u.actif = 1');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            session_destroy();
            Response::error('Utilisateur introuvable ou désactivé', 401);
            return null;
        }

        if ($user['verrouille_jusqu_a'] !== null && strtotime($user['verrouille_jusqu_a']) > time()) {
            Response::error('Compte temporairement verrouillé. Réessayez après ' . $user['verrouille_jusqu_a'], 403);
            return null;
        }

        $request->user = (array) $user;
        return $request->user;
    }
}
