<?php

namespace Controllers;

use Model\AdminCita;
use MVC\Router;

class AdminController{
    public static function index(Router $router){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        isAdmin();
        $fecha = date('Y-m-d');

        if(!empty($_GET['fecha'])){

            $fecha = explode('-',$_GET['fecha']);

            if(!checkdate($fecha[1], $fecha[2],$fecha[2])){

                header('Location: /404');
            }else{
                $fecha = $_GET['fecha'];
            }
        }
      

        $consulta = "SELECT citas.id, citas.hora, CONCAT( usuarios.nombre, ' ', usuarios.apellido) as cliente, ";
        $consulta .= " usuarios.email, usuarios.telefono, servicios.nombre as servicio, servicios.precio  ";
        $consulta .= " FROM citas  ";
        $consulta .= " LEFT OUTER JOIN usuarios ";
        $consulta .= " ON citas.usuarioId=usuarios.id  ";
        $consulta .= " LEFT OUTER JOIN citasServicios ";
        $consulta .= " ON citasServicios.citaId=citas.id ";
        $consulta .= " LEFT OUTER JOIN servicios ";
        $consulta .= " ON servicios.id=citasServicios.servicioId ";
        $consulta .= " WHERE fecha =  '{$fecha}' ";

        $citas = AdminCita::SQL($consulta);

        //debuguear($citas);

        $router->render('admin/index', [
                                        'nombre' => $_SESSION['nombre'],
                                        'citas' => $citas,
                                        'fecha' => $fecha
                                       ]);
    }
}