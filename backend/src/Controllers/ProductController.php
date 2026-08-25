<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;
use Doukkane\Helpers\Validator;

class ProductController
{
    public function index(Request $request): void
    {
        $db = Database::getInstance()->getPdo();

        $page     = max(1, (int) ($request->query('page', '1')));
        $perPage  = min(100, max(1, (int) ($request->query('per_page', '20'))));
        $offset   = ($page - 1) * $perPage;
        $category = $request->query('categorie_id');
        $status   = $request->query('statut');
        $search   = $request->query('q');

        $where  = [];
        $params = [];

        if ($category !== null && $category !== '') {
            $where[]   = 'p.categorie_id = ?';
            $params[]  = (int) $category;
        }

        if ($status === 'actif') {
            $where[] = 'p.actif = 1';
        } elseif ($status === 'inactif') {
            $where[] = 'p.actif = 0';
        }

        if ($search !== null && $search !== '') {
            $where[]  = '(p.reference LIKE ? OR p.designation LIKE ? OR p.code_barre LIKE ?)';
            $like     = "%{$search}%";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Count
        $countStmt = $db->prepare("SELECT COUNT(*) FROM products p {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Data
        $sql = "SELECT p.*, c.nom AS categorie_nom
                FROM products p
                LEFT JOIN categories c ON c.id = p.categorie_id
                {$whereSql}
                ORDER BY p.designation
                LIMIT {$perPage} OFFSET {$offset}";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        Response::success([
            'items'    => $rows,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => (int) ceil($total / $perPage),
        ]);
    }

    public function search(Request $request): void
    {
        $q = trim($request->query('q', ''));
        if ($q === '') {
            Response::success([]);
            return;
        }

        $db   = Database::getInstance()->getPdo();
        $like = "%{$q}%";
        $stmt = $db->prepare(
            'SELECT p.id, p.reference, p.code_barre, p.designation, p.prix_vente,
                    p.taux_tva, p.quantite_stock, p.unite_mesure, p.image,
                    c.nom AS categorie_nom
             FROM products p
             LEFT JOIN categories c ON c.id = p.categorie_id
             WHERE p.actif = 1
               AND (p.reference LIKE ? OR p.designation LIKE ? OR p.code_barre LIKE ?)
             ORDER BY p.designation
             LIMIT 50'
        );
        $stmt->execute([$like, $like, $like]);
        Response::success($stmt->fetchAll());
    }

    public function show(Request $request): void
    {
        $id = (int) $request->param('id');
        $db = Database::getInstance()->getPdo();

        $stmt = $db->prepare(
            'SELECT p.*, c.nom AS categorie_nom, s.nom AS fournisseur_nom
             FROM products p
             LEFT JOIN categories c ON c.id = p.categorie_id
             LEFT JOIN suppliers s ON s.id = p.fournisseur_id
             WHERE p.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            Response::error('Article introuvable', 404);
            return;
        }

        Response::success($row);
    }

