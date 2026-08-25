<?php
declare(strict_types=1);

namespace Doukkane\Core;

class Config
{
    private static ?array $settings = null;

    public static function get(string $key, ?string $default = null): ?string
    {
        $settings = self::load();
        return $settings[$key] ?? $default;
    }

    public static function getInt(string $key, int $default = 0): int
    {
        return (int) self::get($key, (string) $default);
    }

    public static function load(): array
    {
        if (self::$settings !== null) {
            return self::$settings;
        }

        $db = Database::getInstance()->getPdo();
        $stmt = $db->query('SELECT cle, valeur FROM settings');
        self::$settings = [];
        while ($row = $stmt->fetch()) {
            self::$settings[$row['cle']] = $row['valeur'];
        }
        return self::$settings;
    }

    public static function reload(): void
    {
        self::$settings = null;
        self::load();
    }
}
