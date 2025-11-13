<?php include("../admin/template/header1.php"); ?> 

<style>
  .exito {
    padding: 40px;
    text-align: center;
    font-family: Arial, sans-serif;
    background-color: #e0f7ec;
    border-radius: 10px;
    margin: 50px auto;
    max-width: 500px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }

  .exito h2 {
    color: #2e7d32;
    margin-bottom: 20px;
  }

  .exito a {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 15px;
    background-color: #2e7d32;
    color: white;
    text-decoration: none;
    border-radius: 5px;
  }

  .exito a:hover {
    background-color: #1b5e20;
  }
</style>

<div class="container mt-5 text-center">
    <div class="card border-success">
        <div class="card-header bg-success text-white">
            <h3>✅ ¡Mensaje Enviado!</h3>
        </div>
        <div class="card-body">
            <p>Gracias por contactarte con nosotros. Tu mensaje ha sido recibido y será respondido lo más pronto posible.</p>
        <div class="mt-4">
        <a href="../index.php" class="btn btn-dark me-2" style="background-color: #418989;">Volver al inicio</a>
        <a href="contactenos.php" class="btn btn-secondary" style="background-color: #6c757d;">Enviar otro mensaje</a>
        </div>
        </div>
    </div>
</div>
