<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;
use Doukkane\Helpers\Validator;

class CategoryController
{
    public function index(Request $request): void
    {
        $db = Database::getInstance()->getPdo();
        $showAll = $request->query('all', '0') === '1';

        if ($showAll) {
            $rows = $db->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
        } else {
            $rows = $db->query('SELECT * FROM categories WHERE actif = 1 ORDER BY nom')->fetchAll();
        }

        Response::success($rows);
    }

    public function store(Request $request): void
    {
        $data = $request->body();
        $v = new Validator($data);
        $v->required('nom', 'Nom')->string('nom', 100);

        if ($v->fails()) {
            Response::error($v->firstError(), 400, $v->errors());
            return;
        }

        $db = Database::getInstance()->getPdo();
        $stmt = $db->prepare('INSERT INTO categories (nom, couleur_icone, actif) VALUES (?, ?, 1)');
        $stmt->execute([
            trim($data['nom']),
            $data['couleur_icone'] ?? null,
        ]);

        $id = (int) $db->lastInsertId();
        Response::created(['id' => $id, 'nom' => trim($data['nom'])]);
    }

    public function update(Request $request): void
    {
        $id   = (int) $request->param('id');
        $data = $request->body();

        $v = new Validator($data);
        $v->string('nom', 100, 'Nom');

        if ($v->fails()) {
            Response::error($v->firstError(), 400, $v->errors());
            return;
        }

        $db = Database::getInstance()->getPdo();
        $stmt = $db->prepare('SELECT id FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            Response::error('Catégorie introuvable', 404);
            return;
        }

        $sets   = [];
        $params = [];
        if (isset($data['nom'])) {
            $sets[]   = 'nom = ?';
            $params[] = trim($data['nom']);
        }
        if (array_key_exists('couleur_icone', $data)) {
            $sets[]   = 'couleur_icone = ?';
            $params[] = $data['couleur_icone'];
        }
        if (array_key_exists('actif', $data)) {
            $sets[]   = 'actif = ?';
            $params[] = (bool) $data['actif'] ? 1 : 0;
        }

        if (empty($sets)) {
            Response::error('Aucun champ à modifier', 400);
            return;
        }

        $params[] = $id;
        $db->prepare('UPDATE categories SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);

        Response::success(['id' => $id]);
    }

    public function destroy(Request $request): void
    {
        $id = (int) $request->param('id');
        $db = Database::getInstance()->getPdo();

        // Vérifier qu'aucun article actif n'est lié
        $stmt = $db->prepare('SELECT COUNT(*) FROM products WHERE categorie_id = ? AND actif = 1');
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            Response::error('Impossible de désactiver : des articles actifs sont liés à cette catégorie', 409);
            return;
        }

        $db->prepare('UPDATE categories SET actif = 0 WHERE id = ?')->execute([$id]);
        Response::success(['message' => 'Catégorie désactivée']);
    }
}
