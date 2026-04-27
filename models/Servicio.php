<?php


namespace Model;

class Servicio extends ActiveRecord{
    //base de datos
    protected static $tabla = 'servicios';
    protected static $columnasDB = ['id','nombre','precio'];

    public $id;
    public $nombre;
    public $precio;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->precio = $args['precio'] ?? '';
    }

    public function validar() {

        static::$alertas = [];

        if(!$this->nombre){
            self::$alertas['error'][] = 'El Nombre es obligatorio';
        }

        if(!$this->precio || is_numeric($this->precio)){
            self::$alertas['error'][] = 'El Precio es obligatorio y Deber ser un Valor numerido';
        }

    
              
        return static::$alertas;
    }


}