<?php
// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos
include("../admin/bd.php"); // trae $conexion (PDO)

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$mensaje = $_POST['mensaje'];

$sentencia = $conexion->prepare("INSERT INTO Contacto (nombre, correo, mensaje) VALUES (?, ?, ?)");
$sentencia->execute([$nombre, $correo, $mensaje]);

header("Location: exito_contactenos.php");
exit;
?>
