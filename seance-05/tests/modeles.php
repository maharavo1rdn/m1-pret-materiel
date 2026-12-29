<?php

declare(strict_types=1);

$tmpFile = sys_get_temp_dir() . '/m1_pret_test_' . uniqid() . '.sqlite';
define('DB_FILE', $tmpFile);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$pdo = Database::connect();
$pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

register_shutdown_function(function () use ($tmpFile): void {
    if (is_file($tmpFile)) {
        @unlink($tmpFile);
    }
});

$nbEchecs = 0;

function verifier(bool $condition, string $message): void
{
    global $nbEchecs;
    if ($condition) {
        echo "OK      $message\n";
    } else {
        $nbEchecs++;
        echo "ÉCHEC   $message\n";
    }
}

verifier(count(Equipement::tous()) === 4, "tous() retourne les 4 équipements du schéma");

verifier(
    count(Equipement::tous('Vidéoprojecteur')) === 1,
    "tous('Vidéoprojecteur') retourne 1 équipement"
);

verifier(
    count(Equipement::tous("' OR '1'='1")) === 0,
    "tous(' OR '1'='1) retourne 0 équipement"
);

$eqId = 1;
verifier(
    Equipement::trouver($eqId) !== null,
    "trouver(1) retourne l'équipement VP-001"
);
verifier(
    Equipement::trouver(999999) === null,
    "trouver(999999) retourne null"
);

verifier(
    count(Equipement::disponibles()) === 2,
    "disponibles() retourne 2 équipements (VP-001, RP-003)"
);

$errors = Pret::valider([
    'emprunteur'  => 'Jean Dupont',
    'email'       => 'jean@example.com',
    'equipement'  => $eqId,
    'date_sortie' => '2026-12-10',
    'date_retour' => '2026-12-15',
]);
verifier($errors === [], "valider() accepte un cas valide");

$errors = Pret::valider([
    'emprunteur'  => 'Jean Dupont',
    'email'       => 'pas-un-email',
    'equipement'  => $eqId,
    'date_sortie' => '2026-12-10',
    'date_retour' => '2026-12-15',
]);
verifier(
    count($errors) === 1 && str_contains(strtolower($errors[0]), 'email'),
    "valider() rejette un email invalide"
);

$errors = Pret::valider([
    'emprunteur'  => 'Jean Dupont',
    'email'       => 'jean@example.com',
    'equipement'  => 2,
    'date_sortie' => '2026-12-10',
    'date_retour' => '2026-12-15',
]);
verifier(
    count($errors) === 1 && str_contains(strtolower($errors[0]), 'disponible'),
    "valider() rejette un équipement déjà prêté (PC-014)"
);

$errors = Pret::validerRetour('2027-01-15', ['date_sortie' => '2026-12-01']);
verifier(
    count($errors) === 1,
    "validerRetour() échec date retour > 14 jours"
);

$ok = Pret::enregistrer([
    'emprunteur'  => 'Jean Dupont',
    'email'       => 'jean@example.com',
    'equipement'  => $eqId,
    'date_sortie' => '2026-12-10',
    'date_retour' => '2026-12-15',
    'remarques'   => null,
]);
verifier($ok === true, "enregistrer() réussit sur VP-001 disponible");
verifier(
    Equipement::trouver($eqId)['etat'] === 'Prêté',
    "enregistrer() passe l'équipement à 'Prêté'"
);

$ok = Pret::rendre($eqId, '2026-12-14');
verifier($ok === true, "rendre() réussit sur le prêt en cours de VP-001");
verifier(
    Equipement::trouver($eqId)['etat'] === 'Disponible',
    "rendre() remet l'équipement à 'Disponible'"
);

echo "\n";
echo $nbEchecs === 0
    ? "✅ Tous les tests passent.\n"
    : "❌ $nbEchecs échec(s).\n";

exit($nbEchecs > 0 ? 1 : 0);
