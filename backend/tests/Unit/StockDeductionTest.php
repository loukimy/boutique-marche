<?php
declare(strict_types=1);

namespace Doukkane\Tests\Unit;

use PHPUnit\Framework\TestCase;

class StockDeductionTest extends TestCase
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
            quantite_stock INTEGER NOT NULL DEFAULT 0,
            seuil_alerte INTEGER NOT NULL DEFAULT 5,
            actif INTEGER NOT NULL DEFAULT 1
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
    }

    private function insertProduct(string $ref, int $stock): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (designation, reference, prix_vente, quantite_stock) VALUES (?, ?, 100, ?)'
        );
        $stmt->execute([$ref, $ref, $stock]);
        return (int) $this->db->lastInsertId();
    }

    public function testDeductionReducesStock(): void
    {
        $pid = $this->insertProduct('ART001', 50);

        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')
                 ->execute([10, $pid]);

        $stmt = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $stmt->execute([$pid]);
        $this->assertEquals(40, (int) $stmt->fetchColumn());
    }

    public function testStockMovementRecorded(): void
    {
        $pid = $this->insertProduct('ART002', 30);

        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')
                 ->execute([5, $pid]);

        $stmt = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $stmt->execute([$pid]);
        $newStock = (int) $stmt->fetchColumn();

        $this->db->prepare(
            'INSERT INTO stock_movements (product_id, type_mouvement, quantite, quantite_resultante, user_id, reference_liee)
             VALUES (?, "sortie", ?, ?, 1, ?)'
        )->execute([$pid, 5, $newStock, 'VTE-2026-000001']);

        $countStmt = $this->db->query('SELECT COUNT(*) FROM stock_movements');
        $this->assertEquals(1, (int) $countStmt->fetchColumn());

        $row = $this->db->query('SELECT * FROM stock_movements LIMIT 1')->fetch();
        $this->assertEquals('sortie', $row['type_mouvement']);
        $this->assertEquals(5, (int) $row['quantite']);
        $this->assertEquals(25, (int) $row['quantite_resultante']);
    }

    public function testDeductionToZero(): void
    {
        $pid = $this->insertProduct('ART003', 5);

        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')
                 ->execute([5, $pid]);

        $stmt = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $stmt->execute([$pid]);
        $this->assertEquals(0, (int) $stmt->fetchColumn());
    }

    public function testMultipleProductDeduction(): void
    {
        $p1 = $this->insertProduct('ART004', 20);
        $p2 = $this->insertProduct('ART005', 15);

        $this->db->beginTransaction();
        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')->execute([3, $p1]);
        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')->execute([7, $p2]);
        $this->db->commit();

        $s1 = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $s1->execute([$p1]);
        $this->assertEquals(17, (int) $s1->fetchColumn());

        $s2 = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $s2->execute([$p2]);
        $this->assertEquals(8, (int) $s2->fetchColumn());
    }

    public function testTransactionRollbackRestoresStock(): void
    {
        $pid = $this->insertProduct('ART006', 10);

        $this->db->beginTransaction();
        $this->db->prepare('UPDATE products SET quantite_stock = quantite_stock - ? WHERE id = ?')->execute([5, $pid]);
        $this->db->rollBack();

        $stmt = $this->db->prepare('SELECT quantite_stock FROM products WHERE id = ?');
        $stmt->execute([$pid]);
        $this->assertEquals(10, (int) $stmt->fetchColumn());
    }
}
