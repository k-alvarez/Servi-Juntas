<?php
// Simula redirección automática al éxito
header("Refresh: 8; URL=exito.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pago en Efectivo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fffbe6;
      padding: 40px;
    }
    .contenedor {
      background: white;
      max-width: 500px;
      margin: auto;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 10px #ccc;
      text-align: center;
    }
    .icono {
      font-size: 3em;
      color: #ffc107;
    }
    .mensaje {
      font-size: 1.2em;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="contenedor">
    <div class="icono">💵</div>
    <h2>Pago en Efectivo Seleccionado</h2>
    <p class="mensaje">
      Su reserva ha sido registrada exitosamente.<br>
      Por favor acerque su pago al punto autorizado de la Junta de Acción Comunal.
    </p>
    <p>Redirigiendo a resumen en <strong>8 segundos...</strong></p>
  </div>
</body>
</html>