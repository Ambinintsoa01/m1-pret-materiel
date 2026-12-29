<?php
use App\Core\Database;

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::construct();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
