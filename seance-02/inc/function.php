<?php
require_once __DIR__ . '/db.php';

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

    $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour, remarques) VALUES (:emprunteur, :email, :equipement_id, :date_sortie, :date_retour, :remarques)');
    return $stmt->execute([
        'emprunteur' => $emprunteur,
        'email' => $email,
        'equipement_id' => $equipement_id,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques ?? null,
    ]);
}
