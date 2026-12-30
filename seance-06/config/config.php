<?php
define('RACINE', dirname(path: __DIR__));

if (!defined('DB_FILE'))
    define('DB_FILE', RACINE . '/data/pret.sqlite');
const DEBUG =  true;

const NOM_APPLICATION = 'Prêt de matériel';
