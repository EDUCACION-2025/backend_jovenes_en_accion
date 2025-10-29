<?php

namespace App\Domain\Repositories;

use App\Application\Conexion\Conexion;
use PDO;
use PDOException;


class Repositories
{

    private $conexionEstablecida;
    private $conexionEstablecida__talentoHumano;

    public function __construct()
    {

        $this->conexionEstablecida = Conexion::getInstance()->getConexion();
        $this->conexionEstablecida__talentoHumano = Conexion::getInstance()->getConexion__talentoHumano();
    }

    public function fecha__actual()
    {
        date_default_timezone_set("America/Guayaquil");
        return date('Y-m-d');
    }

    public function hora__actual()
    {
        date_default_timezone_set("America/Guayaquil");
        return date('H:i:s');
    }

    // parametros base talento humano
    public function select__talentoHumano($argumento)
    {
        try {

            $query = $this->conexionEstablecida->prepare($argumento);

            $query->execute();
            $resultado = $query->fetchAll(PDO::FETCH_ASSOC);

            return $resultado;
        } catch (PDOException $e) {
            echo "Error al ejecutar la consulta: " . $e->getMessage();
            return [];
        }
    }

    public function select__operativo__talentoHumano($argumento, $params = [])
    {
        try {

            $query = $this->conexionEstablecida->prepare($argumento);

            $query->execute($params);
            $resultado = $query->fetchAll(PDO::FETCH_ASSOC);

            return $resultado;
        } catch (PDOException $e) {
            echo "Error al ejecutar la consulta: " . $e->getMessage();
            return [];
        }
    }


    // parametros base ecuatorianos
    public function updateRow($sentencia)
    {

        $resultado = $this->conexionEstablecida->exec($sentencia);
        return $resultado;
    }

    public function insertSingleRow($tabla, $campos, $task)
    {

        try {

            $sql = "INSERT INTO $tabla (";

            $sql .= implode(", ", array_map(function ($valor) {
                return "`$valor`";
            }, $campos));
            $sql .= ") VALUES (";
            $sql .= implode(", ", array_map(function ($valor) {
                return ":$valor";
            }, $campos));
            $sql .= ");";

            $resultado = $this->conexionEstablecida->prepare($sql);

            return $resultado->execute($task);
        } catch (PDOException $e) {

            echo "ERROR: " . $e->getMessage();
        }
    }

    public function select($argumento)
    {
        try {

            $query = $this->conexionEstablecida->prepare($argumento);

            $query->execute();
            $resultado = $query->fetchAll(PDO::FETCH_ASSOC);

            return $resultado;
        } catch (PDOException $e) {
            echo "Error al ejecutar la consulta: " . $e->getMessage();
            return [];
        }
    }

    public function select__operativo($argumento, $params = [])
    {
        try {

            $query = $this->conexionEstablecida->prepare($argumento);

            $query->execute($params);
            $resultado = $query->fetchAll(PDO::FETCH_ASSOC);

            return $resultado;
        } catch (PDOException $e) {
            echo "Error al ejecutar la consulta: " . $e->getMessage();
            return [];
        }
    }


    public function actualizacionParametros($argumento, $params = [])
    {
        try {

            $query = $this->conexionEstablecida->prepare($argumento);

            return $query->execute($params);
        } catch (PDOException $e) {
            echo "Error al ejecutar la consulta: " . $e->getMessage();
            return [];
        }
    }


