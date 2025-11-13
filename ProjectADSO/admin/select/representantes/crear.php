<?php
include ("../../bd.php");

//print_r($_POST);
//Insertar datos

if($_POST){
    $nombre=(isset($_POST["nombre"]))?$_POST["nombre"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    $linkx=(isset($_POST["linkx"]))?$_POST["linkx"]:"";
    $linklinkedin=(isset($_POST["linklinkedin"]))?$_POST["linklinkedin"]:"";
    

    $sentencia=$conexion->prepare("INSERT INTO `Representantes` 
    (`ID`, `Nombre`, `Descripcion`, `LinkX`, `LinkLinkedin`, `Foto`) 
    VALUES (NULL, :nombre, :descripcion, :linkx, :linklinkedin, :foto); ");

    //print_r($_FILES); //SOLO PARA FOTO
    $foto=(isset($_FILES["foto"]["name"]))?$_FILES["foto"]["name"]:"";
    //cambiar nombre
    $fecha_foto = new DateTime();
    $nombre_foto = $fecha_foto->getTimestamp()."_".$foto; 
    //print_r($nombre_foto);
    //subir temporalmente
    
    $tmp_foto= $_FILES["foto"]["tmp_name"];  
    
    if($tmp_foto!=""){
        
        move_uploaded_file($tmp_foto,"../../../img/representantes/".$nombre_foto);
       
    }

    $sentencia->bindParam(":nombre",$nombre);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->bindParam(":linkx",$linkx);
    $sentencia->bindParam(":linklinkedin",$linklinkedin);
    $sentencia->bindParam(":foto",$nombre_foto);

    $sentencia->execute();
    header("Location:index.php");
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
                    name="linklinkedin"
                    id="linklinkedin"
                    aria-describedby="helpId"
                    placeholder="Escribir el enlace"
                />
            
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label">Foto:</label>
                <input
                    type="file"
                    class="form-control"
                    name="foto"
                    id="foto"
                    aria-describedby="helpId"
                    placeholder=""
                />
            
            </div>
            <button type="submit" class="btn btn-success">Agregar Representante</button>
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