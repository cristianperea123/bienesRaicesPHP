<!----Index del admin--->

<?php 

    //Proteger las paginas y mantener la sesion en un navegador que ya hayamos iniciado sesion
    require '../includes/funciones.php';
    $auth = estaAutenticado();

    if(!$auth) {
        header('Location: /');
    }


    // Importar la conexión. Solo requiere salise una vez de la carpeta y no 2 veces
    require '../includes/config/database.php';
    $db = conectarDB();

    // Escribir el Query
    $query = "SELECT * FROM propiedades";

    // Consultar la BD 
    $resultadoConsulta = mysqli_query($db, $query);

    //mostrar mensaje condicional
    $resultado = $_GET['resultado'] ?? null; //Pasa pasar un mensaje de creado correctamente desde el archivo de crear.php cuando se cree una propiedad
    // $_GET es una super global y en este caso lo utilizamos para mostrar mensajes
    // con ?? null buscamos el valor resultado=1 en la URL, si no lo tiene le asigna null para que cuando creemos un anuncio muestro el mesnaje de creado, si no no muestra el mensaje hasta que se cree una propiedad con el formulario


    //ELIMINAR UN ANUNCIO
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if($id) {

            // Eliminar el archivo
            $query = "SELECT imagen FROM propiedades WHERE id = $id";

            $resultado = mysqli_query($db, $query);
            $propiedad = mysqli_fetch_assoc($resultado);
            
            unlink('../imagenes/' . $propiedad['imagen']); //PAra eliminar un archivo desde la carpeta e imagenes
    
            // Eliminar la propiedad de la pantalla de admin
            $query = "DELETE FROM propiedades WHERE id = $id";
            $resultado = mysqli_query($db, $query);

            if($resultado) {
                header('location: /admin?resultado=3');
            }
        }

        
    }


    //mIncluir un template
     
    incluirTemplate('header');
?>

    <main class="contenedor seccion">
        <!----Con la funcion intval convertimos la variables $resultado en un entero apra que se peuda mostrar los mensajes de creado o no creado exitosamente --->
        <h1>Administrador de Bienes Raices</h1>
        <?php if( intval( $resultado ) === 1): ?>
            <p class="alerta exito">Anuncio Creado Correctamente</p>
        <?php elseif( intval( $resultado ) === 2 ): ?>
            <p class="alerta exito">Anuncio Actualizado Correctamente</p>
        <?php elseif( intval( $resultado ) === 3 ): ?>
            <p class="alerta exito">Anuncio Eliminado Correctamente</p>
        <?php endif; ?>

        <a href="/admin/propiedades/crear.php" class="boton boton-verde">Nueva Propiedad</a>

        <table class="propiedades">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Imagen</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody> <!-- Mostrar los Resultados -->
                <?php while( $propiedad = mysqli_fetch_assoc($resultadoConsulta)): ?>
                <tr>
                    <td><?php echo $propiedad['id']; ?></td>
                    <td><?php echo $propiedad['titulo']; ?></td>
                    <td> <img src="/imagenes/<?php echo $propiedad['imagen']; ?>" class="imagen-tabla"> </td>
                    <td>$ <?php echo $propiedad['precio']; ?></td>
                    <td>
                        <form method="POST" class="w-100">

                            <input type="hidden" name="id" value="<?php echo $propiedad['id']; ?>"> <!---El atributo type="hidden" es para que envie el id de forma oculta-->

                            <input type="submit" class="boton-rojo-block" value="Eliminar">
                        </form>
                        
                        <a href="admin/propiedades/actualizar.php?id=<?php echo $propiedad['id']; ?>" class="boton-amarillo-block">Actualizar</a> <!---Ene sta linea pasamos el id directamente de la base de datos para que el sistema ya sepa que propiedad debe de actualizar----->
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

<?php 

    // Cerrar la conexion
    mysqli_close($db);

    incluirTemplate('footer');
?>