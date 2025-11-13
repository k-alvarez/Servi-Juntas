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
    <h2 class="text-center" style=" color: #418989; font-weight:bold;">Registro de Residentes</h2>
    <p class="text-center" style="color:black; font-style: italic;">Bienvenido, registrese y conviertase en un miembro activo de la comunidad.</p>
         
    <!-- Columna 1: formulario -->
    <div class="row" > 
        <div class="col-md-8 md-4">
            <form action="procesar_registro.php" method="POST" >
                <div class="mb-3">
                    <label for="nombre" style=" color: #418989; font-weight:bold;">Nombre</label><br />
                    <input type="text" class="form-control" name="nombre" placeholder="Digite sus nombres..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="apellido" style=" color: #418989; font-weight:bold;">Apellido</label><br />
                    <input type="text" class="form-control" name="apellido" placeholder="Digite sus apellidos..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="cedula" style=" color: #418989; font-weight:bold;">N° Cedula</label><br />
                    <input type="number" class="form-control" name="cedula" placeholder="Digite su numero de cedula..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>  
                <div class="mb-3">
                    <label for="edad" style=" color: #418989; font-weight:bold;">Edad</label><br />
                    <input type="number" class="form-control" name="edad" placeholder="Digite su edad..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="telefono" style=" color: #418989; font-weight:bold;">Telefono</label><br />
                    <input type="number" class="form-control" name="telefono" placeholder="Digite su telefono..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>             
                <div class="mb-3">
                    <label for="correo" style=" color: #418989; font-weight:bold;">Correo electronico</label><br />
                    <input type="email" class="form-control" name="correo" placeholder="Digite su correo..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="direccion" style=" color: #418989; font-weight:bold;">Direccion</label><br />
                    <input type="text" class="form-control" name="direccion" placeholder="Digite su direccion de residencia..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3">
                    <label for="anosresidencia" style=" color: #418989; font-weight:bold;">Años de Residencia</label><br />
                    <input type="number" class="form-control" name="anosresidencia" placeholder="Digite sus años de residencia en el barrio..." requeried style="background-color: white; color: #418989;">
                    <br />
                </div>
                <div class="mb-3 text-end">
                    <button type="submit" class="btn btn-dark" style="background-color: #418989">Registrarme...</button>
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
            <h2>Tenga en cuenta lo siguiente para el registro</h2>
            <ul>
            <li>✅ Edad mínima: <strong>18 años</strong>.</li>
            <li>🏠 Debe haber vivido en el barrio por más de <strong>2 años</strong>.</li>
            <li>🆔 Proporcione su número de cédula correctamente.</li>
            <li>📫 Use un correo electrónico válido.</li>
            <li>📍 Indique su dirección exacta dentro del barrio.</li>
            <li><strong>⚠️ Responsabilidad:</strong> Para actualizar la informacion acerquese a la junta de accion comunal en los horarios establecidos.</li>
            </ul>
            <p><strong>Nota:</strong> Al registrarse, usted acepta que la información será verificada por la Junta de Acción Comunal.</p>
            </div>
        </div>
    </div>
</section>
<br>
       
<?php include("../admin/template/footer1.php"); ?>