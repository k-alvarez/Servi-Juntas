<?php 
include ("../../bd.php");

//print_r($_POST);
//Insertar datos

if($_POST){
    $Njunta=(isset($_POST["Njunta"]))?$_POST["Njunta"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    $link=(isset($_POST["link"]))?$_POST["link"]:"";
    //print_r($Njunta);
    $sentencia=$conexion->prepare("INSERT INTO `banner` 
        (`ID`, `NombreJunta`, `Descripcion`, `Link`) 
        VALUES (NULL, :Njunta, :descripcion, :link); ");

    $sentencia->bindParam(":Njunta",$Njunta);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->bindParam(":link",$link);

    $sentencia->execute();
    header("Location:index.php");
}

include ("../../template/header.php"); ?> 
<br />


    <div class="card">
        <div class="card-header">Banners</div>
        <div class="card-body">
            
            <form action="" method="post">

            <div class="mb-3">
                <label for="NJunta" class="form-label">Junta de Accion Comunal:</label>
                <input
                    type="text"
                    class="form-control"
                    name="Njunta"
                    id="Njunta"
                    aria-describedby="helpId"
                    placeholder="Escribir el nombre de la JUnta de accion comunal"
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
                    placeholder="Descripcion del banner"
                />
            
            </div>
            <div class="mb-3">
                <label for="link" class="form-label">Link:</label>
                <input
                    type="text"
                    class="form-control"
                    name="link"
                    id="link"
                    aria-describedby="helpId"
                    placeholder="Escribir el enlace"
                />
            
            </div>
            <button type="submit" class="btn btn-success">Crear banner</button>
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