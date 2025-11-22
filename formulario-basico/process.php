<?php
// Habilitar errores en desarrollo (no usar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.html');
  exit;
}

// Recibir campos
$name    = $_POST['name']    ?? '';
$email   = $_POST['email']   ?? '';
$message = $_POST['message'] ?? '';

// Saneo mínimo
$name    = trim($name);
$email   = trim($email);
$message = trim($message);

// Validaciones simples
$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
  $errors[] = 'Nombre inválido';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $errors[] = 'Correo inválido';
}

if ($message === '' || mb_strlen($message) < 5) {
  $errors[] = 'Mensaje demasiado corto';
}

if (!empty($errors)) {
  // Redirigir con estado de error (podrías serializar errores si quieres mostrarlos)
  header('Location: index.html?status=error');
  exit;
}

// Ejemplo: guardar en archivo (en producción usar BD)
$entry = sprintf(
  "[%s] %s <%s>: %s\n",
  date('Y-m-d H:i:s'),
  $name,
  $email,
  $message
);

file_put_contents(__DIR__ . '/mensajes.txt', $entry, FILE_APPEND | LOCK_EX);

// Ejemplo: podrías enviar correo con mail(), PHPMailer, etc.

// Redirigir con estado OK
header('Location: index.html?status=ok');
exit;
