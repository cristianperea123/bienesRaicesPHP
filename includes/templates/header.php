<?php
    //Cerrar sesion
    //isset es para validar si una variable esta definida
    //Esta condicion es para que si la $_SESSION no esta definida se inicie la sesion
    if(!isset($_SESSION)) {
        session_start();
    }

    $auth = $_SESSION['login'] ?? false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienes Raices</title>
    <link rel="stylesheet" href="/build/css/app.css">
</head>
<body>
    
    <header class="header <?php echo $inicio ? 'inicio' : ''; ?>"> 
<!--En el index creamos la variable $inicio inicializada en true para que se pase al include 'includes/templates/header.php'; Con la linea que esta adentro del <?php ; ?> evaluamos si la variable esta definida y si lo esta muestra el header completo, si no muestra el header incompleto.....La funcion echo isset ($inicio) ayuda a validar si una variable esta definida o no para no revelar las carpetas donde estan los archivos --> 
        <div class="contenedor contenido-header">
            <div class="barra">
                <a href="/"> 
                    <img src="/build/img/logo.svg" alt="Logotipo de Bienes Raices"> <!---antes de cada build colocamos el simbolo de / para que las paginas que creemos e otras carpetas puedan tener tambien los estilos css---->
                </a>

                <div class="mobile-menu">
                    <img src="/build/img/barras.svg" alt="icono menu responsive">
                </div>

                <div class="derecha">
                    <img class="dark-mode-boton" src="/build/img/dark-mode.svg">
                    <nav class="navegacion">
                        <a href="nosotros.php">Nosotros</a>
                        <a href="anuncios.php">Anuncios</a>
                        <a href="blog.php">Blog</a>
                        <a href="contacto.php">Contacto</a>
                        <?php if($auth): ?>
                            <a href="cerrar-sesion.php">Cerrar Sesión</a>
                        <?php endif; ?>
                        <!----Si la variable $auth es true se muestra el boton que cierre la sesion--->
                    </nav>
                </div>
                
            </div> <!--.barra-->
            <?php  echo $inicio ? "<h1>Venta de Casas y Departamentos Exclusivos de Lujo</h1>" : ''; ?> <!--esta linea es para que aparezca el eslogan de la pagina ya que se borro-->
        </div>
    </header>