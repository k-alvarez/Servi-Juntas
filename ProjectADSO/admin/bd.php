<?php

$servidor="localhost";
$baseDatos="Servi-Juntas";
$usuario="root";
$password="";

try{
    $conexion= new PDO("mysql:host=$servidor;dbname=$baseDatos", $usuario, $password);
    //echo "conectado";
}catch(Exception $error){
    echo $error->getMessage();
}

?>