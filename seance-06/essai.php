<?php
require_once './app/autoload.php';

use App\Models\Equipement;
use App\Models\Pret;

$equipements = Equipement::tous();
$prets = Pret::tous();
print_r($equipements);