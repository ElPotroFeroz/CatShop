<?php
class UsuarioController {

    public function registro() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/usuario/registro.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function login() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/usuario/login.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function perfil() {
        require_once '/var/www/html/src/views/header.php';
        require_once '/var/www/html/src/views/usuario/perfil.php';
        require_once '/var/www/html/src/views/footer.php';
    }

    public function saveUsuario() {
        if(!empty($_POST)){
            $usuario = new Usuario();
            $usuario->setNombre($_POST['nombre']);
            $usuario->setApellidos($_POST['apellidos']);
            $usuario->setDireccion($_POST['direccion']);
            $usuario->setTelefono($_POST['telefono']);
            $usuario->setEmail($_POST['email']);
            $usuario->setPassword($_POST['password']);
            $save = $usuario->save();
            if($save){
                $_SESSION['register'] = "complete";
            } else {
                $_SESSION['register'] = "failed";
            }
            header('Location:index.php?controller=usuario&action=login');
            exit; 
        } else {
            $_SESSION['register'] = "failed";
            header('Location:index.php?controller=usuario&action=registro');
            exit;
        }      
    }

    public function iniciarSesion() {
        if(isset($_POST["email"]) && isset($_POST["password"])) {
            $email = $_POST["email"];
            $password = $_POST["password"];
            $comodin = new Usuario();   //Creamos un obj del modelo Usuario

            $usuario = $comodin->login($email, $password);  //Llamamos su metodo login

            //Guardamos en la session el usuario
            $_SESSION['user'] = [
                'id'    => $usuario->id,
                'email' => $usuario->email,
                'nombre' => $usuario->nombre,
                'apellidos' => $usuario->apellidos,
                'telefono' => $usuario->telefono,       
                'direccion' => $usuario->direccion,
                'rol' => $usuario->rol
            ];
            //Volvemos a la principal
            header('Location:index.php?controller=usuario&action=perfil');
            exit;

        } else {
            header('Location:index.php?controller=usuario&action=login');
            exit;
        }
    }

    public function logout() {
        if(isset($_SESSION['user'])) {
            //vaciar session
            $_SESSION = [];
            // destruir la cookie de sesión en el navegador
            /*
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            */
            // destruir la sesión en el servidor
            session_destroy();
            //Volver al index y se crea una nueva session allí
            header('Location: index.php');
        }
    }

    public function actualizar() {
        if(!empty($_POST)) {
            $email     = $_POST['email'];
            $nombre    = $_POST['nombre'];
            $apellidos = $_POST['apellidos'];
            $telefono  = $_POST['telefono'];
            $direccion = $_POST['direccion'];
            $id        = (int)$_POST['id']; // aseguramos que sea entero
            $rol = $_SESSION['user']['rol']; //Recoger dato para volver a meterlo en la session
            
            $user = new Usuario();
            if($user->update($email, $nombre, $apellidos, $telefono, $direccion, $id)) {
                $_SESSION['mensajeActualizar'] = "Perfil actualizado correctamente.";
                //Guardamos en la session el usuario
                $_SESSION['user'] = [
                    'id'    => $id,
                    'email' => $email,
                    'nombre' => $nombre,
                    'apellidos' => $apellidos,
                    'telefono' => $telefono,       
                    'direccion' => $direccion,
                    'rol'   => $rol
                ];
            } else {
                $_SESSION['mensajeActualizar'] = "Error al actualizar el perfil";
            }
        }
        // Redirigir al perfil después de guardar el mensaje
        header("Location: index.php?controller=usuario&action=perfil");
        exit;
    }

}