<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute(params: [':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public static function tous(string $recherche = ''): array
    {
        if (trim($recherche) == '' || trim($recherche) == null) {
            return Database::connect()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        }

        $stmt = Database::connect()->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
        $stmt->execute(params: ['q' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }
    public static function disponibles(): array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM equipements WHERE etat = :etat');
        $stmt->execute(params: ['etat' => "Disponible"]);
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connect()->prepare('SELECT * FROM equipements WHERE id = :id AND etat = :etat');
        $stmt->execute(params: [':id' => $id, ':etat' => "Disponible"]);
        return (bool) $stmt->fetchColumn();
    }

    public static function decompte(): array
    {
        $rows = Database::connect()->query('SELECT etat, COUNT(reference) AS nombre FROM equipements GROUP BY etat')->fetchAll();
        return array_column($rows, 'nombre', 'etat');
    }
}
