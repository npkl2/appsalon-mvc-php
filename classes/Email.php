<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email {
    
        public  $email;
        public $nombre;
        public  $token;

    public function __construct( $email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion(){
        //Creamos y Configuramos Sus argumentos Primarios
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];

        $mail->setFrom('cuentas@appsalon.com');
        $mail->addAddress('cuentas@appsalon.com', 'AppSalon.com');
        $mail->Subject = 'Confirmar tu Cuenta';

        //Set HTML
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        //Cuerpo del mensaje enviado por el correo Electronico
        $contenido = "<html>";
        $contenido .= "<p><strong> hola ". $this->nombre . "</strong>  Has Creado una cuenta en AppSalon, solo debes confirmarla PRESIONANDO el sigiente enlace</p>";
        $contenido .= "<p>PRESIONA AQUI: <a href='". $_ENV['AAP_URL']."/confirmar-cuenta?token=".$this->token."'> Confirmar Cuenta</a></p>";
        $contenido .= "Si tu no solicitaste este cuenta , puedes ignora este mensaje </p>";
        $contenido .= "</html>";

        $mail->Body = $contenido;

        //enviar Email
       return $mail->send();

    }

    public function enviarInstrucciones() {

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];

        $mail->setFrom('cuentas@appsalon.com');
        $mail->addAddress('cuentas@appsalon.com', 'AppSalon.com');
        $mail->Subject = 'Restablecer Password ';

        //Set HTML
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        //Cuerpo del mensaje enviado por el correo Electronico
        $contenido = "<html>";
        $contenido .= "<p><strong> hola ". $this->nombre . "</strong> Has solicitado Restablecer Tu Password, Sigue el siguiente  enlace para hacerlo</p>";
        $contenido .= "<p>PRESIONA AQUI:  <a href='". $_ENV['AAP_URL']."/recuperar?token=".$this->token."'> Para Restablecer el Password</a></p>";
        $contenido .= "Si tu no solicitaste Restablecer el password , Debes ignorar este mensaje  ignora este mensaje </p>";
        $contenido .= "</html>";

        $mail->Body = $contenido;

        //enviar Email
       return $mail->send();
    }

}




?>