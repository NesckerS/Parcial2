<?php
/** views/reporte.php
 *  Variable disponible: $registros
 */
$ok = isset($_GET['ok']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>iTECH · Reporte de Inscritos</title>
<link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="page">

    <?php require __DIR__ . '/partials/header.php'; ?>

    <section class="greenhouse">
        <h2 class="greenhouse__title">Reporte de Inscritos</h2>
        <p class="greenhouse__subtitle">Listado completo con auditoría de integridad de los datos.</p>

        <?php if ($ok): ?>
            <div class="alert alert--ok">✓ Inscripción registrada correctamente.</div>
        <?php endif; ?>

        <div class="toolbar">
            <span class="toolbar__count"><?= count($registros) ?> inscrito(s) registrado(s)</span>
            <a href="exportar_excell.php" class="btn btn--secondary">📥 Exportar a Excel</a>
        </div>

        <div class="table-wrap">
            <table class="report">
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
                        <th>Temas de interés</th>
                        <th>Observaciones</th>
                        <th>Fecha de registro</th>
                        <th>Integridad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $r): ?>
                        <?php $integro = Auditor::verificar($r); ?>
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
                            <td>
                                <?php if ($integro): ?>
                                    <span class="badge-leaf badge-leaf--ok" title="Hash y firma digital verificados">🍃 Validado</span>
                                <?php else: ?>
                                    <span class="badge-leaf badge-leaf--bad" title="El hash o la firma digital no coinciden">🥀 Vulnerado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($registros)): ?>
                        <tr><td colspan="14" style="text-align:center; padding: 24px;">Aún no hay inscritos.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</div>
</body>
</html>
