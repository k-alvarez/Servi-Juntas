<?php
//error mirar
error_reporting(E_ALL);
ini_set('display_errors', 1);


include("../admin/bd.php");
// Recibir datos del formulario anterior
$nombre = htmlspecialchars($_POST['nombre']);
$cedula = htmlspecialchars($_POST['cedula']);
$correo = htmlspecialchars($_POST['correo']);
$fecha = $_POST['fecha'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fin = $_POST['hora_fin'];
$motivo = htmlspecialchars($_POST['motivo']);
$metodo_pago = $_POST['metodo_pago'];

// Validar disponibilidad con PDO
$sql = "SELECT * FROM Alquiler 
        WHERE fecha = :fecha AND (
            (hora_inicio <= :hora_inicio AND hora_fin > :hora_inicio) OR
            (hora_inicio < :hora_fin AND hora_fin >= :hora_fin)
        )";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    ':fecha' => $fecha,
    ':hora_inicio' => $hora_inicio,
    ':hora_fin' => $hora_fin
]);

if ($stmt->rowCount() > 0) {
    echo "<p>⚠️ Ya hay una reserva en ese horario.</p>";
    echo "<a href='alquiler.php'>Volver</a>";
    exit;
}


// Calcular horas
$inicio = strtotime($hora_inicio);
$fin = strtotime($hora_fin);

// Si la hora de fin es menor o igual, asumimos que es el día siguiente
if ($fin <= $inicio) {
    $fin += 24 * 60 * 60; // sumar 24 horas en segundos
}

$duracion_horas = round(($fin - $inicio) / 3600);
if ($duracion_horas <= 0) $duracion_horas = 1;


$precio_por_hora = 20000; // puedes cambiar este valor
$total = $precio_por_hora * $duracion_horas;
?>



<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f8f9;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
        justify-content: center;
    }

    h2 {
        text-align: center;
        color: #218838;
        margin-bottom: 20px;
    }

    form {
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        max-width: 600px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 40px;
    }

    p {
        font-size: 16px;
        margin: 10px 0;
    }

    button {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        background-color: #418989;
        color: white;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #356d6d;
    }

    button[type="button"] {
        background-color: #6c757d;
    }

    button[type="button"]:hover {
        background-color: #5a6268;
    }
</style>


<h2>Simulación de Pago</h2>

<p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
<p><strong>Correo:</strong> <?php echo $correo; ?></p>
<p><strong>Fecha:</strong> <?php echo $fecha; ?></p>
<p><strong>Hora:</strong> <?php echo $hora_inicio; ?> a <?php echo $hora_fin; ?></p>
<p><strong>Duración:</strong> <?php echo $duracion_horas; ?> hora(s)</p>
<p><strong>Motivo:</strong> <?php echo $motivo; ?></p>
<p><strong>Total a pagar:</strong> $<?php echo number_format($total, 0, ',', '.'); ?> COP</p>

<form action="procesar_agendamiento.php" method="POST">

  <!-- reenviar los datos -->
  <input type="hidden" name="nombre" value="<?php echo $nombre; ?>">
  <input type="hidden" name="cedula" value="<?php echo $cedula; ?>">
  <input type="hidden" name="correo" value="<?php echo $correo; ?>">
  <input type="hidden" name="fecha" value="<?php echo $fecha; ?>">
  <input type="hidden" name="hora_inicio" value="<?php echo $hora_inicio; ?>">
  <input type="hidden" name="hora_fin" value="<?php echo $hora_fin; ?>">
  <input type="hidden" name="motivo" value="<?php echo $motivo; ?>">
  <input type="hidden" name="metodo_pago" value="<?php echo $metodo_pago; ?>">

  <input type="hidden" name="total" value="<?php echo $total; ?>">

  <button type="submit">Pagar ahora</button>
  <button type="button" onclick="window.history.back()">Volver y corregir</button>

</form>

<?php include("../admin/template/footer1.php"); ?>