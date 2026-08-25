<?php
declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config/autoload.php';

// Disable actual DB connections for unit tests
// Tests that need DB will use a SQLite in-memory database
