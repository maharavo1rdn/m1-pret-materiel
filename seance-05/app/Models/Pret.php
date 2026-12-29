<?php

namespace App\Models;

use App\Core\Database;
use DateTime;
use Exception;
use DateTimeImmutable;

class Pret
{
    public static function tous(): array
    {
        $stmt = Database::connect()->query('SELECT * FROM prets ORDER BY date_sortie DESC');
        return $stmt->fetchAll();
    }
    public static function deEquipement(int $equipement_id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM prets WHERE equipement_id = :equipement_id AND date_retour_effective IS NULL ORDER BY date_sortie DESC LIMIT 1');
        $stmt->execute(['equipement_id' => $equipement_id]);
        $pret = $stmt->fetch();
        return $pret ?: null;
    }
    public static function valider(array $valeurs): array
    {
        $errors = [];

        $emprunteur  = trim((string) ($valeurs['emprunteur']  ?? ''));
        $email       = trim((string) ($valeurs['email']       ?? ''));
        $equipement  = (int)         ($valeurs['equipement']  ?? 0);
        $date_sortie = (string)      ($valeurs['date_sortie'] ?? '');
        $date_retour = (string)      ($valeurs['date_retour'] ?? '');

        if ($emprunteur === '') {
            $errors[] = "Le nom de l'emprunteur est requis.";
        }

        if ($email === '') {
            $errors[] = "L'email de l'emprunteur est requis.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'email n'est pas valide.";
        }

        if ($date_sortie === '') {
            $errors[] = "La date de sortie est requise.";
        }
        if ($date_retour === '') {
            $errors[] = "La date de retour est requise.";
        }

        if ($date_sortie !== '' && $date_retour !== '') {
            $dSortie = DateTime::createFromFormat('Y-m-d', $date_sortie);
            $dRetour = DateTime::createFromFormat('Y-m-d', $date_retour);
            if (!$dSortie || !$dRetour) {
                $errors[] = "Le format des dates est invalide.";
            } elseif ($dRetour < $dSortie) {
                $errors[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
            }
        }

        if ($equipement <= 0) {
            $errors[] = "L'équipement est invalide.";
        } else {
            $e = Equipement::trouver($equipement);
            if ($e === null) {
                $errors[] = "L'équipement n'existe pas.";
            } elseif (!Equipement::estDisponible($e['id'])) {
                $errors[] = "L'équipement n'est pas disponible.";
            }
        }

        return $errors;
    }
    public static function validerRetour(string $date_effective, array $pret): array
    {
        $errors = [];

        if ($date_effective === '') {
            $errors[] = "La date de retour est requise.";
            return $errors;
        }

        $d = DateTime::createFromFormat('Y-m-d', $date_effective);
        $ds = DateTime::createFromFormat('Y-m-d', $pret['date_sortie']);
        if (!$d) {
            $errors[] = "Le format de la date est invalide.";
        } elseif ($date_effective < $pret['date_sortie']) {
            $errors[] = "La date de retour ne peut pas être antérieure à la sortie.";
        } elseif ($d->diff($ds)->days > 14) {
            $errors[] = "Un prêt ne peut pas dépasser 14 jours.";
        }

        return $errors;
    }
    public static function enregistrer(array $valeurs): bool
    {
        $emprunteur  = (string) $valeurs['emprunteur'];
        $email       = (string) $valeurs['email'];
        $equipement  = (int)    $valeurs['equipement'];
        $date_sortie = (string) $valeurs['date_sortie'];
        $date_retour = (string) $valeurs['date_retour'];
        $remarques   = $valeurs['remarques'] ?? null;
        try {
            Database::connect()->beginTransaction();
            $stmtUpdate = Database::connect()->prepare(
                'UPDATE equipements SET etat = :etat WHERE id = :id AND etat = :dispo'
            );
            $stmtUpdate->execute([
                ':etat'  => 'Prêté',
                ':id'    => $equipement,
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
                'equipement_id' => $equipement,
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
    public static function rendre(int $equipement_id, string $date_retour_effective): bool
    {
        $pret = self::deEquipement($equipement_id);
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

    public static function enRetard(): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT p.*, e.reference, e.designation
         FROM prets p
         INNER JOIN equipements e ON e.id = p.equipement_id
         WHERE DATE(p.date_retour_prevue) < :now
           AND p.date_retour_effective IS NULL
         ORDER BY p.date_retour_prevue ASC'
        );
        $stmt->execute([':now' => (new DateTimeImmutable())->format('Y-m-d')]);
        return $stmt->fetchAll();
    }
}
