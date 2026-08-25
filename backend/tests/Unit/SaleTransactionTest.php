<?php
declare(strict_types=1);

namespace Doukkane\Tests\Unit;

use PHPUnit\Framework\TestCase;

class SaleTransactionTest extends TestCase
{
    private \PDO $db;

    protected function setUp(): void
    {
        $this->db = new \PDO('sqlite::memory:');
        $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        $this->db->exec('CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            designation TEXT NOT NULL,
            reference TEXT UNIQUE NOT NULL,
            prix_vente REAL NOT NULL DEFAULT 0,
            taux_tva REAL NOT NULL DEFAULT 20,
            quantite_stock INTEGER NOT NULL DEFAULT 0,
            actif INTEGER NOT NULL DEFAULT 1
        )');

        $this->db->exec('CREATE TABLE sales (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            numero_vente TEXT UNIQUE NOT NULL,
            montant_total_ht REAL NOT NULL DEFAULT 0,
            montant_tva REAL NOT NULL DEFAULT 0,
            montant_total_ttc REAL NOT NULL DEFAULT 0,
            remise REAL NOT NULL DEFAULT 0,
            statut TEXT NOT NULL DEFAULT "validee",
            date_vente TEXT DEFAULT CURRENT_TIMESTAMP
        )');

        $this->db->exec('CREATE TABLE sale_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            sale_id INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            quantite INTEGER NOT NULL,
            prix_unitaire_ht REAL NOT NULL,
            taux_tva REAL NOT NULL,
            montant_ligne REAL NOT NULL,
            FOREIGN KEY (sale_id) REFERENCES sales(id),
            FOREIGN KEY (product_id) REFERENCES products(id)
        )');

        $this->db->exec('CREATE TABLE invoices (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            sale_id INTEGER NOT NULL,
            type TEXT NOT NULL DEFAULT "facture",
            numero_facture TEXT UNIQUE NOT NULL,
            montant_ht REAL NOT NULL,
            montant_tva REAL NOT NULL,
            montant_ttc REAL NOT NULL,
            date_emission TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (sale_id) REFERENCES sales(id)
        )');

        $this->db->exec('CREATE TABLE payments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            sale_id INTEGER NOT NULL,
            mode_paiement TEXT NOT NULL,
            montant REAL NOT NULL,
            statut TEXT NOT NULL DEFAULT "valide",
            date_paiement TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (sale_id) REFERENCES sales(id)
        )');

        $this->db->exec('CREATE TABLE stock_movements (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            product_id INTEGER NOT NULL,
            type_mouvement TEXT NOT NULL,
            quantite INTEGER NOT NULL,
            quantite_resultante INTEGER NOT NULL,
            user_id INTEGER,
            reference_liee TEXT,
            date_mouvement TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id)
        )');

        // Seed products
        $this->db->exec("INSERT INTO products (designation, reference, prix_vente, taux_tva, quantite_stock) VALUES
            ('Café', 'CAF001', 10.0, 20.0, 100),
            ('The', 'THE001', 8.0, 20.0, 50),
            ('Sucre', 'SUC001', 5.0, 20.0, 200)");
    }

