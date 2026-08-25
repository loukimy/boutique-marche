<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Config;
use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;
use Doukkane\Helpers\AuditLogger;
use Doukkane\Helpers\Validator;

class SaleController
{
    public function store(Request $request): void
    {
        $data = $request->body();
        $user = $request->user;
        $db   = Database::getInstance()->getPdo();

        // Validation du payload
        if (empty($data['items']) || !is_array($data['items'])) {
            Response::error('Panier vide', 400);
            return;
        }

        foreach ($data['items'] as $i => $item) {
            if (empty($item['product_id']) || !isset($item['quantite']) || (int) $item['quantite'] < 1) {
                Response::error("Ligne " . ($i + 1) . " : product_id et quantite >= 1 requis", 400);
                return;
            }
        }

        $modePaiement = $data['mode_paiement'] ?? 'especes';
        $validModes   = ['especes', 'carte', 'mobile', 'autre'];
        if (!in_array($modePaiement, $validModes, true)) {
            Response::error('Mode de paiement invalide', 400, ['modes_valides' => $validModes]);
            return;
        }

        $remise = (float) ($data['remise'] ?? 0);
        if ($remise < 0) {
            Response::error('La remise ne peut pas être négative', 400);
            return;
        }

        // Vérifier permission remise
        if ($remise > 0) {
            $permStmt = $db->prepare(
                'SELECT COUNT(*) FROM role_permissions rp
                 JOIN permissions p ON p.id = rp.permission_id
                 WHERE rp.role_id = ? AND p.cle = "remise"'
            );
            $permStmt->execute([$user['role_id']]);
            if ((int) $permStmt->fetchColumn() === 0) {
                Response::error('Permission "remise" requise pour appliquer une remise', 403);
                return;
            }
        }

        // === DÉBUT TRANSACTION ===
        $db->beginTransaction();

        try {
            $itemsData     = [];
            $totalHT       = 0;
            $totalTVA      = 0;
            $productIds    = [];

            // 1. Lire et valider chaque produit
            foreach ($data['items'] as $item) {
                $productId = (int) $item['product_id'];
                $quantite  = (int) $item['quantite'];

                $stmt = $db->prepare(
                    'SELECT id, designation, prix_vente, taux_tva, quantite_stock, actif
                     FROM products WHERE id = ? FOR UPDATE'
                );
                $stmt->execute([$productId]);
                $product = $stmt->fetch();

                if (!$product) {
                    throw new \RuntimeException("Produit #{$productId} introuvable");
                }
                if (!$product['actif']) {
                    throw new \RuntimeException("Produit \"{$product['designation']}\" désactivé");
                }
                if ((int) $product['quantite_stock'] < $quantite) {
                    throw new \RuntimeException(
                        "Stock insuffisant pour \"{$product['designation']}\" (disponible: {$product['quantite_stock']}, demandé: {$quantite})"
                    );
                }

                $prixHT      = (float) $product['prix_vente'];
                $tauxTVA     = (float) $product['taux_tva'];
                $montantLigne = round($prixHT * $quantite, 2);
                $tvaLigne    = round($montantLigne * $tauxTVA / 100, 2);

                $itemsData[] = [
                    'product_id'       => $productId,
                    'quantite'         => $quantite,
                    'prix_unitaire_ht' => $prixHT,
                    'taux_tva'         => $tauxTVA,
                    'montant_ligne'    => $montantLigne,
                ];

                $totalHT  += $montantLigne;
                $totalTVA += $tvaLigne;
                $productIds[] = $productId;
            }

            // 2. Appliquer remise
            if ($remise > $totalHT) {
                throw new \RuntimeException('La remise ne peut pas dépasser le montant HT');
            }
            $totalHT -= $remise;
            $totalTVA = round($totalHT * 20 / 100, 2); // Re-calculer TVA sur HT après remise (simplifié)
            $totalTTC = round($totalHT + $totalTVA, 2);

            // 3. Générer numéro de vente
            $venteFormat    = Config::get('format_vente', 'VTE-{AAAA}-{NNNNNN}');
            $prochainNum    = (int) Config::get('prochain_numero_vente', '1');
            $annee          = date('Y');
            $numVente       = str_replace(
                ['{AAAA}', '{NNNNNN}'],
                [$annee, str_pad((string) $prochainNum, 6, '0', STR_PAD_LEFT)],
                $venteFormat
            );
            $db->prepare('UPDATE settings SET valeur = ? WHERE cle = ?')
               ->execute([(string) ($prochainNum + 1), 'prochain_numero_vente']);

            // 4. INSERT INTO sales
            $stmtSale = $db->prepare(
                'INSERT INTO sales (user_id, numero_vente, montant_total_ht, montant_tva, montant_total_ttc, remise, statut)
                 VALUES (?, ?, ?, ?, ?, ?, "validee")'
            );
            $stmtSale->execute([
                (int) $user['id'],
                $numVente,
                $totalHT,
                $totalTVA,
                $totalTTC,
                $remise,
            ]);
            $saleId = (int) $db->lastInsertId();

            // 5. INSERT INTO sale_items
            $stmtItem = $db->prepare(
                'INSERT INTO sale_items (sale_id, product_id, quantite, prix_unitaire_ht, taux_tva, montant_ligne)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            foreach ($itemsData as $itemData) {
                $stmtItem->execute([
                    $saleId,
                    $itemData['product_id'],
                    $itemData['quantite'],
                    $itemData['prix_unitaire_ht'],
                    $itemData['taux_tva'],
                    $itemData['montant_ligne'],
                ]);
            }

            // 6. Déduire le stock + mouvements
            $stmtStock    = $db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?');
            $stmtMovement = $db->prepare(
                'INSERT INTO stock_movements (product_id, type_mouvement, quantite, quantite_resultante, user_id, reference_liee)
                 VALUES (?, "sortie", ?, ?, ?, ?)'
            );
            foreach ($itemsData as $itemData) {
                $productId   = $itemData['product_id'];
                $quantite    = $itemData['quantite'];

                $stmtStock->execute([$quantite, $productId]);

                // Lire stock résultant
                $stockStmt = $db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
                $stockStmt->execute([$productId]);
                $newStock = (int) $stockStmt->fetchColumn();

                $stmtMovement->execute([
                    $productId,
                    $quantite,
                    $newStock,
                    (int) $user['id'],
                    $numVente,
                ]);
            }

            // 7. Générer facture
            $factureFormat    = Config::get('format_facture', 'FAC-{AAAA}-{NNNNNN}');
            $prochainFactNum  = (int) Config::get('prochain_numero_facture', '1');
            $numFacture       = str_replace(
                ['{AAAA}', '{NNNNNN}'],
                [$annee, str_pad((string) $prochainFactNum, 6, '0', STR_PAD_LEFT)],
                $factureFormat
            );
            $db->prepare('UPDATE settings SET valeur = ? WHERE cle = ?')
               ->execute([(string) ($prochainFactNum + 1), 'prochain_numero_facture']);

            $stmtInvoice = $db->prepare(
                'INSERT INTO invoices (sale_id, type, numero_facture, montant_ht, montant_tva, montant_ttc)
                 VALUES (?, "facture", ?, ?, ?, ?)'
            );
            $stmtInvoice->execute([$saleId, $numFacture, $totalHT, $totalTVA, $totalTTC]);
            $invoiceId = (int) $db->lastInsertId();

            // 8. INSERT INTO payments
            $stmtPayment = $db->prepare(
                'INSERT INTO payments (sale_id, mode_paiement, montant, statut) VALUES (?, ?, ?, "valide")'
            );
            $stmtPayment->execute([$saleId, $modePaiement, $totalTTC]);

            // 9. Audit log
            AuditLogger::log(
                (int) $user['id'],
                'vente_creee',
                'Ventes',
                "Vente {$numVente} — {$totalTTC} MAD",
                $request->ip()
            );

            // === COMMIT ===
            $db->commit();

            Response::created([
                'sale' => [
                    'id'              => $saleId,
                    'numero_vente'    => $numVente,
                    'montant_total_ht'  => $totalHT,
                    'montant_tva'       => $totalTVA,
                    'montant_total_ttc' => $totalTTC,
                    'remise'            => $remise,
                    'mode_paiement'     => $modePaiement,
                ],
                'invoice' => [
                    'id'             => $invoiceId,
                    'numero_facture' => $numFacture,
                ],
                'items' => $itemsData,
            ]);

        } catch (\Exception $e) {
            $db->rollBack();
            Response::error('Erreur lors de la vente : ' . $e->getMessage(), 500);
        }
    }

    public function index(Request $request): void
    {
        $db   = Database::getInstance()->getPdo();
        $page    = max(1, (int) ($request->query('page', '1')));
        $perPage = min(100, max(1, (int) ($request->query('per_page', '20'))));
        $offset  = ($page - 1) * $perPage;

        $countStmt = $db->query('SELECT COUNT(*) FROM sales');
        $total = (int) $countStmt->fetchColumn();

        $stmt = $db->prepare(
            'SELECT s.*, u.nom AS caissier_nom, u.prenom AS caissier_prenom
             FROM sales s
             JOIN users u ON u.id = s.user_id
             ORDER BY s.date_vente DESC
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
}