    public function obtenerDatosTabla($tabla, $index_column, $columnas)
    {
        // Parámetros de paginación
        $start = $_POST['start'] ?? 0;
        $length = $_POST['length'] ?? 10;
        $draw = $_POST['draw'] ?? 1; // Sustituye sEcho

        // Ordenamiento
        $orderBy = "";
        if (isset($_POST['order']) && is_array($_POST['order'])) {
            $order = $_POST['order'][0]; // Primer criterio de orden
            $columnIndex = intval($order['column']);
            $sortDir = strtoupper($order['dir']) === 'ASC' ? 'ASC' : 'DESC';
            if (isset($columnas[$columnIndex])) {
                $orderBy = "ORDER BY `" . $columnas[$columnIndex] . "` " . $sortDir;
            }
        }

        // Filtrado global y por columnas
        $where = "";
        $params = [];

        // 🔎 Filtro global
        if (!empty($_POST['search']['value'])) {
            $search = $_POST['search']['value'];
            $where = "WHERE (";
            foreach ($columnas as $col) {
                $where .= "`$col` LIKE :search OR ";
            }
            $where = substr($where, 0, -3) . ')';
            $params[':search'] = "%$search%";
        }

        // 🔎 Filtros individuales por columna
        foreach ($columnas as $i => $col) {
            if (!empty($_POST['columns'][$i]['search']['value'])) {
                $colSearch = $_POST['columns'][$i]['search']['value'];
                $where .= ($where == "" ? "WHERE " : " AND ") . "`$col` LIKE :search$i ";
                $params[":search$i"] = "%$colSearch%";
            }
        }

        // 🔧 Construcción dinámica del SQL
        $sql = "SELECT SQL_CALC_FOUND_ROWS `" . implode("`, `", $columnas) . "` 
            FROM `$tabla` 
            $where 
            $orderBy";

        // ⚙️ Solo aplicar LIMIT si $length != -1 (para exportaciones traer todo)
        if ($length != -1) {
            $sql .= " LIMIT :start, :length";
        }

        $stmt = $this->conexionEstablecida->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }

        // Solo enlazar paginación si aplica
        if ($length != -1) {
            $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
            $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
        }

        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Total de registros filtrados
        $filteredTotal = $this->conexionEstablecida->query("SELECT FOUND_ROWS()")->fetchColumn();

        // Total de registros en la tabla
        $totalQuery = $this->conexionEstablecida->query("SELECT COUNT(`$index_column`) FROM `$tabla`");
        $totalRecords = $totalQuery->fetchColumn();

