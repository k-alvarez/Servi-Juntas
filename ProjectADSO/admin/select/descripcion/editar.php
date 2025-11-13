<?php
//error mirar
error_reporting(E_ALL);
ini_set('display_errors', 1);

include ("../../bd.php");

//MOSTRAR INFORMACION PARA EDITAR
if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("SELECT * FROM `informacion` WHERE ID=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    
    $titulo=$registro["titulo"];
    $descripcion=$registro["Descripcion"];
    $fecha_creacion=$registro["fecha_creacion"];
 
}

//ACTUALIZAR INFORMACION
if($_POST){
    
    $titulo=(isset($_POST["titulo"]))?$_POST["titulo"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    
    

    $sentencia=$conexion->prepare(" UPDATE `informacion` 
        SET titulo=:titulo, descripcion=:descripcion
        WHERE ID=:id");


    
    $sentencia->bindParam(":titulo",$titulo);
    $sentencia->bindParam(":descripcion",$descripcion);
    
    $sentencia->bindParam(":id",$txtID);
    //$sentencia->bindParam(":foto",$nombre_foto);

    $sentencia->execute();
    header("Location:index.php");

    
    //print_r($_POST);

}

include ("../../template/header.php"); 

?>

<br/>

<div class="card">
        <div class="card-header">Informacion</div>
        <div class="card-body">
            
            <form action="" method="post" enctype="multipart/form-data">

            
            <div class="mb-3">
                <label for="titulo" class="form-label">Titulo:</label>
                <input
                    type="text"
                    class="form-control"
                    name="titulo"
                    id="titulo"
                    aria-describedby="helpId"
                    placeholder="Descripcion del tituloe"
                />
            
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripcion:</label>
                <input
                    type="text"
                    class="form-control"
                    name="descripcion"
                    id="descripcion"
                    aria-describedby="helpId"
                    placeholder="describa la JAC"
                />
            
            </div>
           
            
            <button type="submit" class="btn btn-success">Editar Informacion</button>
            <a
                name=""
                id=""
                class="btn btn-primary"
                href="index.php"
                role="button"
                >Cancelar</a
            >
            


            </form>
            


        </div>
        <div class="card-footer text-muted"></div>
    </div>



<?php include ("../../template/footer.php"); ?> 