<?php

declare(strict_types=1);

namespace App\Models;

use Core\Database;
use Core\Model;

final class Categorie extends Model
{
    protected static string $table = 'categorie';

    /** Catégories par défaut + celles de l'utilisateur. */
    public static function ForUser(int $userId): array
    {
        $req = Database::connection()->prepare(
            'SELECT * FROM categorie WHERE id_utilisateur IS NULL OR id_utilisateur = ? ORDER BY type, nom'
        );
        $req->execute([$userId]);

        return $req->fetchAll(\PDO::FETCH_ASSOC);
    }
}