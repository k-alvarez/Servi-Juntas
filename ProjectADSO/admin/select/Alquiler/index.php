<?php
include ("../../bd.php");

//ELIMINAR DATOS

if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("DELETE FROM `Alquiler` WHERE ID=:id");
    
    $sentencia->bindParam(":id",$txtID);
   
    $sentencia->execute();

    header("Location:index.php");


}


//LLAMAR Y CONSULTA EN LA BD

$sentencia=$conexion->prepare("SELECT * FROM `Alquiler` ");
$sentencia->execute();

$lista_alquiler= $sentencia->fetchAll(PDO::FETCH_ASSOC);

include ("../../template/header.php"); 
?>

<br />
<div class="card">

    <div class="card-header">
        Cronograma Alquiler de salon
        
    </div>
    <div class="card-body">
        <div
            class="table-responsive-sm"
        >
            <table
                class="table table-light"
            >
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Cedula</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Hora_Inicio</th>
                        <th scope="col">Hora_Fin</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">Estado_Pago</th>
                        <th scope="col">Fecha_Reserva</th>
                        <th scope="col">Valor</th>
                        <th scope="col">Metodo_Pago</th>
                        <th scope="col">N_resivo</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_alquiler as $key => $value) { ?>
                    <tr class="">
                        <td scope="row"><?php echo $value['ID']; ?></td>
                        <td> <?php echo $value['nombre']; ?></td>
                        <td> <?php echo $value['cedula']; ?></td>
                        <td> <?php echo $value['correo']; ?></td>
                        <td> <?php echo $value['fecha']; ?></td>
                        <td><?php  echo $value['hora_inicio']; ?></td>
                        <td><?php  echo $value['hora_fin']; ?></td>
                        <td><?php  echo $value['motivo']; ?><br/></td>
                        <td><?php  echo $value['estado_pago']; ?></td>
                        <td><?php  echo $value['fecha_reserva']; ?></td>
                        <td><?php  echo $value['valor']; ?></td>
                        <td><?php  echo $value['metodo_pago']; ?></td>
                        <td><?php  echo $value['comprobante']; ?></td>
                        

                        <td>
                            <a
                                name=""
                                id=""
                                class="btn btn-danger"
                                href="index.php?txtID=<?php echo $value['ID']; ?>"
                                role="button"
                                >Eliminar
                            </a>
                        </td>

                    </tr>
                    <?php } ?>
                    
                </tbody>
            </table>
        </div>
        
    
    </div>
    <div class="card-footer text-muted"></div>
</div>



<?php include ("../../template/footer.php"); ?> 