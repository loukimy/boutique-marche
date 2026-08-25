<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Config;
use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;
use Doukkane\Helpers\AuditLogger;

class AuthController
{
    public function login(Request $request): void
    {
        $body = $request->body();
        $email = trim($body['email'] ?? '');
        $password = $body['password'] ?? '';

        if ($email === '' || $password === '') {
            Response::error('Email et mot de passe requis', 400);
            return;
        }

        $db   = Database::getInstance()->getPdo();
        $stmt = $db->prepare('SELECT u.*, r.nom AS role_nom FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            Response::error('Identifiants incorrects', 401);
            return;
        }

        // Vérifier verrouillage
        if ($user['verrouille_jusqu_a'] !== null && strtotime($user['verrouille_jusqu_a']) > time()) {
            Response::error('Compte temporairement verrouillé. Réessayez après ' . $user['verrouille_jusqu_a'], 403);
            return;
        }

        // Vérifier si actif
        if (!$user['actif']) {
            Response::error('Compte désactivé', 403);
            return;
        }

        // Vérifier mot de passe
        if (!password_verify($password, $user['mot_de_passe_hash'])) {
            $maxAttempts   = Config::getInt('max_tentatives', 5);
            $lockDuration  = Config::getInt('duree_verrouillage_minutes', 15);
            $attempts      = (int) $user['tentatives_echouees'] + 1;

            $updateData = ['tentatives_echouees' => $attempts];
            if ($attempts >= $maxAttempts) {
                $lockUntil = date('Y-m-d H:i:s', time() + ($lockDuration * 60));
                $updateData['verrouille_jusqu_a'] = $lockUntil;
            }

            $sets   = [];
            $params = [];
            foreach ($updateData as $k => $v) {
                $sets[]   = "{$k} = ?";
                $params[] = $v;
            }
            $params[] = $user['id'];
            $db->prepare('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);

            AuditLogger::log((int)$user['id'], 'connexion_echouee', 'Authentification', null, $request->ip());

            if ($attempts >= $maxAttempts) {
                Response::error('Compte verrouillé après ' . $maxAttempts . ' tentatives. Réessayez dans ' . $lockDuration . ' minutes.', 403);
            } else {
                Response::error('Identifiants incorrects. Tentative ' . $attempts . '/' . $maxAttempts, 401);
            }
            return;
        }

        // Succès — reset tentatives
        $db->prepare('UPDATE users SET tentatives_echouees = 0, verrouille_jusqu_a = NULL WHERE id = ?')->execute([$user['id']]);

        // Créer session
        session_start();
        $_SESSION['user_id'] = (int) $user['id'];

        // Charger permissions
        $permStmt = $db->prepare(
            'SELECT p.cle FROM permissions p
             JOIN role_permissions rp ON rp.permission_id = p.id
             WHERE rp.role_id = ?'
        );
        $permStmt->execute([$user['role_id']]);
        $permissions = $permStmt->fetchAll(\PDO::FETCH_COLUMN);

        AuditLogger::log((int)$user['id'], 'connexion', 'Authentification', null, $request->ip());

        unset($user['mot_de_passe_hash']);
        $user['permissions'] = $permissions;

        Response::success([
            'user' => $user,
        ]);
    }

    public function logout(Request $request): void
    {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            AuditLogger::log((int)$userId, 'deconnexion', 'Authentification', null, $request->ip());
        }
        session_start();
        session_destroy();
        Response::success(['message' => 'Déconnecté']);
    }

    public function me(Request $request): void
    {
        $user = $request->user ?? null;
        if (!$user) {
            Response::error('Non authentifié', 401);
            return;
        }

        $db   = Database::getInstance()->getPdo();
        $permStmt = $db->prepare(
            'SELECT p.cle FROM permissions p
             JOIN role_permissions rp ON rp.permission_id = p.id
             WHERE rp.role_id = ?'
        );
        $permStmt->execute([$user['role_id']]);
        $permissions = $permStmt->fetchAll(\PDO::FETCH_COLUMN);

        unset($user['mot_de_passe_hash']);
        $user['permissions'] = $permissions;

        Response::success($user);
    }
}
