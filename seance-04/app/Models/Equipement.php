<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function rechercher(string $q): array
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

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connect()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute(params: [':id' => $id]);
        return $stmt->fetch();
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
        return count($stmt->fetchAll()) > 0;
    }

    public static function decompte(): array
    {
        $rows = Database::connect()->query('SELECT etat, COUNT(reference) AS nombre FROM equipements GROUP BY etat')->fetchAll();
        return array_column($rows, 'nombre', 'etat');
    }
    
    public static function prets(int $equipement_id): array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM prets WHERE equipement_id = :equipement_id ORDER BY date_sortie DESC');
        $stmt->execute(['equipement_id' => $equipement_id]);
        return $stmt->fetchAll();
    }
}
