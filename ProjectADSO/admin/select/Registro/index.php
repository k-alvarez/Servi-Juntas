<?php
include ("../../bd.php");

//ELIMINAR DATOS

if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("DELETE FROM `Registro` WHERE ID=:id");
    
    $sentencia->bindParam(":id",$txtID);
   
    $sentencia->execute();

    header("Location:index.php");


}


//LLAMAR Y CONSULTA EN LA BD

$sentencia=$conexion->prepare("SELECT * FROM `Registro` ");
$sentencia->execute();

$lista_registro= $sentencia->fetchAll(PDO::FETCH_ASSOC);

include ("../../template/header.php"); 
?>

<br />
<div class="card">

    <div class="card-header">
        Registros
        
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
                        <th scope="col">Apellido</th>
                        <th scope="col">Cedula</th>
                        <th scope="col">Edad</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Direccion</th>
                        <th scope="col">Años residencia</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_registro as $key => $value) { ?>
                    <tr class="">
                        <td scope="row"><?php echo $value['ID']; ?></td>
                        <td> <?php echo $value['nombre']; ?></td>
                        <td> <?php echo $value['apellido']; ?></td>
                        <td> <?php echo $value['cedula']; ?></td>
                        <td> <?php echo $value['edad']; ?></td>
                        <td> <?php echo $value['telefono']; ?></td>
                        <td><?php  echo $value['correo']; ?></td>
                        <td><?php  echo $value['direccion']; ?></td>
                        <td><?php  echo $value['anosresidencia']; ?></td>
                        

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