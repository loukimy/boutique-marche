<?php
declare(strict_types=1);

namespace Doukkane\Tests\Unit;

use Doukkane\Helpers\TaxCalculator;
use PHPUnit\Framework\TestCase;

class TaxCalculatorTest extends TestCase
{
    public function testCalculerLigneStandard(): void
    {
        $result = TaxCalculator::calculerLigne(100.0, 20.0);
        $this->assertEquals(100.0, $result['ht']);
        $this->assertEquals(20.0, $result['tva']);
        $this->assertEquals(120.0, $result['ttc']);
    }

    public function testCalculerLigneTVAZero(): void
    {
        $result = TaxCalculator::calculerLigne(50.0, 0.0);
        $this->assertEquals(50.0, $result['ht']);
        $this->assertEquals(0.0, $result['tva']);
        $this->assertEquals(50.0, $result['ttc']);
    }

    public function testCalculerLigneTVA14(): void
    {
        $result = TaxCalculator::calculerLigne(200.0, 14.0);
        $this->assertEquals(200.0, $result['ht']);
        $this->assertEquals(28.0, $result['tva']);
        $this->assertEquals(228.0, $result['ttc']);
    }

    public function testCalculerLigneArrondi(): void
    {
        $result = TaxCalculator::calculerLigne(33.33, 20.0);
        $this->assertEquals(33.33, $result['ht']);
        $this->assertEquals(6.67, $result['tva']);
        $this->assertEquals(40.0, $result['ttc']);
    }

    public function testCalculerTotauxSansRemise(): void
    {
        $lignes = [
            ['prix_unitaire_ht' => 100, 'taux_tva' => 20, 'quantite' => 2],
            ['prix_unitaire_ht' => 50, 'taux_tva' => 20, 'quantite' => 1],
        ];
        $result = TaxCalculator::calculerTotaux($lignes);
        $this->assertEquals(250.0, $result['ht']);
        $this->assertEquals(0.0, $result['remise']);
        $this->assertEquals(250.0 + 50.0, $result['ttc']); // 300 TTC
    }

    public function testCalculerTotauxAvecRemise(): void
    {
        $lignes = [
            ['prix_unitaire_ht' => 100, 'taux_tva' => 20, 'quantite' => 1],
        ];
        $result = TaxCalculator::calculerTotaux($lignes, 10.0);
        $this->assertEquals(90.0, $result['ht']);
        $this->assertEquals(10.0, $result['remise']);
        $this->assertEquals(108.0, $result['ttc']);
    }

    public function testCalculerTotauxVide(): void
    {
        $result = TaxCalculator::calculerTotaux([]);
        $this->assertEquals(0.0, $result['ht']);
        $this->assertEquals(0.0, $result['tva']);
        $this->assertEquals(0.0, $result['ttc']);
    }
}
