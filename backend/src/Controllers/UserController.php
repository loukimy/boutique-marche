<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;
use Doukkane\Helpers\Validator;

class UserController
{
    public function index(Request $request): void
    {
        $db = Database::getInstance()->getPdo();
        $page    = max(1, (int) ($request->query('page', '1')));
        $perPage = min(100, max(1, (int) ($request->query('per_page', '20'))));
        $offset  = ($page - 1) * $perPage;

        $countStmt = $db->query('SELECT COUNT(*) FROM users');
        $total = (int) $countStmt->fetchColumn();

        $stmt = $db->prepare(
            'SELECT u.id, u.nom, u.prenom, u.email, u.telephone, u.actif,
                    u.tentatives_echouees, u.verrouille_jusqu_a, u.date_creation,
                    r.id AS role_id, r.nom AS role_nom
             FROM users u
             JOIN roles r ON r.id = u.role_id
             ORDER BY u.nom, u.prenom
             LIMIT ? OFFSET ?'
        );
        $stmt->execute([$perPage, $offset]);
        $rows = $stmt->fetchAll();

        Response::success([
            'items'    => $rows,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) ceil($total / $perPage),
        ]);
    }

    public function store(Request $request): void
    {
        $data = $request->body();
        $v = new Validator($data);
        $v->required('nom', 'Nom')->string('nom', 100)
          ->required('prenom', 'Prénom')->string('prenom', 100)
          ->required('email', 'Email')->email('email')->unique('email', 'users', 'email', 0, 'Email')
          ->required('mot_de_passe', 'Mot de passe')
          ->required('role_id', 'Rôle');

        if ($v->fails()) {
            Response::error($v->firstError(), 400, $v->errors());
            return;
        }

        // Valider mot de passe
        $password = $data['mot_de_passe'];
        if (strlen($password) < 8) {
            Response::error('Le mot de passe doit contenir au moins 8 caractères', 400);
            return;
        }

        // Vérifier rôle
        $db = Database::getInstance()->getPdo();
        $roleStmt = $db->prepare('SELECT id FROM roles WHERE id = ?');
        $roleStmt->execute([(int) $data['role_id']]);
        if (!$roleStmt->fetch()) {
            Response::error('Rôle introuvable', 400);
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

        $stmt = $db->prepare(
            'INSERT INTO users (nom, prenom, email, telephone, mot_de_passe_hash, role_id, actif)
             VALUES (?, ?, ?, ?, ?, ?, 1)'
        );
        $stmt->execute([
            trim($data['nom']),
            trim($data['prenom']),
            trim($data['email']),
            $data['telephone'] ?? null,
            $hash,
            (int) $data['role_id'],
        ]);

        $id = (int) $db->lastInsertId();
        Response::created(['id' => $id]);
    }

    public function update(Request $request): void
    {
        $id   = (int) $request->param('id');
        $data = $request->body();
        $db   = Database::getInstance()->getPdo();

        $check = $db->prepare('SELECT id FROM users WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) {
            Response::error('Utilisateur introuvable', 404);
            return;
        }

        // Empêcher de se désactiver soi-même
        if (isset($data['actif']) && !(bool) $data['actif'] && (int) $request->user['id'] === $id) {
            Response::error('Vous ne pouvez pas désactiver votre propre compte', 400);
            return;
        }

        $v = new Validator($data);
        $v->string('nom', 100, 'Nom')
          ->string('prenom', 100, 'Prénom')
          ->email('email', 'Email');

        if (isset($data['email'])) {
            $v->unique('email', 'users', 'email', $id, 'Email');
        }

        if ($v->fails()) {
            Response::error($v->firstError(), 400, $v->errors());
            return;
        }

        $sets   = [];
        $params = [];

        foreach (['nom', 'prenom', 'telephone'] as $field) {
            if (array_key_exists($field, $data)) {
                $sets[]   = "{$field} = ?";
                $params[] = trim((string) $data[$field]);
            }
        }

        if (array_key_exists('email', $data)) {
            $sets[]   = 'email = ?';
            $params[] = trim((string) $data['email']);
        }

        if (array_key_exists('role_id', $data)) {
            $sets[]   = 'role_id = ?';
            $params[] = (int) $data['role_id'];
        }

        if (array_key_exists('actif', $data)) {
            $sets[]   = 'actif = ?';
            $params[] = (bool) $data['actif'] ? 1 : 0;
        }

        if (!empty($data['mot_de_passe']) && strlen($data['mot_de_passe']) >= 8) {
            $sets[]   = 'mot_de_passe_hash = ?';
            $params[] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => 10]);
            // Reset tentatives si on change le mot de passe
            $sets[]   = 'tentatives_echouees = 0';
            $sets[]   = 'verrouille_jusqu_a = NULL';
        }

        if (empty($sets)) {
            Response::error('Aucun champ à modifier', 400);
            return;
        }

        $params[] = $id;
        $db->prepare('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);

        Response::success(['id' => $id]);
    }

    public function destroy(Request $request): void
    {
        $id = (int) $request->param('id');
        $db = Database::getInstance()->getPdo();

        if ((int) $request->user['id'] === $id) {
            Response::error('Vous ne pouvez pas désactiver votre propre compte', 400);
            return;
        }

        $db->prepare('UPDATE users SET actif = 0 WHERE id = ?')->execute([$id]);
        Response::success(['message' => 'Utilisateur désactivé']);
    }
}
