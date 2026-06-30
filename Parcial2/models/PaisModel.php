<?php
/**
 * models/PaisModel.php
 */
require_once __DIR__ . '/../config/Database.php';

class PaisModel
{
    public static function listarTodos(): array
    {
        return Database::select('SELECT id, nombre FROM paises ORDER BY nombre');
    }

    public static function buscarPorId(int $id): ?array
    {
        return Database::selectUno('SELECT * FROM paises WHERE id = ?', [$id]);
    }
}
