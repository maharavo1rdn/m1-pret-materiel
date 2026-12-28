<?php
require_once __DIR__ . '/../src/db.php';

$pdo = connecter();

function getAllEquipements(): array
{
    global $pdo;

    return $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}

function getAllEquipementsByStatus(array $statuses): array
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE etat IN (' . implode(',', array_fill(0, count($statuses), '?')) . ')');
    $stmt->execute($statuses);
    return $stmt->fetchAll();
}

function searchEquipements(string $q): array
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT * FROM equipements
            WHERE designation LIKE :q
        ORDER BY reference"
    );
    $stmt->execute(['q' => '%' . $q . '%']);
    return $stmt->fetchAll();
}

function getAllPretsByEquipementId(int $equipement_id): array
{
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :equipement_id ORDER BY date_sortie DESC');
    $stmt->execute(['equipement_id' => $equipement_id]);
    return $stmt->fetchAll();
}
function getPretEnCoursByEquipementId(int $equipement_id): ?array
{
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :equipement_id AND date_retour_effective IS NULL ORDER BY date_sortie DESC LIMIT 1');
    $stmt->execute(['equipement_id' => $equipement_id]);
    $pret = $stmt->fetch();

    return $pret ?: null;
}
function getEquipementById(int $id): ?array
{
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();

    return $equipement ?: null;
}
function addPret(string $emprunteur, string $email, int $equipement_id, string $date_sortie, string $date_retour, ?string $remarques): bool
{
    global $pdo;
    try {
        $pdo->beginTransaction();
        $stmtUpdate = $pdo->prepare(
            'UPDATE equipements SET etat = :etat WHERE id = :id AND etat = :dispo'
        );
        $stmtUpdate->execute([
            ':etat'  => 'Prêté',
            ':id'    => $equipement_id,
            ':dispo' => 'Disponible',
        ]);
        if ($stmtUpdate->rowCount() === 0) {
            $pdo->rollBack();
            return false;
        }
        $stmtInsert = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (:emprunteur, :email, :equipement_id, :date_sortie, :date_retour, :remarques)');
        $stmtInsert->execute([
            'emprunteur' => $emprunteur,
            'email' => $email,
            'equipement_id' => $equipement_id,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques ?? null,
        ]);
        $pdo->commit();
        return true;
    } catch (\Throwable $th) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        };
        throw new Exception("Erreur lors de l'ajout du prêt : " . $th->getMessage(), 0, $th);
    }
}
function retournerPret(int $equipement_id, string $date_retour_effective): bool
{
    global $pdo;
    $pret = getPretEnCoursByEquipementId($equipement_id);
    $pret_id = $pret['id'] ?? null;
    if ($pret_id == null)
        throw new Exception("Erreur lors du retour du prêt");

    try {
        $pdo->beginTransaction();
        $stmtUpdatePret = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = :date_retour WHERE id = :id AND date_retour_effective IS NULL'
        );
        $stmtUpdatePret->execute([
            ':date_retour' => $date_retour_effective,
            ':id'          => $pret_id,
        ]);
        if ($stmtUpdatePret->rowCount() === 0) {
            $pdo->rollBack();
            return false;
        }
        $stmtUpdateEquipement = $pdo->prepare(
            'UPDATE equipements SET etat = :etat WHERE id = :id'
        );
        $stmtUpdateEquipement->execute([
            ':etat' => 'Disponible',
            ':id'   => $equipement_id,
        ]);
        if ($stmtUpdateEquipement->rowCount() === 0) {
            $pdo->rollBack();
            return false;
        }
        $pdo->commit();
        return true;
    } catch (\Throwable $th) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        };
        throw new Exception("Erreur lors du retour du prêt : " . $th->getMessage(), 0, $th);
    }
}
