<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;

class DashboardController
{
    public function summary(Request $request): void
    {
        $db   = Database::getInstance()->getPdo();
        $user = $request->user;

        // CA du jour
        $stmt = $db->prepare(
            'SELECT COALESCE(SUM(montant_total_ht), 0) AS ca_ht,
                    COALESCE(SUM(montant_total_ttc), 0) AS ca_ttc,
                    COUNT(*) AS nb_ventes,
                    COALESCE(AVG(montant_total_ttc), 0) AS panier_moyen
             FROM sales WHERE statut = "validee" AND DATE(date_vente) = CURDATE()'
        );
        $stmt->execute();
        $sales = $stmt->fetch();

        // Valeur totale du stock
        $stockStmt = $db->query(
            'SELECT COALESCE(SUM(prix_vente * quantite_stock), 0) AS valeur_stock
             FROM products WHERE actif = 1'
        );
        $valeurStock = (float) $stockStmt->fetchColumn();

        // Produits sous seuil d'alerte
        $alertStmt = $db->query(
            'SELECT id, reference, designation, quantite_stock, seuil_alerte
             FROM products
             WHERE actif = 1 AND quantite_stock <= seuil_alerte
             ORDER BY quantite_stock ASC
             LIMIT 20'
        );
        $alerts = $alertStmt->fetchAll();

        // Top 5 produits vendus aujourd'hui
        $topStmt = $db->prepare(
            'SELECT p.designation, SUM(si.quantite) AS total_qte
             FROM sale_items si
             JOIN sales s ON s.id = si.sale_id
             JOIN products p ON p.id = si.product_id
             WHERE s.statut = "validee" AND DATE(s.date_vente) = CURDATE()
             GROUP BY p.id
             ORDER BY total_qte DESC
             LIMIT 5'
        );
        $topStmt->execute();
        $topProducts = $topStmt->fetchAll();

        // Répartition paiements aujourd'hui
        $payStmt = $db->prepare(
            'SELECT pay.mode_paiement, SUM(pay.montant) AS total
             FROM payments pay
             JOIN sales s ON s.id = pay.sale_id
             WHERE s.statut = "validee" AND DATE(s.date_vente) = CURDATE()
             GROUP BY pay.mode_paiement'
        );
        $payStmt->execute();
        $payments = $payStmt->fetchAll();

        // Nombre total d'articles actifs
        $articleCount = (int) $db->query('SELECT COUNT(*) FROM products WHERE actif = 1')->fetchColumn();

        Response::success([
            'ca_jour_ht'           => (float) $sales['ca_ht'],
            'ca_jour_ttc'          => (float) $sales['ca_ttc'],
            'nombre_ventes'        => (int) $sales['nb_ventes'],
            'panier_moyen'         => round((float) $sales['panier_moyen'], 2),
            'valeur_stock'         => $valeurStock,
            'nb_articles'          => $articleCount,
            'articles_sous_seuil'  => count($alerts),
            'produits_sous_seuil'  => $alerts,
            'top_produits'         => $topProducts,
            'repartition_paiements' => $payments,
        ]);
    }
}
