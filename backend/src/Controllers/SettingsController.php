<?php
declare(strict_types=1);

namespace Doukkane\Controllers;

use Doukkane\Core\Config;
use Doukkane\Core\Database;
use Doukkane\Core\Request;
use Doukkane\Core\Response;

class SettingsController
{
    public function index(Request $request): void
    {
        $settings = Config::load();
        Response::success($settings);
    }

    public function update(Request $request): void
    {
        $data = $request->body();
        $db   = Database::getInstance()->getPdo();

        $allowed = [
            'boutique_nom', 'boutique_adresse', 'boutique_telephone', 'boutique_email',
            'boutique_ice', 'devise', 'tva_defaut', 'format_vente', 'format_facture',
            'prochain_numero_vente', 'prochain_numero_facture',
            'session_duree_minutes', 'max_tentatives', 'duree_verrouillage_minutes',
        ];

        $updated = 0;
        $stmt = $db->prepare('UPDATE settings SET valeur = ? WHERE cle = ?');

        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $stmt->execute([(string) $data[$key], $key]);
                $updated++;
            }
        }

        Config::reload();

        Response::success(['updated' => $updated]);
    }
}
