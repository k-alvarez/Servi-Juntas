<?php
include ("../../bd.php");

//print_r($_POST);
//Insertar datos

if($_POST){
    $usuario=(isset($_POST["usuario"]))?$_POST["usuario"]:"";
    $password=(isset($_POST["password"]))?$_POST["password"]:"";
    $password = password_hash($password, PASSWORD_DEFAULT);

    $correo=(isset($_POST["correo"]))?$_POST["correo"]:"";
    
    

    $sentencia=$conexion->prepare("INSERT INTO `Usuario` 
    (`ID`, `Usuario`, `Password`, `Correo`) 
    VALUES (NULL, :usuario, :password, :correo ); ");

    $sentencia->bindParam(":usuario",$usuario);
    $sentencia->bindParam(":password",$password);
    $sentencia->bindParam(":correo",$correo);

    $sentencia->execute();
    header("Location:index.php");
}

include ("../../template/header.php"); 

?>

<br/>

<div class="card">
        <div class="card-header">Usuarios</div>
        <div class="card-body">
            
            <form action="" method="post" >

            <div class="mb-3">
                <label for="usuario" class="form-label">Nombre de usuario:</label>
                <input
                    type="text"
                    class="form-control"
                    name="usuario"
                    id="usuario"
                    aria-describedby="helpId"
                    placeholder="Escribir el nombre del usuario"
                />
            
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input
                    type="password"
                    class="form-control"
                    name="password"
                    id="password"
                    aria-describedby="helpId"
                    placeholder="Escribir Password"
                />
            
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo:</label>
                <input
                    type="email"
                    class="form-control"
                    name="correo"
                    id="correo"
                    aria-describedby="helpId"
                    placeholder="Escribir el correo"
                />
            
            </div>
            <button type="submit" class="btn btn-success">Agregar Usuario</button>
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