<?php 
// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Archivos base
include("../admin/template/header1.php");
include("../admin/bd.php");
?>

<!-- Sección Contacto -->
<section id="Contactenos" class="container mt-4 border border-6">
    <h2 class="text-center" style="color: #418989; font-weight:bold;">Contáctenos</h2>
    <p class="text-center" style="color:black; font-style: italic;">¿Tienes preguntas, sugerencias o necesitas ayuda? Estamos para servirte.</p>

    <div class="row">
        <!-- Columna izquierda: Formulario -->
        <div class="col-md-8">
            <form action="procesar_contactenos.php" method="POST">
                <div class="mb-3">
                    <label for="nombre" style="color: #418989; font-weight:bold;">Nombre completo</label>
                    <input type="text" class="form-control" name="nombre" placeholder="Digite su nombre completo..." required style="background-color: white; color: #418989;">
                </div>
                <div class="mb-3">
                    <label for="correo" style="color: #418989; font-weight:bold;">Correo electrónico</label>
                    <input type="email" class="form-control" name="correo" placeholder="Digite su correo..." required style="background-color: white; color: #418989;">
                </div>
                <div class="mb-3">
                    <label for="mensaje" style="color: #418989; font-weight:bold;">Mensaje</label>
                    <textarea class="form-control" name="mensaje" rows="5" placeholder="Escriba su mensaje aquí..." required style="background-color: white; color: #418989;"></textarea>
                </div>
                <div class="mb-3 text-end">
                    <button type="submit" class="btn btn-dark" style="background-color: #418989;">Enviar mensaje</button>
                    <a class="btn btn-danger ms-4" style="background-color: #418989;" href="../index.php">Cancelar</a>
                </div>
            </form>
        </div>

        <!-- Columna derecha: Información de contacto -->
        <div class="col-md-4">
            <div class="p-4 border rounded shadow-sm bg-light">
                <h4 style="color:#418989;">Información de contacto</h4>
                <ul class="list-unstyled">
                    <li><strong>📍 Dirección:</strong> Calle 22A #22-22</li>
                    <li><strong>📞 Teléfono:</strong> 313 444 4444</li>
                    <li><strong>📧 Correo:</strong> contacto@servijuntas.org</li>
                    <li><strong>🕐 Horario:</strong> Lunes a Viernes, 8:00 a.m. - 5:00 p.m.</li>
                </ul>
                <hr>
                <h5>¿Cómo llegar?</h5>
                <p>Estamos ubicados cerca al parque central del barrio. Pregunta por la sede de la Junta de Acción Comunal.</p>
                <!-- Aquí puedes insertar Google Maps si deseas -->
            </div>
        </div>
    </div>
</section>
<br> <br> <br> <br> <br> <br> <br> <br>
<?php include("../admin/template/footer1.php"); ?>
