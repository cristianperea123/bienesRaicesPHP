<?php

// Importar la conexión
require 'includes/config/database.php';
$db = conectarDB();

// Crear un email y password
$email = "correo@correo.com";
$password = "123456";

$passwordHash = password_hash($password, PASSWORD_BCRYPT); //Para hashear el password

// Query para crear el usuario. CADA VEZ QUE ACTUALIZAMOS LA PAGINA http://localhost:3000/usuario.php SE CREA UN USUARIO EN LA BASE DE DATOS
$query = " INSERT INTO usuarios (email, password) VALUES ( '$email', '$passwordHash'); ";

//echo $query;

// Agregarlo a la base de datos y luego le pasamos el query a realizar
mysqli_query($db, $query);