        // Salida para DataTables o exportación
        return [
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $filteredTotal,
            "data" => $data
        ];
    }


    public function obtenerDatosTabla__paraemtros($tabla, $index_column, $columnas, $parametros = [])
    {

        // Validación segura de start y length
        $start = isset($_POST['start']) && is_numeric($_POST['start']) && $_POST['start'] >= 0
            ? (int) $_POST['start']
            : 0;

        $length = isset($_POST['length']) && is_numeric($_POST['length']) && $_POST['length'] > 0
            ? (int) $_POST['length']
            : 10;

        $draw = $_POST['draw'] ?? 1;

        $orderBy = "";
        if (isset($_POST['order']) && is_array($_POST['order'])) {
            $order = $_POST['order'][0];
            $columnIndex = intval($order['column']);
            $sortDir = strtoupper($order['dir']) === 'ASC' ? 'ASC' : 'DESC';
            if (isset($columnas[$columnIndex])) {
                $orderBy = "ORDER BY `" . $columnas[$columnIndex] . "` " . $sortDir;
            }
        }

        $where = "";
        $params = [];

        // Filtro global
        if (!empty($_POST['search']['value'])) {
            $search = $_POST['search']['value'];
            $where = "WHERE (";
            foreach ($columnas as $col) {
                $where .= "`$col` LIKE :search OR ";
            }
            $where = substr($where, 0, -3) . ')';
            $params[':search'] = "%$search%";
        }

        // Filtros por columna individual
        foreach ($columnas as $i => $col) {
            if (!empty($_POST['columns'][$i]['search']['value'])) {
                $colSearch = $_POST['columns'][$i]['search']['value'];
                $where .= ($where == "" ? "WHERE " : " AND ") . "`$col` LIKE :search$i ";
                $params[":search$i"] = "%$colSearch%";
            }
        }

        // Filtros adicionales enviados desde el controlador
        foreach ($parametros as $campo => $valor) {
            if ($valor !== null) {
                $where .= ($where == "" ? "WHERE " : " AND ") . "`$campo` = :$campo ";
                $params[":$campo"] = $valor;
            }
        }

        // Consulta SQL segura
        $sql = "SELECT SQL_CALC_FOUND_ROWS `" . implode("`, `", $columnas) . "` 
                FROM `$tabla` 
                $where 
                $orderBy 
                LIMIT :start, :length";

        $stmt = $this->conexionEstablecida->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':length', $length, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $filteredTotal = $this->conexionEstablecida->query("SELECT FOUND_ROWS()")->fetchColumn();
        $totalQuery = $this->conexionEstablecida->query("SELECT COUNT(`$index_column`) FROM `$tabla`");
        $totalRecords = $totalQuery->fetchColumn();

        return [
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $filteredTotal,
            "data" => $data
        ];
    }

    public function obtenerDatosTabla__paraemtros__exportar($tabla, $index_column, $columnas, $parametros = [], $start = 0, $length = 10)
    {

        $draw = $_POST['draw'] ?? 1;

        $orderBy = "";
        if (isset($_POST['order']) && is_array($_POST['order'])) {
            $order = $_POST['order'][0];
            $columnIndex = intval($order['column']);
            $sortDir = strtoupper($order['dir']) === 'ASC' ? 'ASC' : 'DESC';
            if (isset($columnas[$columnIndex])) {
                $orderBy = "ORDER BY `" . $columnas[$columnIndex] . "` " . $sortDir;
            }
        }

        $where = "";
        $params = [];

        if (!empty($_POST['search']['value'])) {
            $search = $_POST['search']['value'];
            $where = "WHERE (";
            foreach ($columnas as $col) {
                $where .= "`$col` LIKE :search OR ";
            }
            $where = substr($where, 0, -3) . ')';
            $params[':search'] = "%$search%";
        }

        if (isset($_POST['columns']) && is_array($_POST['columns'])) {
            foreach ($_POST['columns'] as $column) {
                if (!empty($column['search']['value']) && !empty($column['data'])) {
                    $colName = $column['data'];

                    if (in_array($colName, $columnas)) {
                        $paramKey = ":search_" . $colName;
                        $where .= ($where === "" ? "WHERE " : " AND ") . "`$colName` LIKE $paramKey ";
                        $params[$paramKey] = "%" . $column['search']['value'] . "%";
                    }
                }
            }
        }


        foreach ($parametros as $campo => $valor) {
            if ($valor !== null) {
                $where .= ($where == "" ? "WHERE " : " AND ") . "`$campo` = :$campo ";
                $params[":$campo"] = $valor;
            }
        }

        // 👇 Ajustamos aquí el valor del límite si se recibe -1
        $sqlLimit = "";
        if ($length != -1) {
            $sqlLimit = "LIMIT :start, :length";
        }

        $sql = "SELECT SQL_CALC_FOUND_ROWS `" . implode("`, `", $columnas) . "` 
                FROM `$tabla` 
                $where 
                $orderBy 
                $sqlLimit";

        $stmt = $this->conexionEstablecida->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }

        if ($length != -1) {
            $stmt->bindValue(':start', (int) $start, PDO::PARAM_INT);
            $stmt->bindValue(':length', (int) $length, PDO::PARAM_INT);
        }

        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $filteredTotal = $this->conexionEstablecida->query("SELECT FOUND_ROWS()")->fetchColumn();
        $totalQuery = $this->conexionEstablecida->query("SELECT COUNT(`$index_column`) FROM `$tabla`");
        $totalRecords = $totalQuery->fetchColumn();

        return [
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $filteredTotal,
            "data" => $data
        ];
    }

    public function __destruct()
    {
        $this->conexionEstablecida = null;
    }
}
