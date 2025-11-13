<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../admin/bd.php"); // trae $conexion (PDO)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
    $cedula = htmlspecialchars($_POST['cedula']);
    $edad = htmlspecialchars($_POST['edad']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $correo = htmlspecialchars($_POST['correo']);
    $direccion = htmlspecialchars($_POST['direccion']);
    $anosresidencia = htmlspecialchars($_POST['anosresidencia']);

    // Validaciones mínimas
    if ($edad < 18 || $anosresidencia < 2) {
        echo "❌ Debe tener mínimo 18 años y vivir hace al menos 2 años en el barrio.";
        echo '<a href="registro.php" class="btn btn-warning">← Volver</a>';
        exit;
    }

    // Verificar si ya existe la cédula
    $verificar = $conexion->prepare("SELECT id FROM Registro WHERE cedula = :cedula");
    $verificar->bindParam(':cedula', $cedula);
    $verificar->execute();

    if ($verificar->rowCount() > 0) {
        echo "⚠️ La cédula ya está registrada.";
        exit;
    }

    // Si no existe, registrar
    $stmt = $conexion->prepare("
        INSERT INTO Registro (nombre, apellido, cedula, edad, telefono, correo, direccion, anosresidencia)
        VALUES (:nombre, :apellido, :cedula, :edad, :telefono, :correo, :direccion, :anosresidencia)
    ");

    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':apellido', $apellido);
    $stmt->bindParam(':cedula', $cedula);
    $stmt->bindParam(':edad', $edad);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':direccion', $direccion);
    $stmt->bindParam(':anosresidencia', $anosresidencia);

    if ($stmt->execute()) {
        header("Location: exito_registro.php");
        exit;
    } else {
        echo "❌ Error al registrar: ";
        print_r($stmt->errorInfo());
    }
} else {
    echo "Acceso no permitido.";
}
