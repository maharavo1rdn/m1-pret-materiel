<?php

namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function tous(): array
    {
        $stmt = Database::connect()->query('SELECT * FROM prets ORDER BY date_sortie DESC');
        return $stmt->fetchAll();
    }
}
