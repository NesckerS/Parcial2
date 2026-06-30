<?php
/**
 * models/AreaInteresModel.php
 */
require_once __DIR__ . '/../config/Database.php';

class AreaInteresModel
{
    public static function listarTodas(): array
    {
        return Database::select('SELECT id, nombre FROM areas_interes ORDER BY nombre');
    }
}
