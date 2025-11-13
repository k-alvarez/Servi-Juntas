<?php
include ("../../bd.php");

//print_r($_POST);
//Insertar datos

if($_POST){
    $titulo=(isset($_POST["titulo"]))?$_POST["titulo"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    $titulodescarga=(isset($_POST["titulodescarga"]))?$_POST["titulodescarga"]:"";
    

    $sentencia=$conexion->prepare("INSERT INTO `Novedades` 
    (`ID`, `Titulo`, `Descripcion`, `TituloDescarga`, `Foto`) 
    VALUES (NULL, :titulo, :descripcion, :titulodescarga, :foto); ");

    //print_r($_FILES); //SOLO PARA FOTO
    $foto=(isset($_FILES["foto"]["name"]))?$_FILES["foto"]["name"]:"";
    //cambiar nombre
    $fecha_foto = new DateTime();
    $nombre_foto = $fecha_foto->getTimestamp()."_".$foto; 
    //print_r($nombre_foto);
    //subir temporalmente
    
    $tmp_foto= $_FILES["foto"]["tmp_name"];  
    
    if($tmp_foto!=""){
        
        move_uploaded_file($tmp_foto,"../../../img/novedades/".$nombre_foto);
       
    }

    $sentencia->bindParam(":titulo",$titulo);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->bindParam(":titulodescarga",$titulodescarga);
    $sentencia->bindParam(":foto",$nombre_foto);

    $sentencia->execute();
    header("Location:index.php");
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
                    name="titulodescarga"
                    id="titulodescarga"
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
            <button type="submit" class="btn btn-success">Agregar Novedad</button>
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