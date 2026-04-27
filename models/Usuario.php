<?php

namespace Model;

class Usuario extends ActiveRecord{

    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id','nombre','apellido','email','password','telefono','admin','confirmado','token',];


    public $id;
    public $nombre;
    public $apellido;
    public $email;
    public $password;
    public $telefono;
    public $admin;
    public $confirmado;
    public $token;

    public function __construct($arg= [])
    {
        $this->id = $arg['id'] ?? null;
        $this->nombre = $arg['nombre'] ?? '';
        $this->apellido = $arg['apellido'] ?? '';
        $this->email = $arg['email'] ?? '';
        $this->password = $arg['password'] ?? '';
        $this->telefono = $arg['telefono'] ?? '';
        $this->admin = $arg['admin'] ?? '0';
        $this->confirmado = $arg['confirmado'] ?? '0';
        $this->token = $arg['token'] ?? '';
    }

    //Mensajes de Validacion para la creacion de una cuenta
    public function validarNuevaCuenta() {
        
        if(!$this->nombre){
            self::$alertas['error'][] = 'El Nombre es obligatorio';
        }
        if(!$this->apellido){
            self::$alertas['error'][] = 'El apellido es obligatorio';
        }

        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        if(strlen($this->password) <= 7 || strlen($this->password) >= 16){
            self::$alertas['error'][] = 'El password Debe Tener entre 8 y 16 caracteres';
        }
        if(!$this->telefono){
             self::$alertas['error'][] = 'El telefono es obligatorio';
        }
        
        return self::$alertas;
    }

    public function validarLogin(){

        self::$alertas = [];
   
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }

        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        
        return self::$alertas;

    }

     public function validarEmail(){

        self::$alertas = [];
   
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }

        return self::$alertas;

    }

    public function validarPassword(){

        self::$alertas = [];
   
       if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        if(strlen($this->password) <= 7 || strlen($this->password) >= 16){
            self::$alertas['error'][] = 'El password Debe Tener entre 8 y 16 caracteres';
        }
        
        return self::$alertas;

    }

    public function existeUsuario(){
        $query = "SELECT * FROM ". self::$tabla ." WHERE email = '". $this->email . "' LIMIT 1  ";
        $resultado = self::$db->query($query);
        if($resultado->num_rows){
            self::$alertas['error'][] = 'El Usuario ya esta registado';
        }
         return $resultado;
    }

    public function hashPassword() {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    public function  crearToken()  {
        $this->token = uniqid();
    }

    public function confirmarUsuario(){
        $this->token = '';
        $this->confirmado = '1';
        $this->guardar();
    }

    public function restablecerPassword(Usuario $password){
        $password->hashPassword();
        $this->password = $password->password;
        $this->token = '';
        Usuario::setAlerta('exito','Su Contraseña a sido actualizada Correctamente');
        return $this->guardar();
    }
    public function comprobarPasswordAndVerificado($auth) {

        if($this->confirmado && password_verify($auth, $this->password)){
           // self::$alertas['exito'][] = 'Seccion Iniciada';
            return true;
        }else{
            self::$alertas['error '][] = 'El Password Es incorrecto o no esta verificada';
             return false;
        }
    }
}