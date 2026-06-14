<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth.php';
requerir_login('../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido($_POST['csrf_token'] ?? null)) {
    header('Location: agregar.php');
    exit;
}

$datos = [
    'carnet' => trim((string) ($_POST['carnet'] ?? '')),
    'nombres' => trim((string) ($_POST['nombres'] ?? '')),
    'apellidos' => trim((string) ($_POST['apellidos'] ?? '')),
    'carrera' => trim((string) ($_POST['carrera'] ?? '')),
    'otra_carrera' => trim((string) ($_POST['otra_carrera'] ?? '')),
    'correo' => trim((string) ($_POST['correo'] ?? '')),
    'telefono' => trim((string) ($_POST['telefono'] ?? '')),
];

$errores = [];

foreach (['carnet' => 'carnet', 'nombres' => 'nombre', 'apellidos' => 'apellido', 'carrera' => 'carrera'] as $campo => $etiqueta) {
    if ($datos[$campo] === '') {
        $errores[] = 'El campo ' . $etiqueta . ' es obligatorio.';
    }
}

if ($datos['carrera'] === 'Otro') {
    if ($datos['otra_carrera'] === '') {
        $errores[] = 'Especifica la otra carrera.';
    } else {
        $datos['carrera'] = $datos['otra_carrera'];
    }
}

if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}

if ($errores) {
    $_SESSION['errores_estudiante'] = $errores;
    $_SESSION['datos_estudiante'] = $datos;
    header('Location: agregar.php');
    exit;
}

require_once __DIR__ . '/../conexion.php';

try {
    $stmt = $conn->prepare(
        'INSERT INTO estudiantes (carnet, nombres, apellidos, carrera, correo, telefono) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssss', $datos['carnet'], $datos['nombres'], $datos['apellidos'], $datos['carrera'], $datos['correo'], $datos['telefono']);
    $stmt->execute();
    $stmt->close();

    $_SESSION['mensaje_listado'] = 'Estudiante registrado correctamente.';
    header('Location: listar.php');
    exit;
} catch (mysqli_sql_exception $e) {
    $_SESSION['datos_estudiante'] = $datos;
    $_SESSION['errores_estudiante'] = $e->getCode() === 1062
        ? ['Ya existe un estudiante con ese carnet.']
        : ['Ocurrió un error al guardar el estudiante.'];
    header('Location: agregar.php');
    exit;
}
