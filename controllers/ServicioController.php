<?php

namespace Controllers;

use Model\Servicio;
use MVC\Router;

class ServicioController{

    public static function index(Router $router){

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        isAdmin();
        
        $servicios = Servicio::all();

        $router->render('/servicios/index',['servicios' => $servicios, 'nombre' => $_SESSION['nombre']]); 
    }

    public static function crear(Router $router){

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        isAdmin();

        $servicio = new Servicio;
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();

            if(empty($alertas)){

                $servicio->guardar();
                header('Location: /servicios');
    
            }

        }

        $alertas =$servicio->getAlertas(); 
        $router->render('servicios/crear',[
                                            'servicio' => $servicio,
                                            'nombre' => $_SESSION['nombre'],
                                            'alertas' => $alertas]);
    }

    public static function actualizar(Router $router){

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        isAdmin();

        if(!is_numeric($_GET['id'])) return;

        $alertas = [];
        $servicio = Servicio::find($_GET['id']);
        
          
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $servicio->sincronizar($_POST);

            $alertas = $servicio->validar();

            if(empty($alertas)){
                $servicio->guardar();
                header('Location: /servicios');
            }
        }

        $alertas = Servicio::getAlertas();
        $router->render('/servicios/actualizar',[
                                                    'nombre' => $_SESSION['nombre'],
                                                    'servicio' => $servicio,
                                                    'alertas' => $alertas
                                                ]);
    }

    public static function eliminar(){

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        isAdmin();

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $servicio = Servicio::find($_POST['id']);
            $servicio->eliminar();
            header('Location: /servicios');   
        }

    }

}