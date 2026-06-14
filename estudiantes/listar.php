<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth.php';
requerir_login('../login.php');
require_once __DIR__ . '/../conexion.php';

$busqueda = trim((string) ($_GET['q'] ?? ''));

if ($busqueda !== '') {
    $patron = '%' . $busqueda . '%';
    $stmt = $conn->prepare(
        'SELECT id, carnet, nombres, apellidos, carrera, correo, telefono, fecha_registro
         FROM estudiantes
         WHERE carnet LIKE ? OR nombres LIKE ? OR apellidos LIKE ? OR carrera LIKE ?
         ORDER BY id DESC'
    );
    $stmt->bind_param('ssss', $patron, $patron, $patron, $patron);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conn->query(
        'SELECT id, carnet, nombres, apellidos, carrera, correo, telefono, fecha_registro FROM estudiantes ORDER BY id DESC'
    );
}

$mensaje = $_SESSION['mensaje_listado'] ?? null;
unset($_SESSION['mensaje_listado']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de estudiantes | Sistema de estudiantes</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="dashboard">
    <?php require __DIR__ . '/../includes/menu.php'; ?>

    <main class="contenido-principal">
        <header class="topbar topbar-con-accion">
            <div>
                <p class="eyebrow">Estudiantes</p>
                <h1>Listado de estudiantes</h1>
                <p class="texto-secundario">Consulta los registros almacenados.</p>
            </div>
            <a class="btn btn-primario" href="agregar.php">Nuevo estudiante</a>
        </header>

        <?php if ($mensaje): ?>
            <div class="mensaje mensaje-exito" role="status"><?= e($mensaje) ?></div>
        <?php endif; ?>

        <section class="tabla-container">
            <form method="get" class="buscador">
                <label class="sr-only" for="q">Buscar estudiante</label>
                <input id="q" name="q" type="search" value="<?= e($busqueda) ?>" placeholder="Buscar por carnet, nombre o carrera">
                <button class="btn btn-secundario" type="submit">Buscar</button>
                <?php if ($busqueda !== ''): ?><a class="btn-link" href="listar.php">Limpiar</a><?php endif; ?>
            </form>

            <div class="tabla-scroll">
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Carnet</th>
                        <th>Estudiante</th>
                        <th>Carrera</th>
                        <th>Contacto</th>
                        <th>Registro</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($resultado->num_rows > 0): ?>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td data-label="ID"><?= (int) $fila['id'] ?></td>
                                <td data-label="Carnet"><strong><?= e($fila['carnet']) ?></strong></td>
                                <td data-label="Estudiante"><?= e($fila['nombres'] . ' ' . $fila['apellidos']) ?></td>
                                <td data-label="Carrera"><span class="etiqueta"><?= e($fila['carrera']) ?></span></td>
                                <td data-label="Contacto"><a href="mailto:<?= e($fila['correo']) ?>"><?= e($fila['correo']) ?></a><small><?= e($fila['telefono'] ?: 'Sin teléfono') ?></small></td>
                                <td data-label="Registro"><?= e(date('d/m/Y', strtotime($fila['fecha_registro']))) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="estado-vacio">No se encontraron estudiantes registrados.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
