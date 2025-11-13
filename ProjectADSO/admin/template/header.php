<?php 

session_start();
//print_r($_SESSION);

$url_base="http://localhost/ProjectADSO/admin/"; 

//if(lisset($_SESSION["Usuario"])){
  //  header("Location:".$url_base."login.php");
//}

?> 
<!doctype html>
<html lang="en">
    <head>
        <title>Administrador</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->

            <nav class="navbar navbar-expand navbar-light bg-light">
                <div class="nav navbar-nav">
                    <a class="nav-item nav-link active" href="<?php echo $url_base;?>index.php" aria-current="page">Administrador</a>

                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/banners/">Banners</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/Novedades/">Novedades</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/descripcion/">Descripcion</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/representantes/">Nosotros</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/contactenos/">Contactenos</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/Registro/">Registro</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/Alquiler/">Alquiler</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/pqrs/">PQRS</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>select/Usuario/">Usuario</a>
                    <a class="nav-item nav-link" href="<?php echo $url_base;?>cerrar.php">Cerrar sesion</a>
                    

                </div>
            </nav>
            

        </header>
        <main>
        <section class="container">