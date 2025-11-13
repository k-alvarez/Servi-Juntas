<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../admin/template/header1.php");

include("../admin/bd.php");


$sentencia=$conexion->prepare("SELECT * FROM Representantes ORDER BY id  ASC limit 4 ");
$sentencia->execute();
$info_representantes=$sentencia->fetchALL(PDO::FETCH_ASSOC);

$sentencia = $conexion->prepare("SELECT * FROM informacion WHERE titulo = '¿Quiénes somos?' LIMIT 1");

$sentencia->execute();
$info_nosotros = $sentencia->fetch(PDO::FETCH_ASSOC);


?> 
<section class="container mt-5 text-center">
    <h4 class="fw-bold" style="color: #418989;"><?php echo $info_nosotros['titulo']; ?></h4>
    <p class="lead" style="color: #6c757d; font-style: italic;"><?php echo $info_nosotros['descripcion']; ?></p>
</section>
<!-- Representantes -->


    <h2 class="text-center" style="color: #418989; font-weight: bold;">Representantes</h2>
    <p class="text-center" style="font-style: italic; color: #6c757d;">Conozca a las personas que lideran nuestra comunidad</p>
    <div class="row mt-4">
        <?php foreach($info_representantes as $representantes){ ?>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow rounded-4 h-100">
                    <img src="../img/Represent/<?php echo $representantes['Foto']; ?>" class="card-img-top rounded-top" alt="representante">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold" style="color: #418989;"><?php echo $representantes['Nombre']; ?></h5>
                        <p class="card-text text-muted"><?php echo $representantes['Descripcion']; ?></p>
                        <div class="mt-3">
                            <?php if (!empty($representantes['LinkX'])) { ?>
                                <a href="<?php echo $representantes['LinkX']; ?>" target="_blank" class="me-2" style="color: #418989;">
                                    <i class="fab fa-x-twitter fa-lg"></i>
                                </a>
                            <?php } ?>
                            <?php if (!empty($representantes['LinkLinkedin'])) { ?>
                                <a href="<?php echo $representantes['LinkLinkedin']; ?>" target="_blank" style="color: #418989;">
                                    <i class="fab fa-linkedin fa-lg"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
<br> <br>
<?php include("../admin/template/footer1.php"); ?>