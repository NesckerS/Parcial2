<?php
/** views/formulario.php
 *  Variables disponibles: $paises, $areas, $errores, $datosPrevios
 */
$errores = $errores ?? [];
$d = $datosPrevios ?? [];
function val($d, $campo) { return htmlspecialchars($d[$campo] ?? '', ENT_QUOTES, 'UTF-8'); }
function marcado($d, $campo, $valor) { return (($d[$campo] ?? '') === $valor) ? 'selected' : ''; }
$areasSeleccionadas = $d['areas'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>iTECH · Formulario de Inscripción</title>
<link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="page">

    <?php require __DIR__ . '/partials/header.php'; ?>

    <section class="greenhouse">
        <h2 class="greenhouse__title">Formulario de Inscripción</h2>
        <p class="greenhouse__subtitle">Completa tus datos para reservar tu cupo en el evento iTECH.</p>

        <?php if (!empty($errores['general'])): ?>
            <div class="alert alert--error">⚠ <?= htmlspecialchars($errores['general']) ?></div>
        <?php endif; ?>

        <form action="index.php?page=formulario" method="POST" novalidate>

            <div class="section-band">
                <svg viewBox="0 0 24 24"><path d="M12 2C7 6 4 10 4 14a8 8 0 0016 0c0-4-3-8-8-12z"/></svg>
                Datos Personales
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="identidad">Identidad (Documento) <span class="req">*</span></label>
                    <input type="text" id="identidad" name="identidad" value="<?= val($d,'identidad') ?>" required>
                    <?php if (!empty($errores['identidad'])): ?><span class="field-error"><?= htmlspecialchars($errores['identidad']) ?></span><?php endif; ?>
                </div>

                <div class="field">
                    <label for="edad">Edad <span class="req">*</span></label>
                    <input type="number" id="edad" name="edad" min="1" max="120" value="<?= val($d,'edad') ?>" required>
                    <?php if (!empty($errores['edad'])): ?><span class="field-error"><?= htmlspecialchars($errores['edad']) ?></span><?php endif; ?>
                </div>

                <div class="field">
                    <label for="nombre">Nombre <span class="req">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?= val($d,'nombre') ?>" required>
                    <?php if (!empty($errores['nombre'])): ?><span class="field-error"><?= htmlspecialchars($errores['nombre']) ?></span><?php endif; ?>
                </div>

                <div class="field">
                    <label for="apellido">Apellido <span class="req">*</span></label>
                    <input type="text" id="apellido" name="apellido" value="<?= val($d,'apellido') ?>" required>
                    <?php if (!empty($errores['apellido'])): ?><span class="field-error"><?= htmlspecialchars($errores['apellido']) ?></span><?php endif; ?>
                </div>

                <div class="field">
                    <label for="sexo">Sexo <span class="req">*</span></label>
                    <select id="sexo" name="sexo" required>
                        <option value="">Seleccione...</option>
                        <option value="Masculino" <?= marcado($d,'sexo','Masculino') ?>>Masculino</option>
                        <option value="Femenino" <?= marcado($d,'sexo','Femenino') ?>>Femenino</option>
                        <option value="Otro" <?= marcado($d,'sexo','Otro') ?>>Otro</option>
                    </select>
                    <?php if (!empty($errores['sexo'])): ?><span class="field-error"><?= htmlspecialchars($errores['sexo']) ?></span><?php endif; ?>
                </div>

                <div class="field">
                    <label for="id_pais">País de Residencia <span class="req">*</span></label>
                    <select id="id_pais" name="id_pais" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($paises as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= (string)($d['id_pais'] ?? '') === (string)$p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errores['id_pais'])): ?><span class="field-error"><?= htmlspecialchars($errores['id_pais']) ?></span><?php endif; ?>
                    <small style="color:var(--spk-leaf-dark)">La nacionalidad se asigna automáticamente según el país.</small>
                </div>
            </div>

            <div class="section-band">
                <svg viewBox="0 0 24 24"><path d="M3 11l18-8-8 18-2-7-8-3z"/></svg>
                Información de Contacto
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="correo">Correo Electrónico <span class="req">*</span></label>
                    <input type="email" id="correo" name="correo" value="<?= val($d,'correo') ?>" required>
                    <?php if (!empty($errores['correo'])): ?><span class="field-error"><?= htmlspecialchars($errores['correo']) ?></span><?php endif; ?>
                </div>

                <div class="field">
                    <label for="celular">Celular <span class="req">*</span></label>
                    <input type="tel" id="celular" name="celular" value="<?= val($d,'celular') ?>" required>
                    <?php if (!empty($errores['celular'])): ?><span class="field-error"><?= htmlspecialchars($errores['celular']) ?></span><?php endif; ?>
                </div>

                <div class="field field--full">
                    <label>Tema Tecnológico que le gustaría aprender <span class="req">*</span></label>
                    <div class="chip-group">
                        <?php foreach ($areas as $a): ?>
                            <label class="chip">
                                <input type="checkbox" name="areas[]" value="<?= $a['id'] ?>"
                                    <?= in_array($a['id'], $areasSeleccionadas) ? 'checked' : '' ?>>
                                <span>🌱 <?= htmlspecialchars($a['nombre']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($errores['areas'])): ?><span class="field-error"><?= htmlspecialchars($errores['areas']) ?></span><?php endif; ?>
                </div>

                <div class="field field--full">
                    <label for="observaciones">Observaciones o Consulta sobre el evento</label>
                    <textarea id="observaciones" name="observaciones"><?= val($d,'observaciones') ?></textarea>
                    <?php if (!empty($errores['observaciones'])): ?><span class="field-error"><?= htmlspecialchars($errores['observaciones']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">🌻 Enviar Inscripción</button>
            </div>
        </form>
    </section>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</div>
</body>
</html>