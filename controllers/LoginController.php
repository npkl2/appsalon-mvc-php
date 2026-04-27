<?php 

namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController{

    public static function login ( Router $router){
        $alertas = [];
        $auth = new Usuario;
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $auth = new Usuario($_POST);
            $alertas = $auth->validarLogin();

            if(empty($alertas)){

                $usuario = Usuario::where('email',$auth->email);

                if($usuario){
                    if($usuario->comprobarPasswordAndVerificado($auth->password)){
                       //autenticar 
                        session_start();
                        $_SESSION['id']=$usuario->id;
                        $_SESSION['nombre']=$usuario->nombre." ".$usuario->apellido;
                        $_SESSION['email']=$usuario->email;
                        $_SESSION['login']=true;
                       
                        //redirecciona
                        if($usuario->admin === "1"){
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            header('Location: /admin');
                        }else{
                            header('Location: /cita');
                        }

                    }
                }else{
                    Usuario::$alertas('error','Usuario no Registrado');
                }
            }
            
        }
        $alertas = Usuario::getAlertas();
        $router->render('auth/login',['alertas' => $alertas,
                                      'auth' => $auth]);
    }

    public static function logout ( Router $router){
        session_start();
        $_SESSION = [];
        header('location:/');

    }

    public static function olvide ( Router $router){
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $auth = new Usuario($_POST);
            $alertas = $auth->validarEmail();

            if(empty($alertas)){
                $usuario = Usuario::where('email',$auth->email);
                if($usuario && $usuario->confirmado === '1'){

                    //generar un token
                    $usuario->crearToken();

                    //guardar
                    $usuario->guardar();

                    //Enviar email
                    $mail = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $mail->enviarInstrucciones();
                    //Alerta de exito 

                    Usuario::setAlerta('exito', 'Revisa tu Email');


                }else{
                    Usuario::setAlerta('error','No existe o no esta confirmado');
                }
                
            }
        }
        $alertas = Usuario::getAlertas();
        $router->render('auth/olvide',['alertas' => $alertas]);
    }

    public static function recuperar ( Router $router){
        $alertas = [];
        $error = false;
        $token = $_GET['token'];
        $usuario = Usuario::where('token',$token);

        if(empty($usuario)){
            Usuario::setAlerta('error','Token no valido');
            $error = true;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $password = new Usuario($_POST);
            $alertas = $password->validarPassword();
             
            if(empty($alertas)){
                
                if($usuario->restablecerPassword($password)){
                    header('Location: /');
                }else{
                    Usuario::setAlerta('error','error No se pudo actualizar su Contraseña Intente');
                }
                
               
            }
        }

        
        $alertas = Usuario::getAlertas();
        $router->render('/auth/recuperar-password',['alertas' => $alertas,
                                                    'error' => $error]);
    }

    public static function crear ( Router $router){
       $usuario = new Usuario;
       $alertas = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarNuevaCuenta();

            if(empty($alertas)){

                $resultado = $usuario->existeUsuario();

                if($resultado->num_rows){
                    $alertas= Usuario::getAlertas();
                }else{

                    //hasgear el password
                    $usuario->hashPassword();

                    //Generar un token unico para validar el usuario
                    $usuario->crearToken();

                    //enviar email
                    $email = new Email($usuario->nombre,$usuario->email,$usuario->token);
                    $email->enviarConfirmacion();

                    //Crear el usuario
                    if($usuario->guardar()){
                        header('Location: /mensaje');
                    }
                 
                }
            }

        }

        $router->render('auth/crear-cuenta',['usuario' => $usuario,
                                             'alertas' => $alertas]);
    }

    public static function confirmar(Router $router) {

        $alertas =[];
        $token = s($_GET['token']);
        $usuario = Usuario::where('token', $token);

            //si encuentra el usuario confirma si no lo encuentra Muetra  error
            if(empty($usuario)){
                Usuario::setAlerta('error','Token de Confirmacion no VALIDO , Cuenta no confirmada');
            }else{
                Usuario::setAlerta('exito','Usuario Confirmado  CORRECTAMENE');
                $usuario->confirmarUsuario();
            }
            
        //Obtener alertas
        $alertas = Usuario::getAlertas();
        //Renderizar la vista
        $router->render('/auth/confirmar-cuenta', ['alertas' => $alertas]);
    }

    public static function mensaje(Router $router) {
        $router->render('/auth/mensaje',[]);
    }
}