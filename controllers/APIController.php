<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;
use MVC\Router;

class APIController{
    public static function index(){
        $servicios = Servicio::all();
        echo json_encode($servicios);
    }

    public static function guardar(){
        
        //almacena la cita y devuelve la ID
        $cita = new Cita($_POST);
        $resultado = $cita->guardar();
        $id = $resultado['id'];

        //almacena los servicios con el ID de la cita
        $serviciosId = explode(",",$_POST['servicios'] );

        foreach($serviciosId as $servicioId){
            $args = [
                'citasId' => $id,
                'serviciosId' => $servicioId

            ];
            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();
        }

        //retornamos una respuesta
        echo json_encode(['resultado' => $resultado]);
    }

    public static function eliminar(){

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $cita = Cita::find($_POST['id']);
            $cita->eliminar();
            header("Location:".$_SERVER['HTTP_REFERER']);

        }

    }
}