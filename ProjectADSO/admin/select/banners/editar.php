<?php 

include ("../../bd.php");
//MOSTRAR INFORMACION PARA EDITAR
if(isset($_GET['txtID'])){
    $txtID=(isset($_GET["txtID"]))?$_GET["txtID"]:"";

    $sentencia=$conexion->prepare("SELECT * FROM `banner` WHERE ID=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();

    $registro=$sentencia->fetch(PDO::FETCH_LAZY);
    $Njunta=$registro["NombreJunta"];
    $descripcion=$registro["Descripcion"];
    $link=$registro["Link"];
}

//ACTUALIZAR INFORMACION
if($_POST){
    $Njunta=(isset($_POST["Njunta"]))?$_POST["Njunta"]:"";
    $descripcion=(isset($_POST["descripcion"]))?$_POST["descripcion"]:"";
    $link=(isset($_POST["link"]))?$_POST["link"]:"";

    $sentencia=$conexion->prepare(" UPDATE `banner` 
        SET NombreJunta=:Njunta, Descripcion=:descripcion, Link=:link
        WHERE ID=:id");

    $sentencia->bindParam(":Njunta",$Njunta);
    $sentencia->bindParam(":descripcion",$descripcion);
    $sentencia->bindParam(":link",$link);
    $sentencia->bindParam(":id",$txtID);

    $sentencia->execute();
    header("Location:index.php");
    //print_r($_POST);

}


include ("../../template/header.php"); 




?> 

<br />
    <div class="card">
        <div class="card-header">Banners</div>
        <div class="card-body">
            
            <form action="" method="post">

            <div class="mb-3">
                <label for="Njunta" class="form-label">Junta de accion comunal:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $Njunta; ?>"
                    name="Njunta"
                    id="Njunta"
                    aria-describedby="helpId"
                    placeholder="Escribir nombre de la Junta de accion comunal"
                />
            
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripcion::</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $descripcion; ?>"
                    name="descripcion"
                    id="descripcion"
                    aria-describedby="helpId"
                    placeholder="Descripcion"
                />
            
            </div>
            <div class="mb-3">
                <label for="link" class="form-label">Link:</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $link; ?>"
                    name="link"
                    id="link"
                    aria-describedby="helpId"
                    placeholder="Escribir el enlace"
                />
            
            </div>
            <button type="submit" class="btn btn-success">Modificar</button>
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