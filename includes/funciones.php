<?php

require 'app.php';

//Con esta funcion podemos pasar si queremos incluir el header y la variables inicio para que en la pagina principal se muestre el header completo y en las otras paginas el header incompleto
function incluirTemplate( string  $nombre, bool $inicio = false ) {
    include TEMPLATES_URL . "/{$nombre}.php"; 
}


function estaAutenticado() : bool {
    session_start();

    $auth = $_SESSION['login'];
    if($auth) {
        return true;
    }
    return false;
}