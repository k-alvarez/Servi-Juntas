<?php
include ("../../bd.php");

//MOSTRAR INFORMACION PARA EDITAR
if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("SELECT * FROM `Representantes` WHERE ID=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $nombre=$registro["Nombre"];
    $descripcion=$registro["Descripcion"];
    $linkx=$registro["LinkX"];
    $linklinkedin=$registro["LinkLinkedin"];
    $foto=$registro["Foto"];
}

//ACTUALIZAR INFORMACION
if($_POST){
    $nombre=(isset($_POST["nombre"]))?$_POST["nombre"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    $linkx=(isset($_POST["linkx"]))?$_POST["linkx"]:"";
    $linklinkedin=(isset($_POST["linklinkedin"]))?$_POST["linklinkedin"]:"";

    $sentencia=$conexion->prepare(" UPDATE `Representantes` 
        SET Nombre=:nombre, Descripcion=:descripcion, LinkX=:linkx, LinkLinkedin=:linklinkedin
        WHERE ID=:id");


    $sentencia->bindParam(":nombre",$nombre);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->bindParam(":linkx",$linkx);
    $sentencia->bindParam(":linklinkedin",$linklinkedin);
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
        <div class="card-header">Representantes</div>
        <div class="card-body">
            
            <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $nombre; ?>"
                    name="nombre"
                    id="nombre"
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
                <label for="linkx" class="form-label">Link X:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $linkx; ?>"
                    name="linkx"
                    id="linkx"
                    aria-describedby="helpId"
                    placeholder="Escribir el enlace"
                />
            
            </div>
            <div class="mb-3">
                <label for="linklinkedin" class="form-label">Link Linkedin:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $linklinkedin; ?>"
                    name="linklinkedin"
                    id="linklinkedin"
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