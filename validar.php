<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
iniciar_sesion_segura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido($_POST['csrf_token'] ?? null)) {
    header('Location: login.php');
    exit;
}

$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$password = (string) ($_POST['password'] ?? '');

if ($email === false || $password === '') {
    $_SESSION['error_login'] = 'Completa el correo y la contraseña correctamente.';
    $_SESSION['email_login'] = trim((string) ($_POST['email'] ?? ''));
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/conexion.php';

$stmt = $conn->prepare('SELECT id, nombre, email, password FROM usuarios WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($usuario && password_verify($password, $usuario['password'])) {
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['usuario'] = $usuario['nombre'];
    $_SESSION['usuario_email'] = $usuario['email'];
    unset($_SESSION['error_login'], $_SESSION['email_login']);

    header('Location: dashboard.php');
    exit;
}

$_SESSION['error_login'] = 'Usuario o contraseña incorrectos.';
$_SESSION['email_login'] = $email;
header('Location: login.php');
exit;
