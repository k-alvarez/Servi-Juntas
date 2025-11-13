<?php
//error mirar
error_reporting(E_ALL);
ini_set('display_errors', 1);

include ("../../bd.php");

//ELIMINAR DATOS

if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("DELETE FROM `informacion` WHERE ID=:id");
    
    $sentencia->bindParam(":id",$txtID);
   
    $sentencia->execute();

    header("Location:index.php");


}



//CONSULTA REPRESENTANTES DE LA BD

$sentencia=$conexion->prepare("SELECT * FROM `informacion` ");
$sentencia->execute();

$lista_descripcion= $sentencia->fetchAll(PDO::FETCH_ASSOC);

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
                        
                        <th scope="col">Titulo</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_descripcion as $key => $value) { ?>
                    <tr class="">
                        <td scope="row"><?php echo $value['ID']; ?></td>
                        
                        <td><?php  echo $value['titulo']; ?></td>
                        <td><?php  echo $value['descripcion']; ?></td>
                        <td><?php  echo $value['fecha_creacion']; ?></td>
                        <td>
                        
                            <a
                                name=""
                                id=""
                                class="btn btn-info"
                                href="editar.php?txtID=<?php echo $value['ID']; ?>"
                                role="button"
                                >Editar
                            </a>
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