<?php
include ("../../bd.php");

//MOSTRAR INFORMACION PARA EDITAR
if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("SELECT * FROM `Novedades` WHERE ID=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $titulo=$registro["Titulo"];
    $descripcion=$registro["Descripcion"];
    $titulodescarga=$registro["TituloDescarga"];
    $foto=$registro["Foto"];
}

//ACTUALIZAR INFORMACION
if($_POST){
    $titulo=(isset($_POST["titulo"]))?$_POST["titulo"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    $titulodescarga=(isset($_POST["titulodescarga"]))?$_POST["titulodescarga"]:"";

    $sentencia=$conexion->prepare(" UPDATE `Novedades` 
        SET Titulo=:titulo, Descripcion=:descripcion, TituloDescarga=:titulodescarga
        WHERE ID=:id");


    $sentencia->bindParam(":titulo",$titulo);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->bindParam(":titulodescarga",$titulodescarga);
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
        <div class="card-header">Novedades</div>
        <div class="card-body">
            
            <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="titulo" class="form-label">Titulo:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $titulo; ?>"
                    name="titulo"
                    id="titulo"
                    aria-describedby="helpId"
                    placeholder="Escribir el nombre del representante"
                />
            
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripcion:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $descripcion; ?>"
                    name="descripcion"
                    id="descripcion"
                    aria-describedby="helpId"
                    placeholder="Descripcion del representante"
                />
            
            </div>
            <div class="mb-3">
                <label for="titulodescarga" class="form-label">Titulo del link de descarga:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $titulodescarga; ?>"
                    name="titulodescarga"
                    id="titulodescarga"
                    aria-describedby="helpId"
                    placeholder="Escribir el enlace"
                />
            
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label">Foto:</label>
                <img src="<?php echo $foto; ?>" />
                <input
                    type="file"
                    class="form-control"
                    name="foto"
                    id="foto"
                    aria-describedby="helpId"
                    placeholder=""
                />
            
            </div>
            <button type="submit" class="btn btn-success">Editar Representante</button>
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