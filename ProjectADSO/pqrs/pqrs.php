<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../admin/template/header1.php");

include("../admin/bd.php");

// Cargar banner
$sentencia = $conexion->prepare("SELECT * FROM banner ORDER BY id DESC LIMIT 1");
$sentencia->execute();
$info_banner = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?> 

<!-- Registro PQRS -->
<section id="Contactenos" class="container mt-4 border border-4">
    <h2 class="text-center">Preguntas, Quejas, Reclamos, Sugerencias (PQRS)</h2>
    <p class="text-center">Bienvenido, radica tu petición a continuación:</p>

    <div class="card-body">
        <form action="procesar_pqrs.php" method="post">

            <div class="mb-3">
                <label for="nombre" style=" color: #418989; font-weight:bold;">Nombre</label>
                <input type="text" class="form-control" name="nombre" placeholder="Escribe tu nombre..." required style="background-color: white; color: #418989;">
            </div>

            <div class="mb-3">
                <label for="cedula" style=" color: #418989; font-weight:bold;">N° Cédula</label>
                <input type="number" class="form-control" name="cedula" placeholder="Escribe tu número de documento..." required style="background-color: white; color: #418989;">
            </div>

            <div class="mb-3">
                <label for="peticion" style=" color: #418989; font-weight:bold;">Tipo de petición</label><br />
                <?php
                $tipos = ['Pregunta', 'Queja', 'Reclamo', 'Sugerencia'];
                foreach ($tipos as $i => $tipo):
                ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="peticion" id="tipo<?= $i ?>" value="<?= $tipo ?>" required style="background-color: white; color: #418989;">
                    <label class="form-check-label" for="tipo<?= $i ?>"><?= $tipo ?></label>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mb-3">
                <label for="correo" style=" color: #418989; font-weight:bold;">Correo electrónico</label>
                <input type="email" class="form-control" name="correo" placeholder="Escribe tu correo electrónico..." required style="background-color: white; color: #418989;">
            </div>

            <div class="mb-3">
                <label for="mensaje" style=" color: #418989; font-weight:bold;">Mensaje</label>
                <textarea class="form-control" name="mensaje" rows="6" placeholder="Escribe tu mensaje..." required style="background-color: white; color: #418989;"></textarea>
            </div>

            <div class="mb-3">
                <label style=" color: #418989; font-weight:bold;">Fecha de Registro</label>
                <input type="text" class="form-control" value="<?= date('Y-m-d H:i') ?>" disabled>
            </div>
            
            <div class="mb-3 text-end">
            <input type="submit" class="btn btn-dark " style="background-color: #418989" value="Enviar">
            <a class="btn btn-danger ms-4" style="background-color: #418989" href="../index.php">Cancelar</a>
            </div>
        </form>
    </div>
</section>
<br><br>

   
    
<?php include("../admin/template/footer1.php"); ?>