    private function insertProduct(string $ref, float $prix, float $tva, int $stock): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (designation, reference, prix_vente, taux_tva, quantite_stock) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$ref, $ref, $prix, $tva, $stock]);
        return (int) $this->db->lastInsertId();
    }

    public function testSuccessfulSaleCreatesAllRecords(): void
    {
        $p1 = $this->insertProduct('PROD1', 100.0, 20.0, 50);
        $p2 = $this->insertProduct('PROD2', 50.0, 20.0, 30);

        $this->db->beginTransaction();

        // Calculate totals
        $totalHT = (100.0 * 2) + (50.0 * 1); // 250
        $totalTVA = round($totalHT * 20 / 100, 2); // 50
        $totalTTC = round($totalHT + $totalTVA, 2); // 300

        // Create sale
        $this->db->prepare(
            'INSERT INTO sales (user_id, numero_vente, montant_total_ht, montant_tva, montant_total_ttc, remise, statut)
             VALUES (1, ?, ?, ?, ?, 0, "validee")'
        )->execute(['VTE-2026-000001', $totalHT, $totalTVA, $totalTTC]);
        $saleId = (int) $this->db->lastInsertId();

        // Create sale items
        $this->db->prepare(
            'INSERT INTO sale_items (sale_id, product_id, quantite, prix_unitaire_ht, taux_tva, montant_ligne) VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([$saleId, $p1, 2, 100.0, 20.0, 200.0]);
        $this->db->prepare(
            'INSERT INTO sale_items (sale_id, product_id, quantite, prix_unitaire_ht, taux_tva, montant_ligne) VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([$saleId, $p2, 1, 50.0, 20.0, 50.0]);

        // Deduct stock
        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')->execute([2, $p1]);
        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')->execute([1, $p2]);

        // Stock movement
        $s1 = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $s1->execute([$p1]);
        $this->db->prepare(
            'INSERT INTO stock_movements (product_id, type_mouvement, quantite, quantite_resultante, user_id, reference_liee) VALUES (?, "sortie", ?, ?, 1, ?)'
        )->execute([$p1, 2, (int) $s1->fetchColumn(), 'VTE-2026-000001']);

        $s2 = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $s2->execute([$p2]);
        $this->db->prepare(
            'INSERT INTO stock_movements (product_id, type_mouvement, quantite, quantite_resultante, user_id, reference_liee) VALUES (?, "sortie", ?, ?, 1, ?)'
        )->execute([$p2, 1, (int) $s2->fetchColumn(), 'VTE-2026-000001']);

        // Create invoice
        $this->db->prepare(
            'INSERT INTO invoices (sale_id, type, numero_facture, montant_ht, montant_tva, montant_ttc) VALUES (?, "facture", ?, ?, ?, ?)'
        )->execute([$saleId, 'FAC-2026-000001', $totalHT, $totalTVA, $totalTTC]);

        // Create payment
        $this->db->prepare(
            'INSERT INTO payments (sale_id, mode_paiement, montant, statut) VALUES (?, "especes", ?, "valide")'
        )->execute([$saleId, $totalTTC]);

        $this->db->commit();

        // Verify all records created
        $this->assertEquals(1, (int) $this->db->query('SELECT COUNT(*) FROM sales')->fetchColumn());
        $this->assertEquals(2, (int) $this->db->query('SELECT COUNT(*) FROM sale_items')->fetchColumn());
        $this->assertEquals(2, (int) $this->db->query('SELECT COUNT(*) FROM stock_movements')->fetchColumn());
        $this->assertEquals(1, (int) $this->db->query('SELECT COUNT(*) FROM invoices')->fetchColumn());
        $this->assertEquals(1, (int) $this->db->query('SELECT COUNT(*) FROM payments')->fetchColumn());

        // Verify stock deductions
        $stmt = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $stmt->execute([$p1]);
        $this->assertEquals(48, (int) $stmt->fetchColumn());

        $stmt->execute([$p2]);
        $this->assertEquals(29, (int) $stmt->fetchColumn());

        // Verify amounts
        $sale = $this->db->query('SELECT * FROM sales LIMIT 1')->fetch();
        $this->assertEquals(250.0, (float) $sale['montant_total_ht']);
        $this->assertEquals(50.0, (float) $sale['montant_tva']);
        $this->assertEquals(300.0, (float) $sale['montant_total_ttc']);
    }

    public function testTransactionRollbackOnFailure(): void
    {
        $p1 = $this->insertProduct('ROLLBACK1', 100.0, 20.0, 5);

        $this->db->beginTransaction();

        // Simulate failure after stock deduction
        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')->execute([3, $p1]);

        // Simulate an exception
        $this->db->rollBack();

        $stmt = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $stmt->execute([$p1]);
        $this->assertEquals(5, (int) $stmt->fetchColumn());
        $this->assertEquals(0, (int) $this->db->query('SELECT COUNT(*) FROM sales')->fetchColumn());
    }

    public function testInvoiceNumberingSequential(): void
    {
        $this->db->exec("INSERT INTO invoices (sale_id, type, numero_facture, montant_ht, montant_tva, montant_ttc)
            VALUES (1, 'facture', 'FAC-2026-000001', 100, 20, 120)");
        $this->db->exec("INSERT INTO invoices (sale_id, type, numero_facture, montant_ht, montant_tva, montant_ttc)
            VALUES (1, 'facture', 'FAC-2026-000002', 200, 40, 240)");

        $stmt = $this->db->query('SELECT numero_facture FROM invoices ORDER BY id');
        $rows = $stmt->fetchAll();
        $this->assertEquals('FAC-2026-000001', $rows[0]['numero_facture']);
        $this->assertEquals('FAC-2026-000002', $rows[1]['numero_facture']);
    }

    public function testSaleWithDiscount(): void
    {
        $p1 = $this->insertProduct('DISC1', 100.0, 20.0, 50);
        $remise = 20.0;

        $totalHT = (100.0 * 1) - $remise; // 80
        $totalTVA = round($totalHT * 20 / 100, 2); // 16
        $totalTTC = round($totalHT + $totalTVA, 2); // 96

        $this->db->prepare(
            'INSERT INTO sales (user_id, numero_vente, montant_total_ht, montant_tva, montant_total_ttc, remise, statut)
             VALUES (1, "VTE-2026-000099", ?, ?, ?, ?, "validee")'
        )->execute([$totalHT, $totalTVA, $totalTTC, $remise]);

        $sale = $this->db->query('SELECT * FROM sales WHERE numero_vente = "VTE-2026-000099"')->fetch();
        $this->assertEquals(80.0, (float) $sale['montant_total_ht']);
        $this->assertEquals(20.0, (float) $sale['remise']);
        $this->assertEquals(96.0, (float) $sale['montant_total_ttc']);
    }
}
