<?php

namespace App\Application\Auth;

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;


require_once 'vendor/autoload.php'; // Incluye el autoloader de Composer


class Auth{


	private $secret_key;
    private static $instance = null;

    public function __construct() {
        $this->secret_key = "1{&52MqP2w,]i";
    }

	
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Auth();
        }
        return self::$instance;
    }

    public function refreshToken() {

        if (isset($_COOKIE['refresh_token'])) {

            $refreshToken = $_COOKIE['refresh_token'];

            try {
                $decoded = JWT::decode($refreshToken, $this->secret_key, ['HS256']);
                
                if ($decoded->exp < time()) {
                    return 0; 
                }

                $issuedAt = time();
                $expirationTime = $issuedAt + 3600; 
                
                $payload = array(
                    "iss" => "tu_dominio.com",
                    "iat" => $issuedAt,
                    "exp" => $expirationTime,
                    "data" => array(
                        "usuario" => $decoded->data->usuario
                    )
                );

                $jwt = JWT::encode($payload, $this->secret_key, 'HS256');

                setcookie("jwt", $jwt, $expirationTime, "/", "", isset($_SERVER["HTTPS"]), true);

                return $jwt;

            } catch (Exception $e) {

                return 0; 

            }

        } else {

            return 0;  

        }

    }

    public function validarToken() {

        if (isset($_COOKIE['jwt'])) {

            $jwt = $_COOKIE['jwt'];

            try {

                $decoded = JWT::decode($jwt, $this->secret_key, ['HS256']);
                return $decoded;

            } catch (Exception $e) {

                return 0;
                
            }

        } else {

            return 0;

        }

    }

    public function auth($usuario, $password) {

        $issuedAt = time();
        $expirationTime = $issuedAt + 3600; 
        $refreshExpirationTime = $issuedAt + 86400; 

        $jwt_payload = array(
            "iss" => "tu_dominio.com",
            "iat" => $issuedAt,
            "exp" => $expirationTime,
            "data" => array(
                "usuario" => $usuario
            )
        );

        $refresh_token_payload = array(
            "iss" => "tu_dominio.com",
            "iat" => $issuedAt,
            "exp" => $refreshExpirationTime,
            "data" => array(
                "usuario" => $usuario
            )
        );


        $jwt = JWT::encode($jwt_payload, $this->secret_key, 'HS256');
        

        $refresh_token = JWT::encode($refresh_token_payload, $this->secret_key, 'HS256');

        setcookie("jwt", $jwt, $expirationTime, "/", "", isset($_SERVER["HTTPS"]), true);
        
        setcookie("refresh_token", $refresh_token, $refreshExpirationTime, "/", "", isset($_SERVER["HTTPS"]), true);

        return $jwt;

    }

    public function logout() {

        setcookie("jwt", "", time() - 3600, "/", "", isset($_SERVER["HTTPS"]), true);
        setcookie("refresh_token", "", time() - 3600, "/", "", isset($_SERVER["HTTPS"]), true);
        setcookie("idCredencial", "", time() - 3600, "/", "", isset($_SERVER["HTTPS"]), true);

        if (session_status() == PHP_SESSION_NONE) {
            session_start(); 
        }

        session_unset();  
        session_destroy();
    }


}
