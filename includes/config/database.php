<?php 

/* Los : mysqli significa que va a retornar una coneccion de mysql*/
function conectarDB() : mysqli {
    /* Para conectar a la base de datos colocamos la ubicacion de la base, usuario, contraseña y el nombre de la base de datos*/
    $db = mysqli_connect('localhost', 'root', 'root', 'bienesraices_crud');

    if(!$db) {
        echo "Error no se pudo conectar";
        exit;
    } 
    return $db;
    
}