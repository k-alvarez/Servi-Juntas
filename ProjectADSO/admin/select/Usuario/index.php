<?php
include ("../../bd.php");

//ELIMINAR DATOS

if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("DELETE FROM `Usuario` WHERE ID=:id");
    
    $sentencia->bindParam(":id",$txtID);
   
    $sentencia->execute();

    header("Location:index.php");


}



//LLAMAR Y CONSULTA EN LA BD

$sentencia=$conexion->prepare("SELECT * FROM `Usuario` ");
$sentencia->execute();

$lista_usuario= $sentencia->fetchAll(PDO::FETCH_ASSOC);

include ("../../template/header.php"); 
?>

<br />
<div class="card">

    
        <a
            name=""
            id=""
            class="btn btn-primary"
            href="crear.php"
            role="button"
            >Agregar Registros
        </a>
    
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
                        <th scope="col">Usuario</th>
                        <th scope="col">Password</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_usuario as $key => $value) { ?>
                    <tr class="">
                        <td scope="row"><?php echo $value['ID']; ?></td>
                        <td> <?php echo $value['usuario']; ?></td>
                        <td>*****</td>
                        <td> <?php echo $value['correo']; ?> </td>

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