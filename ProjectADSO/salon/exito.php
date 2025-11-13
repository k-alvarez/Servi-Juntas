<?php
// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../admin/bd.php"); // trae $conexion con PDO

// Obtener la última reserva registrada con PDO
$sql = "SELECT nombre, cedula, fecha, hora_inicio, hora_fin, valor, comprobante 
        FROM Alquiler 
        ORDER BY id DESC 
        LIMIT 1";

try {
    $stmt = $conexion->query($sql);
    $reserva = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "❌ Error al obtener la reserva: " . $e->getMessage();
    $reserva = false;
}

// Si no hay datos, asignar valores vacíos
$nombre = $reserva ? $reserva['nombre'] : '';
$fecha = $reserva ? $reserva['fecha'] : '';
$hora_inicio = $reserva ? $reserva['hora_inicio'] : '';
$hora_fin = $reserva ? $reserva['hora_fin'] : '';
$valor = $reserva ? $reserva['valor'] : 0;
$comprobante = $reserva ? $reserva['comprobante'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reserva Exitosa</title>
     <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #f8f8f8;
        }

        h2 {
            color: green;
            margin-bottom: 20px;
        }

        .resumen {
            border: 1px solid #ccc;
            padding: 20px 30px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            max-width: 500px;
            width: 100%;
            text-align: left;
        }

        .resumen p {
            margin: 10px 0;
        }

        .resumen button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #418989;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            margin-top: 10px;
            display: inline-block;
            text-decoration: none;
            color: #418989;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>✅ Reserva Confirmada</h2>
<div class="resumen">
    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></p>
    <p><strong>Fecha de uso:</strong> <?php echo htmlspecialchars($fecha); ?></p>
    <p><strong>Hora:</strong> <?php echo htmlspecialchars($hora_inicio) . " a " . htmlspecialchars($hora_fin); ?></p>
    <p><strong>Total pagado:</strong> $<?php echo number_format($valor, 0, ',', '.'); ?></p>
    <p><strong>Número de comprobante:</strong> <?php echo htmlspecialchars($comprobante); ?></p>
    <button type="submit">📄 Descargar comprobante PDF</button>
</div>
<p><a href="../index.php">🏠 Volver al inicio</a></p>
<p><a href="alquiler.php">📅 Hacer otra reserva</a></p>

</body>
</html>

