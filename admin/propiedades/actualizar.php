<?php 

//Proteger las paginas y mantener la sesion en un navegador que ya hayamos iniciado sesion
require '../../includes/funciones.php'; 
$auth = estaAutenticado();

if(!$auth) {
    header('Location: /');
}


// Validar la URL por ID válido
    $id = $_GET['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT); //PAra validar que si se ingrese un id

    //Esta funcion es para que si ingresan un id que no este en la base de datos direccione al usuario al panel principal y no este jugando con meter datos errados
    if(!$id) {
        header('Location: /admin');
    }
    //Base de datos
    
    require '../../includes/config/database.php'; 
    //A la bariable $db le estoy asignando el contenido de la funcion conectarDB();
     $db = conectarDB();

    // Obtener los datos de la propiedad para poder que el formualrio de actualizacion traiga los datos de la base de datos
    $consulta = "SELECT * FROM propiedades WHERE id = $id";
    $resultado = mysqli_query($db, $consulta);
    $propiedad = mysqli_fetch_assoc($resultado);

    // Consultar para obtener los vendedores
    $consulta = "SELECT * FROM vendedores";
    $resultado = mysqli_query($db, $consulta);


    // Arreglo con mensajes de errores
    $errores = [];

    //Para que el formulario traiga los valores guardados en cada campo de la base de datos. No traemos la imagen ya que revela la ruta de la imagen en el server y por seguridad no se debe de hacer.
    $titulo = $propiedad['titulo'];
    $precio = $propiedad['precio'];
    $descripcion = $propiedad['descripcion'];
    $habitaciones = $propiedad['habitaciones'];
    $wc = $propiedad['wc'];
    $estacionamiento = $propiedad['estacionamiento'];
    $vendedorId = $propiedad['vendedorId'];
    $imagenPropiedad = $propiedad['imagen'];

     // Ejecutar el código después de que el usuario envia el formulario
    if($_SERVER['REQUEST_METHOD'] === 'POST') {

        //echo "<pre>";
        //var_dump($_POST);
        //echo "</pre>";
        
        /*La funcion mysqli_real_escape_string( $db,  $_POST['titulo'] ); es para sanetizar la entrada de datos mediante html y evitar que nos inyecten codigo sql malicioso, recibe como parametro la variable de la base de datos y los que vamos a validar*/
        $titulo = mysqli_real_escape_string( $db,  $_POST['titulo'] );
        $precio = mysqli_real_escape_string( $db,  $_POST['precio'] );
        $descripcion = mysqli_real_escape_string( $db,  $_POST['descripcion'] );
        $habitaciones = mysqli_real_escape_string( $db,  $_POST['habitaciones'] );
        $wc = mysqli_real_escape_string( $db,  $_POST['wc'] );
        $estacionamiento = mysqli_real_escape_string( $db,  $_POST['estacionamiento'] );
        $vendedorId = mysqli_real_escape_string( $db,  $_POST['vendedor'] );
        $creado = date('Y/m/d');


        // Asignar files hacia una variable
        $imagen = $_FILES['imagen'];
        

        //Validar si el usuario ingresa los datos e el formulario
        if(!$titulo) {
            $errores[] = "Debes añadir un titulo";
        }

        if(!$precio) {
            $errores[] = 'El Precio es Obligatorio';
        }

        //PAra validar que la descripcion no se ingerior a 50 caracteres
        if( strlen( $descripcion ) < 50 ) {
            $errores[] = 'La descripción es obligatoria y debe tener al menos 50 caracteres';
        }

        if(!$habitaciones) {
            $errores[] = 'El Número de habitaciones es obligatorio';
        }
        
        if(!$wc) {
            $errores[] = 'El Número de Baños es obligatorio';
        }

        if(!$estacionamiento) {
            $errores[] = 'El Número de lugares de Estacionamiento es obligatorio';
        }
        
        if(!$vendedorId) {
            $errores[] = 'Elige un vendedor';
        }

        // Validar por tamaño (1mb máximo). Solo permite subir imagenes de este tamaño
        $medida = 1000 * 1000;

        if($imagen['size'] > $medida ) {
            $errores[] = 'La Imagen es muy pesada';
        }

        //FUNCION PARA LA SUBIDA DE LAS IMAGENES
        if(empty($errores)) {

            // Crear carpeta
            $carpetaImagenes = '../../imagenes/';

            //Esta funcion es para que si no existe la carpeta de imagenes se cree una
            if(!is_dir($carpetaImagenes)) {
                mkdir($carpetaImagenes); //Funcion para crear un directorio
            }

            $nombreImagen = '';

            /** SUBIDA DE ARCHIVOS */

            if($imagen['name']) {
                // Eliminar la imagen previa

                unlink($carpetaImagenes . $propiedad['imagen']); //LA FUNCION unlink ES PARA ELIMINAR UN ARCHIVO. Le decimos al sistema que las imagenes estan en la carpeta $carpetaImagenes en el campo $propiedad['imagen']

                // // Generar un nombre único
                $nombreImagen = md5( uniqid( rand(), true ) ) . ".jpg";

                // // Subir la imagen
                move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen );
            } else {
                $nombreImagen = $propiedad['imagen'];
            } //En caso de que no subamos nada no se borra la imagen que ya teniamos
            


            // Actualizar en la base de datos
            $query = " UPDATE propiedades SET titulo = '$titulo', precio = '$precio', imagen = '$nombreImagen', descripcion = '$descripcion', habitaciones = $habitaciones, wc = $wc, estacionamiento = $estacionamiento, vendedorId = $vendedorId WHERE id = $id ";
                
            // echo $query;

            $resultado = mysqli_query($db, $query);

            if($resultado) {
                // Redireccionar al usuario. Solo funciona antes del codigo HTML
                header('Location: /admin?resultado=2');
            }
        }
    
    
    }


    
    incluirTemplate('header');
