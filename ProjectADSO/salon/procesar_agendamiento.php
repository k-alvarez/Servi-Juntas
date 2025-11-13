<?php
// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../admin/bd.php"); // trae $conexion (PDO)

// Limpiar y recibir los datos
$nombre = htmlspecialchars($_POST['nombre']);
$cedula = htmlspecialchars($_POST['cedula']);
$correo = htmlspecialchars($_POST['correo']);
$fecha = $_POST['fecha'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fin = $_POST['hora_fin'];
$motivo = htmlspecialchars($_POST['motivo']);
$metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : 'efectivo';

// Validar cruce de horarios con PDO
$sql = "SELECT * FROM Alquiler 
        WHERE fecha = :fecha 
        AND (:hora_inicio < hora_fin AND :hora_fin > hora_inicio)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':fecha' => $fecha,
    ':hora_inicio' => $hora_inicio,
    ':hora_fin' => $hora_fin
]);

if ($stmt->rowCount() > 0) {
    echo "<h3 style='color:red;'>❌ Ya existe una reserva en ese horario. Por favor selecciona otra hora.</h3>";
    echo "<a href='javascript:history.back()'>Volver al formulario</a>";
    exit;
}

// Calcular duración y valor
$inicio = new DateTime($hora_inicio);
$fin = new DateTime($hora_fin);

if ($fin <= $inicio) {
    $fin->modify('+1 day');
}

$intervalo = $inicio->diff($fin);
$duracionHoras = $intervalo->h + ($intervalo->i / 60);
$valor = round($duracionHoras * 20000);

// Generar comprobante aleatorio
$comprobante = "COMP-" . str_pad(rand(10000, 99999), 5, "0", STR_PAD_LEFT);

// Insertar con PDO
$sql_insert = "INSERT INTO Alquiler 
(nombre, cedula, correo, fecha, hora_inicio, hora_fin, motivo, estado_pago, valor, comprobante, metodo_pago)
VALUES 
(:nombre, :cedula, :correo, :fecha, :hora_inicio, :hora_fin, :motivo, 'pendiente', :valor, :comprobante, :metodo_pago)";

$stmt_insert = $conexion->prepare($sql_insert);

try {
    $stmt_insert->execute([
        ':nombre' => $nombre,
        ':cedula' => $cedula,
        ':correo' => $correo,
        ':fecha' => $fecha,
        ':hora_inicio' => $hora_inicio,
        ':hora_fin' => $hora_fin,
        ':motivo' => $motivo,
        ':valor' => $valor,
        ':comprobante' => $comprobante,
        ':metodo_pago' => $metodo_pago
    ]);

    echo "<p>✅ Reserva guardada correctamente.</p>";

    if ($metodo_pago === "PSE") {
        echo "<p>Redirigiendo a simulación de pasarela PSE...</p>";
        header("Refresh: 3; URL=pago_pse.php");
    } else {
        echo "<p>Redirigiendo a pago en efectivo...</p>";
        header("Refresh: 3; URL=pago_efectivo.php");
    }
    exit;

} catch (PDOException $e) {
    echo "<p>❌ Error al guardar la reserva: " . $e->getMessage() . "</p>";
}
?>
