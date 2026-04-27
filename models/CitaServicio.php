<?php


namespace Model;

class CitaServicio extends ActiveRecord{
    //base de datos
    protected static $tabla = 'CitasServicios';
    protected static $columnasDB = ['id','citasId','serviciosId'];

    public $id;
    public $citasId;
    public $serviciosId;

     public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->citasId = $args['citasId'] ?? '';
        $this->serviciosId = $args['serviciosId'] ?? '';
    }
}