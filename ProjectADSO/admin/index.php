<?php 
session_start();

include("template/header.php"); ?>
<br/>

<div class="row align-items-md-stretch">
    <div class="col-md-12">
        <div
            class="h-100 p-5 border rounded-3"
        >
            <h2>Bienvenid@, <?php echo ucfirst($_SESSION["usuario"]); ?>. Este es su panel de administración.</h2>

            <p>
                Este espacio es para administrar su sitio web.
            </p>
            <button
                class="btn btn-outline-primary"
                type="button"
            >
                Iniciar Ahora
            </button>
        </div>
    </div>
    
</div>


<?php include("template/footer.php"); ?>
  
