<?php
/**
 * models/InscriptorModel.php
 */
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Auditor.php';

class InscriptorModel
{
    /**
     * Inserta un inscriptor junto con sus temas de interés (transacción)
     * y genera el hash + firma digital de integridad.
     */
    public static function crear(array $datos): int
    {
        $pdo = Database::getConexion();
        $pdo->beginTransaction();

        try {
            $hash  = Auditor::generarHash($datos);
            $firma = Auditor::firmar($hash);

            // La nacionalidad se asigna automáticamente según el país de residencia
            $idPais = (int) $datos['id_pais'];

            $sql = 'INSERT INTO inscriptores
                        (identidad, nombre, apellido, edad, sexo, pais_residencia_id, nacionalidad_id,
                         correo, celular, observaciones, hash_integridad, firma_digital)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

            $idInscriptor = Database::insert($sql, [
                $datos['identidad'],
                $datos['nombre'],
                $datos['apellido'],
                $datos['edad'],
                $datos['sexo'],
                $idPais,
                $idPais,
                $datos['correo'],
                $datos['celular'],
                $datos['observaciones'],
                $hash,
                $firma,
            ]);

            $stmtTema = $pdo->prepare(
                'INSERT INTO inscriptor_temas (inscriptor_id, area_interes_id) VALUES (?, ?)'
            );
            foreach ($datos['areas'] as $idArea) {
                $stmtTema->execute([$idInscriptor, $idArea]);
            }

            $pdo->commit();
            return $idInscriptor;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Reporte completo: inscriptor + país + temas de interés separados por comas */
    public static function reporteCompleto(): array
    {
        $sql = "SELECT
                    i.id, i.identidad, i.nombre, i.apellido, i.edad, i.sexo,
                    i.correo, i.celular, i.observaciones, i.fecha_registro,
                    i.hash_integridad, i.firma_digital,
                    p.nombre AS nombre_pais,
                    n.nombre AS nacionalidad,
                    GROUP_CONCAT(a.nombre ORDER BY a.nombre SEPARATOR ', ') AS temas
                FROM inscriptores i
                JOIN paises p ON p.id = i.pais_residencia_id
                JOIN paises n ON n.id = i.nacionalidad_id
                LEFT JOIN inscriptor_temas it ON it.inscriptor_id = i.id
                LEFT JOIN areas_interes a ON a.id = it.area_interes_id
                GROUP BY i.id
                ORDER BY i.fecha_registro DESC";

        return Database::select($sql);
    }

    /** Verifica si ya existe identidad, correo o celular registrado */
    public static function existeDuplicado(string $identidad, string $correo, string $celular): bool
    {
        $fila = Database::selectUno(
            'SELECT id FROM inscriptores WHERE identidad = ? OR correo = ? OR celular = ? LIMIT 1',
            [$identidad, $correo, $celular]
        );
        return $fila !== null;
    }
}
