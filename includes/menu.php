<?php

declare(strict_types=1);

$pagina = basename($_SERVER['PHP_SELF']);
$enEstudiantes = basename(dirname($_SERVER['PHP_SELF'])) === 'estudiantes';
$prefijo = $enEstudiantes ? '../' : '';
?>
<aside class="sidebar">
    <a class="logo" href="<?= $prefijo ?>dashboard.php" aria-label="Ir al inicio">
        <span class="logo-marca">SE</span>
        <span><strong>Sistema</strong><small>Estudiantes</small></span>
    </a>

    <nav aria-label="Navegación principal">
        <p class="menu-titulo">Menú</p>
        <ul>
            <li><a class="<?= $pagina === 'dashboard.php' ? 'active' : '' ?>" href="<?= $prefijo ?>dashboard.php">Inicio</a></li>
            <li><a class="<?= $pagina === 'agregar.php' ? 'active' : '' ?>" href="<?= $prefijo ?>estudiantes/agregar.php">Registrar estudiante</a></li>
            <li><a class="<?= $pagina === 'listar.php' ? 'active' : '' ?>" href="<?= $prefijo ?>estudiantes/listar.php">Ver estudiantes</a></li>
        </ul>
    </nav>

    <div class="usuario-menu">
        <span class="avatar"><?= e(strtoupper(substr((string) $_SESSION['usuario'], 0, 1))) ?></span>
        <div><strong><?= e($_SESSION['usuario']) ?></strong><small><?= e($_SESSION['usuario_email'] ?? '') ?></small></div>
        <a class="cerrar-sesion" href="<?= $prefijo ?>logout.php">Salir</a>
    </div>
</aside>
