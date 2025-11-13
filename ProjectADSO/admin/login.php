<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("bd.php");

if ($_POST) {
    $usuario = $_POST["usuario"] ?? "";
    $password = $_POST["password"] ?? "";

    $sentencia = $conexion->prepare("SELECT * FROM Usuario WHERE usuario = :usuario");
    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->execute();

    $usuario_encontrado = $sentencia->fetch(PDO::FETCH_ASSOC);

    if ($usuario_encontrado && password_verify($password, $usuario_encontrado["password"])) {
        $_SESSION["usuario"] = $usuario_encontrado["usuario"];
        $_SESSION["logueado"] = true;
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "⚠️ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #418989, #6dd5fa);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .form-label i {
            margin-right: 5px;
        }

        .btn-primary {
            background-color: #418989;
            border: none;
        }

        .btn-primary:hover {
            background-color: #076d96;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="text-center mb-4"><i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión</h3>

        <?php if (isset($mensaje)) { ?>
            <div class="alert alert-danger text-center"><?php echo $mensaje; ?></div>
        <?php } ?>

        <form action="login.php" method="post">
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-person-fill"></i> Usuario</label>
                <input type="text" name="usuario" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-lock-fill"></i> Contraseña</label>
                <input type="password" name="password" class="form-control" id="password" required>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="verPassword" onclick="togglePassword()">
                    <label class="form-check-label" for="verPassword">Mostrar contraseña</label>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-door-open-fill"></i> Entrar</button>
                <a href="../index.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        function togglePassword() {
            var pass = document.getElementById("password");
            pass.type = pass.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>


