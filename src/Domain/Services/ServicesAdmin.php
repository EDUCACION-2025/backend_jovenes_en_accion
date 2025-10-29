<?php

namespace App\Domain\Services;

use App\Domain\Repositories\Repositories;


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require 'src/utilities/PHPMailer/src/Exception.php';
require 'src/utilities/PHPMailer/src/PHPMailer.php';
require 'src/utilities/PHPMailer/src/SMTP.php';

class ServicesAdmin {

    private $repositorio;
    private static $instance = null;

    public function __construct() {
        $this->repositorio = new Repositories();
    }


    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new ServicesAdmin();
        }
        return self::$instance;
    }

    public function archivoCargar($tmp_name, $size, $direccion, $nombreArchivo) {
        $limiteTamano = 10 * 1024 * 1024; // 5MB

        $fileInfo = pathinfo($nombreArchivo);
        $fileExtension = isset($fileInfo['extension']) ? strtolower($fileInfo['extension']) : '';

        $extensionesPermitidas = ['jpg', 'jpeg', 'png'];
        if (!in_array($fileExtension, $extensionesPermitidas)) {
            return 0;
        }

        if ($size > $limiteTamano) {
            return 2; 
        }

        $directorioDestino = rtrim($direccion, '/') . '/'; 
        $rutaCompleta = $directorioDestino . $nombreArchivo;

        if (file_exists($rutaCompleta)) {
            unlink($rutaCompleta);
        }

        if (move_uploaded_file($tmp_name, $rutaCompleta) && file_exists($rutaCompleta)) {
            return 1; 
        } else {
            return 0; 
        }
    }


    // talento humano
    public function select__talentoHumano($consulta) {
        $consulta = $this->repositorio->select__talentoHumano($consulta);
        return $consulta;
    }

    public function select__general__talentoHumano($consulta, $params = []) {
        $consulta = $this->repositorio->select__operativo__talentoHumano($consulta, $params);
        return $consulta;
    }


    // ecuatorianos en acción

    public function actualiza__general($consulta) {

        $consulta = $this->repositorio->updateRow($consulta);

        return $consulta;

    }

    public function inserta__general($tabla,$array__columnas,$array__campos) {

        $consulta = $this->repositorio->insertSingleRow($tabla,$array__columnas,$array__campos);
        return $consulta;

    }

    public function select($consulta) {
        $consulta = $this->repositorio->select($consulta);
        return $consulta;
    }

    public function select__general($consulta, $params = []) {
        $consulta = $this->repositorio->select__operativo($consulta, $params);
        return $consulta;
    }

    public function actualizacionConsultaParametros($consulta, $params = []) {
        $consulta = $this->repositorio->actualizacionParametros($consulta, $params);
        return $consulta;
    }

     public function enviarCorreo($email,$body,$documento=false){

        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();                                            
            $mail->Host       = 'smtp.office365.com';                  
            $mail->SMTPAuth   = true;                                  
            $mail->Username   = 'noreply@educacion.gob.ec';              
            $mail->Password   =  'N7gVwORwn_=H';                         
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;        
            $mail->Port       = 587;                             

            $mail->CharSet = 'UTF-8';
            $mail->setFrom('noreply@educacion.gob.ec', 'Ministerio de Educación, Deporte y Cultura');

            for ($i=0; $i < count($email); $i++) { 
                    
                $mail->addAddress($email[$i]); 

            }

            $mail->isHTML(true);                                
            $mail->Subject = 'Ministerio de Educación, Deporte y Cultura';
            $mail->Body = $body; 

            if ($documento!=false) {
                $mail->addAttachment($documento); 
            }

            return $mail->send();

        } catch (Exception $e) {
                
            return $e;

        }

        return $mail;

    }


    public function obtenerDatosDataTablet($tabla, $index_column, $columnas) {
        $consulta = $this->repositorio->obtenerDatosTabla($tabla, $index_column, $columnas);
        return $consulta;
    }

    public function obtenerDatosDataTablet__parametros($tabla, $index_column, $columnas, $parametros = []) {
        $consulta = $this->repositorio->obtenerDatosTabla__paraemtros($tabla, $index_column, $columnas, $parametros);
        return $consulta;
    }

    public function obtenerDatosDataTablet__parametros__exportar($tabla, $index_column, $columnas, $parametros = [], $start = 0, $length = 10) {
        return $this->repositorio->obtenerDatosTabla__paraemtros__exportar($tabla, $index_column, $columnas, $parametros, $start, $length);
    }

}

