<?php
/**
 * index.php
 * Front controller: enruta las peticiones hacia el controlador correcto.
 */
require_once __DIR__ . '/controllers/InscriptorController.php';

$pagina = $_GET['page'] ?? 'formulario';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pagina === 'formulario') {
    InscriptorController::guardar();
    exit;
}

switch ($pagina) {
    case 'reporte':
        InscriptorController::mostrarReporte();
        break;

    case 'formulario':
    default:
        InscriptorController::mostrarFormulario();
        break;
}