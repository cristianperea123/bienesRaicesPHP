<?php 

    //Para que al darle click en el anuncio de la pagina principal nos lleve a la info del anuncio traida desde la base de datos
    $id = $_GET['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    //Esta condicion es para validar si no hay un id en el anuncio el usuario se redirigido a la pagina principal
    if(!$id) {
        header('Location: /');
    }

    // Importar la conexión
    require 'includes/config/database.php';
    $db = conectarDB();


    // consultar
    $query = "SELECT * FROM propiedades WHERE id = {$id}";

    // obtener resultado
    $resultado = mysqli_query($db, $query);

    //num_rows es una propiedad que aparece en el objecto. En este caso lo utilizamos para validar si exite un id y si no podemos redireccionar al usuario. num_rows son los numeros de filas que aparecen en esta propiedad en el objeto. Si aparece en 0 cuando se consulta el objeto es por que ese id no existe
    if(!$resultado->num_rows) {
        header('Location: /');
    } 
    
    $propiedad = mysqli_fetch_assoc($resultado);


    require 'includes/funciones.php';
    incluirTemplate('header');
?>

    <main class="contenedor seccion contenido-centrado">
        <h1><?php echo $propiedad['titulo']; ?></h1>

     
        <img loading="lazy" src="/imagenes/<?php echo $propiedad['imagen']; ?>" alt="imagen de la propiedad">

        <div class="resumen-propiedad">
            <p class="precio">$<?php echo $propiedad['precio']; ?></p>
            <ul class="iconos-caracteristicas">
                <li>
                    <img class="icono" loading="lazy" src="build/img/icono_wc.svg" alt="icono wc">
                    <p><?php echo $propiedad['wc']; ?></p>
                </li>
                <li>
                    <img class="icono" loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento">
                    <p><?php echo $propiedad['estacionamiento']; ?></p>
                </li>
                <li>
                    <img class="icono"  loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono habitaciones">
                    <p><?php echo $propiedad['habitaciones']; ?></p>
                </li>
            </ul>

            <?php echo $propiedad['descripcion']; ?>
        </div>
    </main>

<?php 
    mysqli_close($db);

    incluirTemplate('footer');
?>