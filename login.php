<?php 

    require 'includes/config/database.php';
    $db = conectarDB();
    // Autenticar el usuario

    $errores = []; //Arreglo vacio para utilizarlo si hay errores. Se empieza a llenar si hay errores como por ejemplo no ingresar email valido o contraseña

    //Para poder leer los resultados de POST se utiliza esta condicional
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        // echo "<pre>";
        // var_dump($_POST);
        // echo "</pre>";

        $email = mysqli_real_escape_string($db,  filter_var( $_POST['email'], FILTER_VALIDATE_EMAIL) ); //Con esta funcion filter_var( $_POST['email'], FILTER_VALIDATE_EMAIL) validamos si se ingresa un email valido
        $password = mysqli_real_escape_string($db,  $_POST['password']);

        if(!$email) {
            $errores[] = "El email es obligatorio o no es válido";
        }

        if(!$password) {
            $errores[] = "El Password es obligatorio";
        }

        //Esta condicional es para veriricar si el arreglo de errores esta vacio entonces se ejecuta la siguiente condicion
        if(empty($errores)) {

            // Revisar si el usuario existe.
            $query = "SELECT * FROM usuarios WHERE email = '$email' ";
            $resultado = mysqli_query($db, $query);



            if( $resultado->num_rows ) {
                // Revisar si el password es correcto
                $usuario = mysqli_fetch_assoc($resultado);

                // var_dump($usuario['password']);

                // Verificar si el password es correcto o no

                $auth = password_verify($password, $usuario['password']); //Aca se compara el password qeu escribio el usuario y el de la base de datos

                if($auth) {
                    // El usuario esta autenticado
                    session_start();

                    //$_SESSION es una super global
                    // Llenar el arreglo de la sesión
                    $_SESSION['usuario'] = $usuario['email'];
                    $_SESSION['login'] = true;

                    //Redireccionar al usuario cuando inicia sesion
                    header('Location: /admin');

                } else {
                    $errores[] = 'El password es incorrecto';
                }
            } else {
                $errores[] = "El Usuario no existe";
            }
        }

    }



    // Incluye el header
    require 'includes/funciones.php';
    incluirTemplate('header');
?>

    <main class="contenedor seccion contenido-centrado">
        <h1>Iniciar Sesión</h1>

        <!----Mientras alla elementos en el arreglo de errores se va a ejecutar este codigo de php---->
        <?php foreach($errores as $error): ?>
            <div class="alerta error">
                <?php echo $error; ?> <!----por cada uno de los errores imprimimos la variable error---->
            </div>
        <?php endforeach; ?>

        <form method="POST" class="formulario" novalidate>
            <fieldset>
                <legend>Email y Password</legend>

                <label for="email">E-mail</label>
                <input type="email" name="email" placeholder="Tu Email" id="email">

                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Tu Password" id="password">
                <!--- El atributo type="password" es para que cuando copie la contraseña no se vea y solo se vean punticos---->
            </fieldset>
        
            <input type="submit" value="Iniciar Sesión" class="boton boton-verde">
        </form>
    </main>

<?php 
    incluirTemplate('footer');
?>