<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth.php';
requerir_login('../login.php');

$errores = $_SESSION['errores_estudiante'] ?? [];
$datos = $_SESSION['datos_estudiante'] ?? [];
$exito = $_SESSION['exito_estudiante'] ?? null;
unset($_SESSION['errores_estudiante'], $_SESSION['datos_estudiante'], $_SESSION['exito_estudiante']);

$carreras = [
    'Ingeniería de Sistemas de Información',
    'Administración Turística y Hotelera',
    'Contabilidad',
    'Derecho',
    'Técnico Superior en Diseño Gráfico',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar estudiante | Sistema de estudiantes</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="dashboard">
    <?php require __DIR__ . '/../includes/menu.php'; ?>

    <main class="contenido-principal">
        <header class="topbar topbar-con-accion">
            <div>
                <p class="eyebrow">Estudiantes</p>
                <h1>Registrar estudiante</h1>
                <p class="texto-secundario">Completa los datos académicos y de contacto.</p>
            </div>
            <a class="btn btn-secundario" href="listar.php">Ver listado</a>
        </header>

        <section class="formulario-container">
            <?php if ($exito): ?>
                <div class="mensaje mensaje-exito" role="status"><?= e($exito) ?></div>
            <?php endif; ?>

            <?php if ($errores): ?>
                <div class="mensaje mensaje-error" role="alert">
                    <strong>No se pudo guardar el registro.</strong>
                    <ul><?php foreach ($errores as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form action="guardar.php" method="post" class="formulario-grid">
                <input type="hidden" name="csrf_token" value="<?= e(token_csrf()) ?>">

                <div class="campo">
                    <label for="carnet">Carnet</label>
                    <input id="carnet" type="text" name="carnet" maxlength="20" value="<?= e($datos['carnet'] ?? '') ?>" required>
                </div>

                <div class="campo">
                    <label for="nombres">Nombres</label>
                    <input id="nombres" type="text" name="nombres" maxlength="100" value="<?= e($datos['nombres'] ?? '') ?>" required>
                </div>

                <div class="campo">
                    <label for="apellidos">Apellidos</label>
                    <input id="apellidos" type="text" name="apellidos" maxlength="100" value="<?= e($datos['apellidos'] ?? '') ?>" required>
                </div>

                <div class="campo">
                    <label for="carrera">Carrera</label>
                    <select name="carrera" id="carrera" required>
                        <option value="">Seleccione una carrera</option>
                        <?php foreach ($carreras as $carrera): ?>
                            <option value="<?= e($carrera) ?>" <?= ($datos['carrera'] ?? '') === $carrera ? 'selected' : '' ?>><?= e($carrera) ?></option>
                        <?php endforeach; ?>
                        <option value="Otro" <?= ($datos['carrera'] ?? '') === 'Otro' ? 'selected' : '' ?>>Otra carrera</option>
                    </select>
                </div>

                <div class="campo campo-completo" id="campo-otra-carrera" hidden>
                    <label for="otra_carrera">Especifica la carrera</label>
                    <input id="otra_carrera" type="text" name="otra_carrera" maxlength="100" value="<?= e($datos['otra_carrera'] ?? '') ?>">
                </div>

                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input id="correo" type="email" name="correo" maxlength="100" value="<?= e($datos['correo'] ?? '') ?>" required>
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono <span class="opcional">Opcional</span></label>
                    <input id="telefono" type="tel" name="telefono" maxlength="20" value="<?= e($datos['telefono'] ?? '') ?>">
                </div>

                <div class="form-acciones campo-completo">
                    <a class="btn btn-secundario" href="../dashboard.php">Cancelar</a>
                    <button class="btn btn-primario" type="submit">Guardar estudiante</button>
                </div>
            </form>
        </section>
    </main>
</div>
<script>
const carrera = document.getElementById('carrera');
const campoOtra = document.getElementById('campo-otra-carrera');
const otraCarrera = document.getElementById('otra_carrera');

function alternarOtraCarrera() {
    const visible = carrera.value === 'Otro';
    campoOtra.hidden = !visible;
    otraCarrera.required = visible;
}

carrera.addEventListener('change', alternarOtraCarrera);
alternarOtraCarrera();
</script>
</body>
</html>
