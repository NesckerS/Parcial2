<?php
/**
 * core/Sanitizer.php
 * Parte IV - Sanitización de Datos (Programación Orientada a Objetos)
 * Clase con métodos estáticos para limpiar/sanitizar los datos antes de guardarlos.
 * Incluye Data Cleaning: nombres y apellidos en formato Título (mayúscula inicial).
 */
class Sanitizer
{
    /** Sanitiza todos los campos del formulario de inscripción */
    public static function sanitizarFormularioInscripcion(array $datos): array
    {
        $areas = array_map('intval', $datos['areas'] ?? []);
        $areas = array_values(array_unique(array_filter($areas)));

        return [
            'identidad'     => self::limpiarTexto($datos['identidad'] ?? ''),
            'nombre'        => self::tituloCase($datos['nombre'] ?? ''),
            'apellido'      => self::tituloCase($datos['apellido'] ?? ''),
            'edad'          => (int) ($datos['edad'] ?? 0),
            'sexo'          => self::limpiarTexto($datos['sexo'] ?? ''),
            'id_pais'       => (int) ($datos['id_pais'] ?? 0),
            'correo'        => self::limpiarCorreo($datos['correo'] ?? ''),
            'celular'       => self::limpiarCelular($datos['celular'] ?? ''),
            'observaciones' => self::limpiarTexto($datos['observaciones'] ?? '', true),
            'areas'         => $areas,
        ];
    }

    /** Quita espacios extra y etiquetas/código peligroso de un texto */
    public static function limpiarTexto($valor, bool $permitirSaltos = false): string
    {
        $valor = (string) $valor;
        $valor = strip_tags($valor);
        $valor = trim($valor);
        $valor = $permitirSaltos
            ? preg_replace('/[ \t]+/', ' ', $valor)
            : preg_replace('/\s+/', ' ', $valor);
        return $valor;
    }

    /** Data Cleaning: convierte un texto a "Tipo Título" (cada palabra inicia en mayúscula) */
    public static function tituloCase($valor): string
    {
        $valor = self::limpiarTexto($valor);
        if ($valor === '') {
            return '';
        }
        $valor = mb_strtolower($valor, 'UTF-8');
        return mb_convert_case($valor, MB_CASE_TITLE, 'UTF-8');
    }

    public static function limpiarCorreo($valor): string
    {
        $valor = trim((string) $valor);
        return filter_var($valor, FILTER_SANITIZE_EMAIL);
    }

    /** Deja el celular solo con dígitos y, si existe, el signo + inicial */
    public static function limpiarCelular($valor): string
    {
        $valor = trim((string) $valor);
        $masMas = str_starts_with($valor, '+') ? '+' : '';
        $digitos = preg_replace('/\D+/', '', $valor);
        return $masMas . $digitos;
    }
}
