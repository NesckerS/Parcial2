<?php
/**
 * exportar_excel.php
 * Permite exportar los datos del reporte a un archivo abrible en Excel.
 * Se genera una tabla HTML con cabecera de tipo MIME de Excel: Excel
 * la reconoce y la abre como hoja de cálculo (.xls), sin dependencias externas.
 */
require_once __DIR__ . '/models/InscriptorModel.php';

$registros = InscriptorModel::reporteCompleto();

$nombreArchivo = 'inscriptores_itech_' . date('Y-m-d_His') . '.xls';

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
header('Pragma: no-cache');
header('Expires: 0');

// BOM para que Excel reconozca correctamente los acentos en UTF-8
echo "\xEF\xBB\xBF";
?>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Identidad</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Edad</th>
            <th>Sexo</th>
            <th>País</th>
            <th>Nacionalidad</th>
            <th>Correo</th>
            <th>Celular</th>
            <th>Temas de Interés</th>
            <th>Observaciones</th>
            <th>Fecha de Registro</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($registros as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['identidad']) ?></td>
            <td><?= htmlspecialchars($r['nombre']) ?></td>
            <td><?= htmlspecialchars($r['apellido']) ?></td>
            <td><?= htmlspecialchars($r['edad']) ?></td>
            <td><?= htmlspecialchars($r['sexo']) ?></td>
            <td><?= htmlspecialchars($r['nombre_pais']) ?></td>
            <td><?= htmlspecialchars($r['nacionalidad']) ?></td>
            <td><?= htmlspecialchars($r['correo']) ?></td>
            <td><?= htmlspecialchars($r['celular']) ?></td>
            <td><?= htmlspecialchars($r['temas'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['observaciones']) ?></td>
            <td><?= htmlspecialchars($r['fecha_registro']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>