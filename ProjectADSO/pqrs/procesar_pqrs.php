<?php
// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos
include("../admin/bd.php"); // trae $conexion (PDO)

// Solo continuar si la solicitud es POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = htmlspecialchars($_POST['nombre']);
    $cedula   = htmlspecialchars($_POST['cedula']);
    $peticion = htmlspecialchars($_POST['peticion']);
    $correo   = htmlspecialchars($_POST['correo']);
    $mensaje  = htmlspecialchars($_POST['mensaje']);
    $fecha_registro = date('Y-m-d H:i:s');

    try {
        $sql = "INSERT INTO PQRS (nombre, cedula, peticion, correo, mensaje, fecha_registro)
                VALUES (:nombre, :cedula, :peticion, :correo, :mensaje, :fecha_registro)";
        
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':cedula', $cedula);
        $stmt->bindParam(':peticion', $peticion);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':mensaje', $mensaje);
        $stmt->bindParam(':fecha_registro', $fecha_registro);

        if ($stmt->execute()) {
            header("Location: exito_pqrs.php");
            exit;
        } else {
            echo "❌ Error al registrar PQRS.";
        }

    } catch (PDOException $e) {
        echo "❌ Error en la base de datos: " . $e->getMessage();
    }
} else {
    echo "Acceso no permitido.";
}
?>
