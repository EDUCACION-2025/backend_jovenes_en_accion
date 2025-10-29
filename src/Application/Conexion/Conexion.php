<?php

namespace App\Application\Conexion;

use PDO;
use PDOException;

class Conexion
{

    private static $instance = null;

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Conexion();
        }
        return self::$instance;
    }

    function getConexion($hostname__v = "127.0.0.1", $username__v = "carbeck", $password__V = 'B$e$c$q$u$e$r0999.$', $database__V = "jovenes_en_accion") {
        try {

            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            $hostname = $hostname__v;
            $username = $username__v;
            $password = $password__V;
            $database = $database__V;

            $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch (PDOException $e) {
            echo "ERROR: " . $e->getMessage();
        }
    }

    function getConexion__talentoHumano($hostname__v = "127.0.0.1", $username__v = "carbeck", $password__V = 'B$e$c$q$u$e$r0999.$', $database__V = "ezonshar_mdepsaddb") {
        try {

            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            $hostname = $hostname__v;
            $username = $username__v;
            $password = $password__V;
            $database = $database__V;

            $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch (PDOException $e) {
            echo "ERROR: " . $e->getMessage();
        }

    }


    // function getConexion($hostname__v = "127.0.0.1", $username__v = "aplicativo", $password__V = "$3CkH7C[-/t8n~^v0kM#", $database__V = "jovenes_en_accion") {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;

    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }
    // }

    // function getConexion__talentoHumano($hostname__v = "127.0.0.1", $username__v = "aplicativo", $password__V = "$3CkH7C[-/t8n~^v0kM#", $database__V = "ezonshar_mdepsaddb") {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;

    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }

    // }


    // function getConexion($hostname__v = "127.0.0.1", $username__v = "aplicativo", $password__V = "M4r1ADP2024$$$$", $database__V = "jovenes_en_accion") {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;

    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }
    // }

    // function getConexion__talentoHumano($hostname__v = "127.0.0.1", $username__v = "aplicativo", $password__V = "M4r1ADP2024$$$$", $database__V = "ezonshar_mdepsaddb") {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;

    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }

    // }


    // function getConexion($hostname__v = "127.0.0.1", $username__v = "root", $password__V = "", $database__V = "jovenes_en_accion") {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;

    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }
    // }

    // function getConexion__talentoHumano($hostname__v = "127.0.0.1", $username__v = "root", $password__V = "", $database__V = "ezonshar_mdepsaddb") {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;

    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }

    // }

    // function getConexion($hostname__v = "127.0.0.1", $username__v = "aplicativos", $password__V = "£4zfW%w0EHP2", $database__V = "jovenes_en_accion")
    // {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;
    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }
    // }

    // function getConexion__talentoHumano($hostname__v = "127.0.0.1", $username__v = "aplicativos", $password__V = "£4zfW%w0EHP2", $database__V = "ezonshar_mdepsaddb")
    // {
    //     try {

    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);

    //         $hostname = $hostname__v;
    //         $username = $username__v;
    //         $password = $password__V;
    //         $database = $database__V;

    //         $conn = new PDO("mysql:host=$hostname;dbname=$database;charset=utf8mb4", $username, $password);

    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         return $conn;
    //     } catch (PDOException $e) {
    //         echo "ERROR: " . $e->getMessage();
    //     }
    // }
}
