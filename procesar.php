<?php
// Si entran por GET, volver al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /proyectoensayo/ensayo.html');
  exit;
}

// Configuración de la base de datos (fácil de editar/migrar)
$host    = 'localhost';
$db      = 'ensayo';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';
$dsn     = "mysql:host=$host;dbname=$db;charset=$charset";

// Tomar datos (simples)
$nombre   = $_POST['nombre']   ?? '';
$apellido = $_POST['apellido'] ?? '';
$dni      = $_POST['dni']      ?? '';
if ($nombre === '' || $apellido === '' || $dni === '') {
  exit('Completa todos los campos.');
}

try {
  // Conexión
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Insertar
  $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, apellido, dni) VALUES (?, ?, ?)');
  $ok = $stmt->execute([$nombre, $apellido, $dni]);

  echo $ok ? 'Usuario guardado.' : 'No se pudo guardar.';
} catch (PDOException $e) {
  echo 'Error: ' . $e->getMessage();
}
?>
