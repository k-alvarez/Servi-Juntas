<?php include("includes/header.php"); ?>

<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
  }

  nav {
    background-color: #2c7da0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    padding: 10px 20px;
    color: white;
  }

  nav .logo {
    font-size: 1.5em;
    font-weight: bold;
  }

  nav .menu-toggle {
    display: none;
    font-size: 1.5em;
    cursor: pointer;
  }

  nav ul {
    list-style: none;
    display: flex;
    gap: 20px;
    margin: 0;
    padding: 0;
  }

  nav ul li {
    position: relative;
  }

  nav ul li a {
    color: white;
    text-decoration: none;
    padding: 8px 10px;
    display: block;
  }

  nav ul li:hover > ul {
    display: block;
  }

 

  

 .hero {
  background-color: #fafdfdff;
  color: #418989;
  padding: 40px 20px;
  text-align: center;

  /* Contorno agregado */
  border: 4px solid #418989; /* blanco con transparencia */
  
  
}

  .hero h1 {
    margin: 0;
    font-size: 2.5em;
  }

  .hero p {
    font-size: 1.2em;
    margin-top: 10px;
  }



 


</style>


<?php 
include("admin/bd.php");

//conexion con bd tabla banner
$sentencia=$conexion->prepare("SELECT * FROM banner ORDER BY id  DESC limit 1 ");
$sentencia->execute();
$info_banner=$sentencia->fetchALL(PDO::FETCH_ASSOC);
//print_r($info_banner);

//conexion con bd tabla Novedades
$sentencia=$conexion->prepare("SELECT * FROM Novedades ORDER BY id  ASC limit 3 ");
$sentencia->execute();
$info_novedades=$sentencia->fetchALL(PDO::FETCH_ASSOC);
//print_r($info_banner);

//conexion con bd tabla Representantes
$sentencia=$conexion->prepare("SELECT * FROM Representantes ORDER BY id  ASC limit 4 ");
$sentencia->execute();
$info_representantes=$sentencia->fetchALL(PDO::FETCH_ASSOC);
//print_r($info_banner);

//Asegurar que la informacion de formulario de contacto quede registrada en bd
if($_POST){
    //print_r($_POST);
    $nombre= filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
    $correo= filter_var($_POST["correo"], FILTER_VALIDATE_EMAIL);
    $mensaje= filter_var($_POST["mensaje"], FILTER_SANITIZE_STRING);
    if($nombre && $correo && $mensaje){
        $sql=("INSERT INTO `Contacto`
        (`ID`, `Nombre`, `Correo`, `Mensaje`) VALUES (NULL, :nombre, :correo,:mensaje)");
        $sentencia=$conexion->prepare($sql);
        $sentencia->bindParam(":nombre",$nombre);
        $sentencia->bindParam(":correo",$correo);
        $sentencia->bindParam(":mensaje",$mensaje);
        $sentencia->execute();
    }
    header("Location:index.php");
}


?>



<!doctype html>
<html lang="en">
    <head>
        <title>Servi-Juntas</title>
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
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
            crossorigin="anonymous"
            referrerpilicy="no-referrer"
        />

        
    </head>

    <body>

    <nav class="navbar navbar-expand-lg " style="background-color: #fdffff;">
    <div class="container-fluid">
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link disabled" style="color: #418989">Junta De Accion Comunal</a>
                </li>
            </ul>
            <form class="d-flex" role="search">
                <li class="navbar-brand nav-link">
                    <a class="nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-fill" viewBox="0 0 16 16" style="color: #418989">
                            <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z"/>
                            <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6Z"/>
                        </svg>
                    Cr 22A N° 22 22
                    </a>    
                </li>
                <li class="navbar-brand nav-link">
                    <a class="nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16" style="color: #418989">
                            <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                        </svg>
                    313 444 4444
                    </a>
                </li>
                <li class="navbar-brand nav-link">
                    <a class="nav-link" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16" style="color: #418989">
                            <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                        </svg>
                    como llegar
                    </a>
                </li>
                <a class="btn text-light" href="admin/login.php" style="background-color: #418989">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"  >
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                    </svg>
                    LogIn
                </a>
            </form>
        </div>
    </div>
    </nav>

    <nav class="navbar navbar-expand-lg  py-4" style="background-color: #418989">
        <div class="container-fluid ">
            <?php
                foreach($info_banner as $banner){
            ?>
            <a class="navbar-brand text-light" href="#"><?php echo $banner['NombreJunta']; ?></a>
            <?php }?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                </ul>
                <form class="d-flex" role="search">
                    <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                        <li class="nav-item">
                            <a class="nav-link active text-light" aria-current="page" href="#Novedades">&emsp;Novedades</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-light" aria-current="page" href="nosotros/nosotros.php">&emsp;Nosotros</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-light" href="#Servicios" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            &emsp;Servicios
                            </a>
                            <ul class="dropdown-menu " >
                                <li><a class="dropdown-item" style="color: #418989" href="registro/registro.php">Registro JAC</a></li>
                                <li><a class="dropdown-item" style="color: #418989" href="salon/alquiler.php">Alquiler de salon</a></li>
                                <li><a class="dropdown-item" style="color: #418989" href="pqrs/pqrs.php">PQRS</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-light" aria-current="page" href="contactenos/contactenos.php">&emsp;Contactenos</a>
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </nav>

 <!------banner ---------->

<div class="hero">
    <?php
    foreach($info_banner as $banner){
    ?>
  <h1>Bienvenidos al <?php echo $banner['NombreJunta']; ?></h1>
  <p><?php echo $banner['Descripcion']; ?> </p>
  
  <a href="registro/registro.php" class="btn text-light" style="background-color: #418989"><?php echo $banner['Link']; ?></a>
                
                <?php }?>


</div>
<br>

  <!------Actividades ---------->
<section id="Novedades" class="container mt-3 text-center">
  <h2 style="color: black;">Enterate de las novedades de nuestra Junta de Acción Comunal</h2>
  <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
  
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">
      <?php foreach($info_novedades as $index => $novedades) { ?>
        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>" data-bs-interval="10000">
          <img src="img/novedades/<?php echo $novedades['Foto']; ?>" class="rounded mx-auto d-block w-70" style="background:url('img/fondo.jpg') center/cover no-repeat; height:600px;" alt="repre 1">
          
          <!-- TEXTO DEBAJO DE LA IMAGEN -->
          <div class="mt-3">
            <h2 style="color:  black;"><?php echo $novedades['Titulo']; ?></h2>
            <h3 style="color: #418989;"><?php echo $novedades['Descripcion']; ?></h3>
            <a href="Novedades/informe.pdf" download="ReporteMensual" style="text-decoration: none;">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-file-earmark-arrow-down" viewBox="0 0 16 16" style="color: #418989">
                <path d="M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293z"/>
                <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
              </svg>
              <h4 style="color: #076d96"><?php echo $novedades['TituloDescarga']; ?></h4>
            </a>
          </div>
        </div>
      <?php } ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>

  </div>
</section>


<br>




     <footer class=" text-light text-center py-2" style="background-color: #418989" >
            <!-- place footer here -->
            <p>&copy; <?php echo date('Y'); ?> Servi-Juntas. Todos los derechos reservados.</p>
        
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>