    public function store(Request $request): void
    {
        $data = $request->body();
        $v = new Validator($data);
        $v->required('reference', 'Référence')->string('reference', 50)
          ->unique('reference', 'products', 'reference', 0, 'Référence')
          ->required('designation', 'Désignation')->string('designation', 150)
          ->required('prix_achat', 'Prix d\'achat')->numeric('prix_achat', 0)
          ->required('prix_vente', 'Prix de vente')->numeric('prix_vente', 0)
          ->numeric('taux_tva', 0, 100, 'Taux TVA')
          ->integer('quantite_stock', 0, 999999, 'Quantité en stock')
          ->integer('seuil_alerte', 0, 9999, 'Seuil d\'alerte');

        if (!empty($data['code_barre'])) {
            $v->unique('code_barre', 'products', 'code_barre', 0, 'Code-barres');
        }

        if ($v->fails()) {
            Response::error($v->firstError(), 400, $v->errors());
            return;
        }

        // Vérifier catégorie
        if (!empty($data['categorie_id'])) {
            $catStmt = Database::getInstance()->getPdo()->prepare('SELECT id FROM categories WHERE id = ? AND actif = 1');
            $catStmt->execute([(int) $data['categorie_id']]);
            if (!$catStmt->fetch()) {
                Response::error('Catégorie introuvable ou inactive', 400);
                return;
            }
        }

        $db = Database::getInstance()->getPdo();
        $stmt = $db->prepare(
            'INSERT INTO products (reference, code_barre, designation, categorie_id, fournisseur_id,
                description, prix_achat, prix_vente, taux_tva, quantite_stock, seuil_alerte,
                unite_mesure, image, actif)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
        );
        $stmt->execute([
            trim($data['reference']),
            !empty($data['code_barre']) ? trim($data['code_barre']) : null,
            trim($data['designation']),
            !empty($data['categorie_id']) ? (int) $data['categorie_id'] : null,
            !empty($data['fournisseur_id']) ? (int) $data['fournisseur_id'] : null,
            $data['description'] ?? null,
            (float) $data['prix_achat'],
            (float) $data['prix_vente'],
            (float) ($data['taux_tva'] ?? 20.00),
            (int) ($data['quantite_stock'] ?? 0),
            (int) ($data['seuil_alerte'] ?? 5),
            $data['unite_mesure'] ?? 'piece',
            $data['image'] ?? null,
        ]);

        $id = (int) $db->lastInsertId();
        Response::created(['id' => $id]);
    }

    public function update(Request $request): void
    {
        $id   = (int) $request->param('id');
        $data = $request->body();
        $db   = Database::getInstance()->getPdo();

        // Vérifier existence
        $check = $db->prepare('SELECT id FROM products WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) {
            Response::error('Article introuvable', 404);
            return;
        }

        $v = new Validator($data);
        $v->string('reference', 50, 'Référence')
          ->string('designation', 150, 'Désignation')
          ->numeric('prix_achat', 0, PHP_FLOAT_MAX, 'Prix d\'achat')
          ->numeric('prix_vente', 0, PHP_FLOAT_MAX, 'Prix de vente')
          ->numeric('taux_tva', 0, 100, 'Taux TVA')
          ->integer('quantite_stock', 0, 999999, 'Quantité en stock')
          ->integer('seuil_alerte', 0, 9999, 'Seuil d\'alerte');

        if (isset($data['reference'])) {
            $v->unique('reference', 'products', 'reference', $id, 'Référence');
        }
        if (isset($data['code_barre']) && $data['code_barre'] !== '') {
            $v->unique('code_barre', 'products', 'code_barre', $id, 'Code-barres');
        }

        if ($v->fails()) {
            Response::error($v->firstError(), 400, $v->errors());
            return;
        }

        $fields = ['reference','code_barre','designation','categorie_id','fournisseur_id',
                    'description','prix_achat','prix_vente','taux_tva','quantite_stock',
                    'seuil_alerte','unite_mesure','image','actif'];

        $sets   = [];
        $params = [];
        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $sets[]   = "{$field} = ?";
                $params[] = match ($field) {
                    'categorie_id','fournisseur_id' => $data[$field] !== null ? (int) $data[$field] : null,
                    'quantite_stock','seuil_alerte' => (int) $data[$field],
                    'prix_achat','prix_vente','taux_tva' => (float) $data[$field],
                    'actif' => (bool) $data[$field] ? 1 : 0,
                    default => is_string($data[$field]) ? trim($data[$field]) : $data[$field],
                };
            }
        }

        if (empty($sets)) {
            Response::error('Aucun champ à modifier', 400);
            return;
        }

        $params[] = $id;
        $db->prepare('UPDATE products SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);

        Response::success(['id' => $id]);
    }

    public function destroy(Request $request): void
    {
        $id = (int) $request->param('id');
        $db = Database::getInstance()->getPdo();

        $check = $db->prepare('SELECT id FROM products WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) {
            Response::error('Article introuvable', 404);
            return;
        }

        $db->prepare('UPDATE products SET actif = 0 WHERE id = ?')->execute([$id]);
        Response::success(['message' => 'Article désactivé']);
    }
}
