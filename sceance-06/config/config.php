<?php
const RACINE = __DIR__ . '/..';
if (!defined('DB_FILE')) {
    $dbFile = getenv('DB_FILE');
    define('DB_FILE', $dbFile !== false && $dbFile !== '' ? $dbFile : RACINE . '/data/pret.sqlite');
}
const NOM_APPLICATION = 'Prêt de matériel';
