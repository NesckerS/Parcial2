<?php
/**
 * controllers/InscriptorController.php
 */
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../core/Sanitizer.php';
require_once __DIR__ . '/../models/InscriptorModel.php';
require_once __DIR__ . '/../models/PaisModel.php';
require_once __DIR__ . '/../models/AreaInteresModel.php';

class InscriptorController
{
    /** Muestra el formulario vacío */
    public static function mostrarFormulario(array $errores = [], array $datosPrevios = []): void
    {
        $paises = PaisModel::listarTodos();
        $areas  = AreaInteresModel::listarTodas();
        require __DIR__ . '/../views/formulario.php';
    }

    /** Procesa el POST del formulario */
    public static function guardar(): void
    {
        $crudo = [
            'identidad'     => $_POST['identidad'] ?? '',
            'nombre'        => $_POST['nombre'] ?? '',
            'apellido'      => $_POST['apellido'] ?? '',
            'edad'          => $_POST['edad'] ?? '',
            'sexo'          => $_POST['sexo'] ?? '',
            'id_pais'       => $_POST['id_pais'] ?? '',
            'correo'        => $_POST['correo'] ?? '',
            'celular'       => $_POST['celular'] ?? '',
            'observaciones' => $_POST['observaciones'] ?? '',
            'areas'         => $_POST['areas'] ?? [],
        ];

        // 1) Validación (lado de PHP)
        $errores = Validator::validarFormularioInscripcion($crudo);

        // 2) Sanitización / Data Cleaning
        $limpio = Sanitizer::sanitizarFormularioInscripcion($crudo);

        if (empty($errores) && InscriptorModel::existeDuplicado(
            $limpio['identidad'], $limpio['correo'], $limpio['celular']
        )) {
            $errores['general'] = 'Ya existe un inscrito con esa identidad, correo o celular.';
        }

        if (!empty($errores)) {
            self::mostrarFormulario($errores, $crudo);
            return;
        }

        InscriptorModel::crear($limpio);
        header('Location: index.php?page=reporte&ok=1');
        exit;
    }

    /** Muestra el reporte / listado con auditoría de integridad */
    public static function mostrarReporte(): void
    {
        require_once __DIR__ . '/../core/Auditor.php';
        $registros = InscriptorModel::reporteCompleto();
        require __DIR__ . '/../views/reporte.php';
    }
}