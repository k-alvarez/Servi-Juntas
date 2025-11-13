<?php
// Simula redirección automática al éxito
header("Refresh: 5; URL=exito.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Simulación de Pago por PSE</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f4f8;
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
    .loader {
      border: 8px solid #f3f3f3;
      border-top: 8px solid #007bff;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      margin: 20px auto;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg);}
      100% { transform: rotate(360deg);}
    }
    .mensaje {
      font-size: 1.2em;
    }
  </style>
</head>
<body>
  <div class="contenedor">
    <h2>🔐 Conectando con PSE</h2>
    <div class="loader"></div>
    <p class="mensaje">Procesando su pago por PSE...<br>
    Será redirigido en unos segundos.</p>
  </div>
</body>
</html>