<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
iniciar_sesion_segura();

if (!empty($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['error_login'] ?? null;
$email = $_SESSION['email_login'] ?? '';
unset($_SESSION['error_login'], $_SESSION['email_login']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Sistema de estudiantes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="login-page">
    <main class="login-contenedor">
        <section class="login-box" aria-labelledby="titulo-login">
            <div class="marca">SE</div>
            <p class="eyebrow">Sistema de estudiantes</p>
            <h1 id="titulo-login">Bienvenido</h1>
            <p class="texto-secundario">Ingresa tus credenciales para continuar.</p>

            <?php if ($error): ?>
                <div class="mensaje mensaje-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form action="validar.php" method="post" class="formulario-login">
                <input type="hidden" name="csrf_token" value="<?= e(token_csrf()) ?>">

                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>

                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>

                <button type="submit">Ingresar</button>
            </form>
        </section>
    </main>
</body>
</html>
