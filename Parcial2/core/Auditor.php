<?php
/**
 * core/Auditor.php
 * Validación y Auditoría de Integridad.
 * Genera un hash (huella digital) de los campos sensibles (Nombre, Identificación,
 * Correo, Teléfono, Sexo) y lo firma digitalmente con OpenSSL (clave privada RSA).
 * Luego permite verificar si un registro fue corrompido/vulnerado, comparando el
 * hash almacenado contra el hash recalculado y validando la firma digital.
 */
class Auditor
{
    private const CARPETA_LLAVES   = __DIR__ . '/../config/keys';
    private const LLAVE_PRIVADA    = self::CARPETA_LLAVES . '/private.pem';
    private const LLAVE_PUBLICA    = self::CARPETA_LLAVES . '/public.pem';

    /** Concatena los campos auditables en un orden fijo (Nombre, Identificación, Correo, Teléfono, Sexo) */
    private static function camposAuditables(array $datos): string
    {
        return implode('|', [
            $datos['nombre']    ?? '',
            $datos['identidad'] ?? '',
            $datos['correo']    ?? '',
            $datos['celular']   ?? '',
            $datos['sexo']      ?? '',
        ]);
    }

    /** Genera el hash SHA-256 de los campos auditables de un registro */
    public static function generarHash(array $datos): string
    {
        return hash('sha256', self::camposAuditables($datos));
    }

    /** Firma digitalmente el hash usando la llave privada RSA (OpenSSL) */
    public static function firmar(string $hash): string
    {
        self::asegurarLlaves();
        $llavePrivada = openssl_pkey_get_private(file_get_contents(self::LLAVE_PRIVADA));

        $firma = '';
        openssl_sign($hash, $firma, $llavePrivada, OPENSSL_ALGO_SHA256);

        return base64_encode($firma);
    }

    /**
     * Verifica la integridad de un registro ya almacenado:
     * 1) Recalcula el hash a partir de los datos actuales en BD.
     * 2) Compara contra el hash guardado al momento del registro.
     * 3) Valida que la firma digital corresponda a ese hash (con la llave pública).
     * Devuelve true (insignia verde) si todo coincide, false (insignia roja) si no.
     */
    public static function verificar(array $registro): bool
    {
        $hashRecalculado = self::generarHash([
            'nombre'    => $registro['nombre']    ?? '',
            'identidad' => $registro['identidad'] ?? '',
            'correo'    => $registro['correo']    ?? '',
            'celular'   => $registro['celular']   ?? '',
            'sexo'      => $registro['sexo']      ?? '',
        ]);

        if (!hash_equals($registro['hash_integridad'] ?? '', $hashRecalculado)) {
            return false;
        }

        self::asegurarLlaves();
        $llavePublica = openssl_pkey_get_public(file_get_contents(self::LLAVE_PUBLICA));
        $firma = base64_decode($registro['firma_digital'] ?? '', true);

        if ($firma === false) {
            return false;
        }

        $resultado = openssl_verify($hashRecalculado, $firma, $llavePublica, OPENSSL_ALGO_SHA256);
        return $resultado === 1;
    }

    /** Crea el par de llaves RSA (pública/privada) la primera vez que se necesiten */
    private static function asegurarLlaves(): void
    {
        if (is_file(self::LLAVE_PRIVADA) && is_file(self::LLAVE_PUBLICA)) {
            return;
        }

        if (!is_dir(self::CARPETA_LLAVES)) {
            mkdir(self::CARPETA_LLAVES, 0755, true);
        }

        $recurso = openssl_pkey_new([
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);

        openssl_pkey_export($recurso, $llavePrivadaPem);
        $detalles = openssl_pkey_get_details($recurso);

        file_put_contents(self::LLAVE_PRIVADA, $llavePrivadaPem);
        file_put_contents(self::LLAVE_PUBLICA, $detalles['key']);
    }
}
