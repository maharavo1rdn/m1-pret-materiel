<?php
define('RACINE', dirname(__DIR__));

if (!defined('DB_FILE')) {
    $env = getenv('DB_FILE');
    define(
        'DB_FILE',
        ($env !== false && $env !== '')
            ? $env
            : RACINE . '/data/pret.sqlite'
    );
}

if (!defined('DEBUG')) {
    define('DEBUG', true);
}

const NOM_APPLICATION = 'Prêt de matériel';
