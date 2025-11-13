<?php 
//error mirar
error_reporting(E_ALL);
ini_set('display_errors', 1);
// tu código aquí

include("../admin/template/header1.php");

include("../admin/bd.php");

//conexion con bd tabla banner
$sentencia=$conexion->prepare("SELECT * FROM banner ORDER BY id  DESC limit 1 ");
$sentencia->execute();
$info_banner=$sentencia->fetchALL(PDO::FETCH_ASSOC);

?>    
<!-- Registro --> 
    <!-- Columna 1: formulario -->
        
<section id="Contactenos" class="container mt-4 border  border-6 text-cente ">
    <h2 class="text-center" style=" color: #418989; font-weight:bold;">Alquiler de salon Comunal</h2>
    <p class="text-center" style="color:black; font-style: italic;">Bienvenido, puede agendar el alquiler del salón comunal de manera fácil y rápida.</p>
         
    <!-- Columna 1: formulario -->
    <div class="row" >
        <div class="col-md-8 md-4">
            <form action="pago.php" method="POST" >
                <div class="mb-3">
                    <label for="nombre" style=" color: #418989; font-weight:bold;">Nombre</label><br />
                    <input type="text" class="form-control" name="nombre" placeholder="Digite su nombre..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="cedula" style=" color: #418989; font-weight:bold;">N° Cedula</label><br />
                    <input type="number" class="form-control" name="cedula" placeholder="Digite su numero de cedula..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>               
                <div class="mb-3">
                    <label for="correo" style=" color: #418989; font-weight:bold;">Correo electronico</label><br />
                    <input type="email" class="form-control" name="correo" placeholder="Digite su correo..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="fecha" style=" color: #418989; font-weight:bold;"> Fecha de reserva<small></small></label>
                    <?php $hoy = date('Y-m-d'); ?>
                    <input type="date" id="alquiler"  name="fecha" min="<?php echo $hoy; ?>" class="form-control" style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="hora" style=" color: #418989; font-weight:bold;">Hora de Inicio</label><br />
                    <input type="time" class="form-control" name="hora_inicio" min="08:00" max="22:00" placeholder="" requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="hora" style=" color: #418989; font-weight:bold;">Hora de Fin</label><br />
                    <input type="time" class="form-control" name="hora_fin" min="08:00" max="22:00" placeholder="" requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="mensaje" style=" color: #418989; font-weight:bold;">Descripcion de evento</label><br />
                    <textarea type="message" class="form-control" placeholder="Digite una descripcion del evento..." name="motivo" rows="6" cols="50" style="background-color: white; color: #418989;"></textarea><br />
                </div>
                <div class="mb-3 text-center">
                <label for="metodo_pago" class="form-label" style=" color: #418989; font-weight:bold;">Método de Pago:</label><br>
                <select name="metodo_pago" id="metodo_pago" required type="submit" required class="form-select w-50 mx-auto" style="background-color: white; color: #418989;">
                    <option value="">-- Seleccione --</option>
                    <option value="PSE">PSE</option>
                     <option value="Efectivo">Efectivo</option>
                </select>
                </div>
                <div class="mb-3 text-end">
                    <button type="submit" class="btn btn-dark" style="background-color: #418989">Alquilar</button>
                <a
                name=""
                id=""
                class="btn btn-danger ms-4"
                style="background-color: #418989"
                href="../index.php"
                role="button"
                >Cancelar</a
                >
                </div>   
            </form>
        </div>

<!-- Columna 2: Instrucciones -->
        <div class="col-md-4 md-4">
            <div class="p-4 border rounded shadow-sm bg-light">
            <h2>Normas del Salón Comunal</h2>
            <ul>
            <li><strong>💲 Valor del alquiler:</strong> $20.000 por hora.</li>
            <li><strong>🕒 Horario disponible:</strong> 8:00 a.m. a 10:00 p.m.</li>
            <li><strong>🔐 Cierre del salón:</strong> Las reservas que se extiendan después de las 6:00 p.m. deberán ser cerradas por el responsable del alquiler.</li>
            <li><strong>🪑 Dotación incluida:</strong> El alquiler incluye el uso de 50 sillas y sistema de sonido.</li>
            <li><strong>⚠️ Cuidado de elementos:</strong> Las sillas y el equipo de sonido deben ser usados con responsabilidad y entregados en buen estado.</li>
            <li><strong>➕ Sillas adicionales:</strong> Si requiere más sillas, debe gestionarlas por su cuenta.</li>
            <li><strong>🧹 Limpieza:</strong> El salón debe entregarse limpio.</li>
            <li><strong>❌ Prohibido:</strong> Consumo de alcohol o sustancias ilegales.</li>
            <li><strong>🎶 Volumen:</strong> Música a un volumen moderado según normas locales.</li>
            <li><strong>📸 Recomendado:</strong> Tomar fotos del antes y después del uso.</li>
            <li><strong>⚠️ Responsabilidad:</strong> Cualquier daño será asumido por quien realiza la reserva.</li>
            </ul>
            <p><strong>Nota:</strong> Al reservar, usted acepta estas condiciones.</p>
            </div>
        </div>
    </div>
</section>
<br>
       
<?php include("../admin/template/footer1.php"); ?>