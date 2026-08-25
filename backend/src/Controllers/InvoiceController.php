<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;

class InvoiceController
{
    public function index(Request $request): void
    {
        $db      = Database::getInstance()->getPdo();
        $page    = max(1, (int) ($request->query('page', '1')));
        $perPage = min(100, max(1, (int) ($request->query('per_page', '20'))));
        $offset  = ($page - 1) * $perPage;

        $where  = [];
        $params = [];

        $type = $request->query('type');
        if ($type && in_array($type, ['facture', 'avoir', 'rectificative'], true)) {
            $where[]  = 'i.type = ?';
            $params[] = $type;
        }

        $search = $request->query('q');
        if ($search !== null && $search !== '') {
            $where[]  = 'i.numero_facture LIKE ?';
            $params[] = "%{$search}%";
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $db->prepare("SELECT COUNT(*) FROM invoices i {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT i.*, s.numero_vente, u.nom AS caissier_nom, u.prenom AS caissier_prenom
                FROM invoices i
                JOIN sales s ON s.id = i.sale_id
                JOIN users u ON u.id = s.user_id
                {$whereSql}
                ORDER BY i.date_emission DESC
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

    public function show(Request $request): void
    {
        $id = (int) $request->param('id');
        $db = Database::getInstance()->getPdo();

        $stmt = $db->prepare(
            'SELECT i.*, s.numero_vente, s.montant_total_ht AS sale_ht,
                    s.montant_tva AS sale_tva, s.montant_total_ttc AS sale_ttc,
                    s.remise, s.date_vente,
                    u.nom AS caissier_nom, u.prenom AS caissier_prenom,
                    p.mode_paiement
             FROM invoices i
             JOIN sales s ON s.id = i.sale_id
             JOIN users u ON u.id = s.user_id
             JOIN payments p ON p.sale_id = s.id
             WHERE i.id = ?'
        );
        $stmt->execute([$id]);
        $invoice = $stmt->fetch();

        if (!$invoice) {
            Response::error('Facture introuvable', 404);
            return;
        }

        // Lignes de vente
        $itemsStmt = $db->prepare(
            'SELECT si.*, pr.designation, pr.reference
             FROM sale_items si
             JOIN products pr ON pr.id = si.product_id
             WHERE si.sale_id = ?'
        );
        $itemsStmt->execute([$invoice['sale_id']]);
        $items = $itemsStmt->fetchAll();

        $invoice['items'] = $items;
        Response::success($invoice);
    }
}
