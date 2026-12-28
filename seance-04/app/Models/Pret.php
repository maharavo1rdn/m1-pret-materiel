<?php

namespace App\Models;

use App\Core\Database;
use Exception;

class Pret
{
    public static function tous(): array
    {
        $stmt = Database::connect()->query('SELECT * FROM prets ORDER BY date_sortie DESC');
        return $stmt->fetchAll();
    }
    public static function enCoursParEquipement(int $equipement_id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM prets WHERE equipement_id = :equipement_id AND date_retour_effective IS NULL ORDER BY date_sortie DESC LIMIT 1');
        $stmt->execute(['equipement_id' => $equipement_id]);
        $pret = $stmt->fetch();
        return $pret ?: null;
    }
    public static function ajouter(string $emprunteur, string $email, int $equipement_id, string $date_sortie, string $date_retour, ?string $remarques): bool
    {
        try {
            Database::connect()->beginTransaction();
            $stmtUpdate = Database::connect()->prepare(
                'UPDATE equipements SET etat = :etat WHERE id = :id AND etat = :dispo'
            );
            $stmtUpdate->execute([
                ':etat'  => 'Prêté',
                ':id'    => $equipement_id,
                ':dispo' => 'Disponible',
            ]);
            if ($stmtUpdate->rowCount() === 0) {
                Database::connect()->rollBack();
                return false;
            }
            $stmtInsert = Database::connect()->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (:emprunteur, :email, :equipement_id, :date_sortie, :date_retour, :remarques)');
            $stmtInsert->execute([
                'emprunteur' => $emprunteur,
                'email' => $email,
                'equipement_id' => $equipement_id,
                'date_sortie' => $date_sortie,
                'date_retour' => $date_retour,
                'remarques' => $remarques ?? null,
            ]);
            Database::connect()->commit();
            return true;
        } catch (\Throwable $th) {
            if (Database::connect()->inTransaction()) {
                Database::connect()->rollBack();
            };
            throw new Exception("Erreur lors de l'ajout du prêt : " . $th->getMessage(), 0, $th);
        }
    }
    public static function retourner(int $equipement_id, string $date_retour_effective): bool
    {
        $pret = self::enCoursParEquipement($equipement_id);
        $pret_id = $pret['id'] ?? null;
        if ($pret_id == null)
            throw new Exception("Erreur lors du retour du prêt");

        try {
            Database::connect()->beginTransaction();
            $stmtUpdatePret = Database::connect()->prepare(
                'UPDATE prets SET date_retour_effective = :date_retour WHERE id = :id AND date_retour_effective IS NULL'
            );
            $stmtUpdatePret->execute([
                ':date_retour' => $date_retour_effective,
                ':id'          => $pret_id,
            ]);
            if ($stmtUpdatePret->rowCount() === 0) {
                Database::connect()->rollBack();
                return false;
            }
            $stmtUpdateEquipement = Database::connect()->prepare(
                'UPDATE equipements SET etat = :etat WHERE id = :id'
            );
            $stmtUpdateEquipement->execute([
                ':etat' => 'Disponible',
                ':id'   => $equipement_id,
            ]);
            if ($stmtUpdateEquipement->rowCount() === 0) {
                Database::connect()->rollBack();
                return false;
            }
            Database::connect()->commit();
            return true;
        } catch (\Throwable $th) {
            if (Database::connect()->inTransaction()) {
                Database::connect()->rollBack();
            };
            throw new Exception("Erreur lors du retour du prêt : " . $th->getMessage(), 0, $th);
        }
    }
    public static function prets(int $equipement_id): array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM prets WHERE equipement_id = :equipement_id ORDER BY date_sortie DESC');
        $stmt->execute(['equipement_id' => $equipement_id]);
        return $stmt->fetchAll();
    }
}
