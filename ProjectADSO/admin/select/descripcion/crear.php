<?php
include ("../../bd.php");

//print_r($_POST);
//Insertar datos

if($_POST){
    
    $titulo=(isset($_POST["titulo"]))?$_POST["titulo"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    
    

    $sentencia=$conexion->prepare("INSERT INTO `informacion` 
    (`ID`,  `titulo`, `descripcion`) 
    VALUES (NULL, :titulo, :descripcion); ");

    
    $sentencia->bindParam(':titulo', $titulo);
    $sentencia->bindParam(':descripcion', $descripcion);
    

    $sentencia->execute();
    header("Location:index.php");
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
           
            
            <button type="submit" class="btn btn-success">Agregar Informacion</button>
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