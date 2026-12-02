<?php
$host = 'localhost';
$user = 'root';
$password = '12345678';
$dbName= 'crud_app';
try {
    $conexion = new mysqli($host, $user, $password, $dbName);
    echo "<h1>Conexion realizada</h1>";
} catch (mysqli_sql_exception $e) {
    die('Error en conexion: ' . $e->getMessage());
}