?>

    <main class="contenedor seccion">
        <h1>Actualizar</h1>

        <a href="/admin" class="boton boton-verde">Volver</a>

        <!---PAra que se ejecute los mensajes de error las veces hasta que ingresen todos los datos--->
        <?php foreach($errores as $error): ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
        <?php endforeach; ?>

        <form class="formulario" method="POST" enctype="multipart/form-data"> <!---El atributo action="/admin/propiedades/crear.php" defina a donde se va a procesar los datos---> <!---El atributo enctype="multipart/form-data" es necesario para que se peuda subir archivos mediante el formulario--->
            <fieldset>
                <legend>Información General</legend>

                <label for="titulo">Titulo:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Titulo Propiedad" value="<?php echo $titulo; ?>">

                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" placeholder="Precio Propiedad" value="<?php echo $precio; ?>">

                <label for="imagen">Imagen:</label>
                <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen"> <!---El atributo type="file" es para subir archivos.....El atributo accept="image/jpeg es apra hacer que solo pueda subir un tipo de archivo--->

                <img src="/imagenes/<?php echo $imagenPropiedad; ?>" class="imagen-small"> <!---Para que cargue la imagen en el formulario sin revelar la ruta--->

                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion"><?php echo $descripcion; ?></textarea>

            </fieldset>

            <fieldset>
                <legend>Información Propiedad</legend>

                <label for="habitaciones">Habitaciones:</label>
                <input 
                    type="number" 
                    id="habitaciones" 
                    name="habitaciones" 
                    placeholder="Ej: 3" 
                    min="1" 
                    max="9" 
                    value="<?php echo $habitaciones; ?>">

                <label for="wc">Baños:</label>
                <input type="number" id="wc" name="wc" placeholder="Ej: 3" min="1" max="9" value="<?php echo $wc; ?>">

                <label for="estacionamiento">Estacionamiento:</label>
                <input type="number" id="estacionamiento" name="estacionamiento" placeholder="Ej: 3" min="1" max="9" value="<?php echo $estacionamiento; ?>">

            </fieldset>

            <fieldset>
                <legend>Vendedor</legend>

                <select name="vendedor">
                    <!---Traer el vendedor desde la base de datos--->
                    <option value="">-- Seleccione --</option>
                    <?php while($vendedor =  mysqli_fetch_assoc($resultado) ) : ?>
                    <option  <?php echo $vendedorId === $vendedor['id'] ? 'selected' : ''; ?>   value="<?php echo $vendedor['id']; ?>"> <?php echo $vendedor['nombre'] . " " . $vendedor['apellido']; ?> </option>
                    <?php endwhile; ?>
                    <!---El atributo value donde sta el vendedor id es vital para que se envie en el formulario el dato del id y no llegue vacio ese campo al formulario y pueda pasar la validacion del formulario--->
                </select>
            </fieldset>

            <input type="submit" value="Actualizar Propiedad" class="boton boton-verde">
        </form>

    </main>

<?php 
    incluirTemplate('footer');
?>