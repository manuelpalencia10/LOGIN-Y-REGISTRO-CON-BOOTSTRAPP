<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "evidencia24";

try{
    $conexion = new PDO("mysql:host=$server; dbname=$database;", $username, $password);
    //echo("conexión establecida");
}catch(PDOException $error){
    echo("No se establecio conexión con la base de datos"." ".$error->getMessage());
}

?>