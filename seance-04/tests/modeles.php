<?php
declare(strict_types=1);

$tmpFile = sys_get_temp_dir() . '/m1_pret_test_' . uniqid() . '.sqlite';
define('DB_FILE', $tmpFile);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/autoload.php';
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

echo "\n";
echo $nbEchecs === 0
    ? "✅ Tous les tests passent.\n"
    : "❌ $nbEchecs échec(s).\n";

exit($nbEchecs > 0 ? 1 : 0);