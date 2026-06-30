<?php
/**
 * core/Validator.php
 * Parte IV - Validaciones (Programación Orientada a Objetos)
 * Clase con métodos estáticos para validar los datos del lado del servidor (PHP).
 */
class Validator
{
    /** Valida todos los campos del formulario de inscripción y devuelve un arreglo de errores */
    public static function validarFormularioInscripcion(array $datos): array
    {
        $errores = [];

        if (!self::requerido($datos['identidad'] ?? '')) {
            $errores['identidad'] = 'La identidad es obligatoria.';
        } elseif (!self::identidadValida($datos['identidad'])) {
            $errores['identidad'] = 'Formato de identidad no válido.';
        }

        if (!self::soloLetras($datos['nombre'] ?? '')) {
            $errores['nombre'] = 'El nombre es obligatorio y solo debe contener letras.';
        }

        if (!self::soloLetras($datos['apellido'] ?? '')) {
            $errores['apellido'] = 'El apellido es obligatorio y solo debe contener letras.';
        }

        if (!self::edadValida($datos['edad'] ?? '')) {
            $errores['edad'] = 'La edad debe ser un número entre 1 y 120.';
        }

        if (!in_array($datos['sexo'] ?? '', ['Masculino', 'Femenino', 'Otro'], true)) {
            $errores['sexo'] = 'Seleccione un sexo válido.';
        }

        if (!self::requerido($datos['id_pais'] ?? '') || !ctype_digit((string)$datos['id_pais'])) {
            $errores['id_pais'] = 'Seleccione un país de residencia.';
        }

        if (!self::correoValido($datos['correo'] ?? '')) {
            $errores['correo'] = 'Ingrese un correo electrónico válido.';
        }

        if (!self::celularValido($datos['celular'] ?? '')) {
            $errores['celular'] = 'Ingrese un número de celular válido (7 a 15 dígitos).';
        }

        if (empty($datos['areas']) || !is_array($datos['areas'])) {
            $errores['areas'] = 'Seleccione al menos un tema tecnológico de interés.';
        }

        if (!empty($datos['observaciones']) && mb_strlen($datos['observaciones']) > 500) {
            $errores['observaciones'] = 'Las observaciones no pueden superar los 500 caracteres.';
        }

        return $errores;
    }

    public static function requerido($valor): bool
    {
        return trim((string)$valor) !== '';
    }

    public static function soloLetras($valor): bool
    {
        $valor = trim((string)$valor);
        return $valor !== '' && preg_match('/^[\p{L}\sñÑ.\'-]+$/u', $valor) === 1;
    }

    public static function identidadValida($valor): bool
    {
        $valor = trim((string)$valor);
        return $valor !== '' && preg_match('/^[A-Za-z0-9\-]{4,20}$/', $valor) === 1;
    }

    public static function edadValida($valor): bool
    {
        return is_numeric($valor) && (int)$valor >= 1 && (int)$valor <= 120;
    }

    public static function correoValido($valor): bool
    {
        return filter_var(trim((string)$valor), FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function celularValido($valor): bool
    {
        $digitos = preg_replace('/\D+/', '', (string)$valor);
        return strlen($digitos) >= 7 && strlen($digitos) <= 15;
    }
}
