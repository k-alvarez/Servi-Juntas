<?php
include ("../../bd.php");

//ELIMINAR DATOS

if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("DELETE FROM `Representantes` WHERE ID=:id");
    
    $sentencia->bindParam(":id",$txtID);
   
    $sentencia->execute();

    header("Location:index.php");


}



//CONSULTA REPRESENTANTES DE LA BD

$sentencia=$conexion->prepare("SELECT * FROM `Representantes` ");
$sentencia->execute();

$lista_representantes= $sentencia->fetchAll(PDO::FETCH_ASSOC);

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
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">Redes Sociales</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_representantes as $key => $value) { ?>
                    <tr class="">
                        <td scope="row"><?php echo $value['ID']; ?></td>
                        <td> <?php echo $value['Nombre']; ?></td>
                        <td><?php  echo $value['Descripcion']; ?></td>
                        <td>
                            <?php  echo $value['LinkX']; ?><br/>
                            <?php  echo $value['LinkLinkedin']; ?>
                        </td>
                        <td> <?php echo $value['Foto']; ?> </td>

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