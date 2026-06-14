<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
requerir_login();
require_once __DIR__ . '/conexion.php';

$metricas = ['estudiantes' => 0, 'carreras' => 0, 'usuarios' => 0];

$resultado = $conn->query('SELECT COUNT(*) total, COUNT(DISTINCT carrera) carreras FROM estudiantes');
$fila = $resultado->fetch_assoc();
$metricas['estudiantes'] = (int) $fila['total'];
$metricas['carreras'] = (int) $fila['carreras'];

$resultado = $conn->query('SELECT COUNT(*) total FROM usuarios');
$metricas['usuarios'] = (int) $resultado->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistema de estudiantes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="dashboard">
    <?php require __DIR__ . '/includes/menu.php'; ?>

    <main class="contenido-principal">
        <header class="topbar">
            <div>
                <p class="eyebrow">Panel principal</p>
                <h1>Hola, <?= e($_SESSION['usuario']) ?></h1>
                <p class="texto-secundario">Este es el resumen actual del sistema.</p>
            </div>
        </header>

        <section class="cards" aria-label="Resumen del sistema">
            <article class="card">
                <span class="card-icono">ES</span>
                <div><h2>Estudiantes</h2><p class="numero"><?= $metricas['estudiantes'] ?></p></div>
            </article>
            <article class="card">
                <span class="card-icono">CA</span>
                <div><h2>Carreras</h2><p class="numero"><?= $metricas['carreras'] ?></p></div>
            </article>
            <article class="card">
                <span class="card-icono">US</span>
                <div><h2>Usuarios</h2><p class="numero"><?= $metricas['usuarios'] ?></p></div>
            </article>
        </section>

        <section class="panel-informacion">
            <p class="eyebrow">Acceso rápido</p>
            <h2>Gestión de estudiantes</h2>
            <p>Registra nuevos estudiantes o consulta la información almacenada.</p>
            <div class="acciones-panel">
                <a class="btn btn-primario" href="estudiantes/agregar.php">Registrar estudiante</a>
                <a class="btn btn-secundario" href="estudiantes/listar.php">Ver estudiantes</a>
            </div>
        </section>
    </main>
</div>
</body>
</html>
