<?php
/**
 * config/Database.php
 * Clase de Conexión a la base de datos, con funciones de apoyo
 * (select, selectUno, insert, ejecutar) para usar en los modelos.
 */
class Database
{
    private static ?PDO $conexion = null;

    // Ajusta estos datos según tu entorno de phpMyAdmin / MySQL
    private const HOST   = '127.0.0.1';
    private const PUERTO = '3306';
    private const BD     = 'parcial_itech';
    private const USUARIO = 'root';
    private const CLAVE   = '';

    /** Devuelve siempre la misma instancia de conexión (patrón singleton) */
    public static function getConexion(): PDO
    {
        if (self::$conexion === null) {
            $dsn = 'mysql:host=' . self::HOST . ';port=' . self::PUERTO .
                   ';dbname=' . self::BD . ';charset=utf8mb4';

            try {
                self::$conexion = new PDO($dsn, self::USUARIO, self::CLAVE, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                die('Error de conexión a la base de datos: ' . htmlspecialchars($e->getMessage()));
            }
        }
        return self::$conexion;
    }

    /** Ejecuta un SELECT y devuelve todas las filas */
    public static function select(string $sql, array $parametros = []): array
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    /** Ejecuta un SELECT y devuelve solo la primera fila (o null) */
    public static function selectUno(string $sql, array $parametros = []): ?array
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($parametros);
        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Ejecuta un INSERT y devuelve el id autogenerado */
    public static function insert(string $sql, array $parametros = []): int
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($parametros);
        return (int) self::getConexion()->lastInsertId();
    }

    /** Ejecuta cualquier sentencia (UPDATE / DELETE) y devuelve filas afectadas */
    public static function ejecutar(string $sql, array $parametros = []): int
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->rowCount();
    }
}
