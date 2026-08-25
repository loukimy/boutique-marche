<?php
declare(strict_types=1);

namespace Doukkane\Helpers;

class TaxCalculator
{
    public static function calculerLigne(float $prixHT, float $tauxTVA): array
    {
        $montantHT = round($prixHT, 2);
        $montantTVA = round($montantHT * $tauxTVA / 100, 2);
        $montantTTC = round($montantHT + $montantTVA, 2);

        return [
            'ht'  => $montantHT,
            'tva' => $montantTVA,
            'ttc' => $montantTTC,
        ];
    }

    public static function calculerTotaux(array $lignes, float $remise = 0): array
    {
        $totalHT  = 0;
        $totalTVA = 0;

        foreach ($lignes as $ligne) {
            $resultat = self::calculerLigne(
                (float) ($ligne['prix_unitaire_ht'] ?? 0),
                (float) ($ligne['taux_tva'] ?? 0)
            );
            $qte = (int) ($ligne['quantite'] ?? 1);
            $totalHT  += round($resultat['ht'] * $qte, 2);
            $totalTVA += round($resultat['tva'] * $qte, 2);
        }

        $totalHT = round($totalHT - $remise, 2);
        $totalTVA = round($totalHT * self::tauxDefaut() / 100, 2);
        $totalTTC = round($totalHT + $totalTVA, 2);

        return [
            'ht'       => $totalHT,
            'tva'      => $totalTVA,
            'ttc'      => $totalTTC,
            'remise'   => $remise,
        ];
    }

    public static function tauxDefaut(): float
    {
        try {
            return (float) \Doukkane\Core\Config::get('tva_defaut', '20');
        } catch (\Exception $e) {
            return 20.0;
        }
    }
}
