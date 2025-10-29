<?php

namespace App\Presentation\Controllers;

use App\Domain\Services\ServicesAdmin;
use App\Application\Auth\Auth;

use App\Domain\Repositories\Dinardap;

class ControllersAdmin
{

  private $constructor;
  private $constructor__auth;
  private $constructor__dinardap;

  private $fecha;
  private $hora;
  private $arrayRolesFuncionarios;
  private $ruta;
  private $ruta__2;
  private $ruta__3;

  public function __construct()
  {

    date_default_timezone_set("America/Guayaquil");

    $this->constructor__dinardap = Dinardap::getInstance();
    $this->constructor = ServicesAdmin::getInstance();
    $this->constructor__auth = Auth::getInstance();

    $this->fecha = date('Y-m-d');
    $this->hora = date('H:i:s');

    $this->arrayRolesFuncionarios = ['7' => 1, '2' => 1, '3' => 3, '3' => 1];

    $this->ruta = '../repositorio/jovenesEnAccion/cedula/';
    $this->ruta__2 = '../repositorio/jovenesEnAccion/actividades/';
    $this->ruta__3 = '../repositorio/jovenesEnAccion/certificadoBancario/';
  }

  public function observableAxios__generar__codigo($post)
  {

    $numeroAleatorio = str_pad(rand(0, 999999), 6, "0", STR_PAD_LEFT);

    $this->constructor->actualiza__general("UPDATE reseteo_credencial SET estado='I' WHERE idCredencial='" . $post["idCredencial"] . "';");

    $consulta = $this->constructor->select("SELECT correo,(SELECT a1.nombres FROM beneficiario_datos_personales AS a1 WHERE a1.idCredencial=beneficiario_datoscontacto.idCredencial) AS nombre, (SELECT a1.cedula FROM beneficiario_datos_personales AS a1 WHERE a1.idCredencial=beneficiario_datoscontacto.idCredencial) AS cedula FROM beneficiario_datoscontacto WHERE idCredencial='" . $post["idCredencial"] . "';");
    foreach ($consulta as $valor) {
      $correo = $valor["correo"];
      $nombre = $valor["nombre"];
      $cedula = $valor["cedula"];
    }

    $this->constructor->inserta__general("reseteo_credencial", ['codigo', 'idCredencial', 'fecha', 'hora', 'estado'], array(
      ':codigo' => $numeroAleatorio,
      ':idCredencial' => $post["idCredencial"],
      ':fecha' =>  $this->fecha,
      ':hora' =>  $this->hora,
      ':estado' => 'A',
    ));

    $bodyMensaje = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>JOVENES EN ACCIÓN</title><style type="text/css">body {background:#EEE; padding:30px; font-size:16px;}' . '</style>' . '</head>' . '<div style="font-weight:bold; font-size:10px;">Asunto: Código de activación de credenciales</div><br><div style="font-size:10px;">Estimado ' . $nombre . ' con cédula ' . $cedula . ' su código de validación es (el mismo tiene vigencia de 5 minutos):</div><br><div style="display:flex; font-weight:bold;">' . $numeroAleatorio . '</div></div></body></html>';

    $this->constructor->enviarCorreo([$correo], $bodyMensaje);

    return 1;
  }

  public function cumplimiento__finalizar($post)
  {
    $consulta = $this->constructor->select__general("SELECT id FROM beneficiario_validacion WHERE seccion3='A' AND idCredencial='" . $post["idCredencial"] . "';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (empty($id)) {
      return 0;
    } else {
      return 1;
    }
  }

  public function observableAxios__cargar_capacitacion($post)
  {
    return $this->constructor->select__general("SELECT id,lugarDeCapacitacion,fechaDeCapacitacion,horaDeCapacitacion,tipoCapacitacion,direccionCapacitacion,linkAcceso FROM beneficiario_capacitacion WHERE cedula='" . $post["cedula"] . "';");
  }

  public function observableAxios__cargar__edicionCuenta($post)
  {
    $consulta = $this->constructor->select__general("SELECT id FROM beneficiario_cuenta_actualizacion WHERE idCredencial='" . $post["idCredencial"] . "';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (empty($id)) {
      return 0;
    } else {
      return 1;
    }
  }

  public function observableAxios__cargar_asignacion($post)
  {
    return $this->constructor->select__general("SELECT id,cedula,cod_pago_rechazo,area_responsable,area_designacion,lugar_designacion,zona,cod_distrito,provincia_distrito,canton_distrito,direccion_distrito,nombre_director_distrital,correo_electronico,actividadGeneral FROM beneficiario_asignacion WHERE cedula='" . $post["cedula"] . "';");
  }

  public function observableAxios__cargar_datos_bancarios($post)
  {
    return $this->constructor->select__general("SELECT id,tipoCuenta,numeroCuenta,idEntidadBancaria,(SELECT a1.razonSocial FROM entidades_bancarias AS a1 WHERE a1.id=beneficiario_cuenta.idEntidadBancaria) AS bancoData,(SELECT a1.nombre FROM tipo_cuenta AS a1 WHERE a1.id=beneficiario_cuenta.tipoCuenta) AS tipoCuentaData  FROM beneficiario_cuenta WHERE idCredencial='" . $post["idCredencial"] . "';");
  }

  public function observableAxios__obtener__tipo__cuenta()
  {
    return $this->constructor->select__general("SELECT id,nombre FROM tipo_cuenta;");
  }

  public function observableAxios__obtener__bancos()
  {
    return $this->constructor->select__general("SELECT id,codigoOrganizacion,ruc,razonSocial,razonSocial,tipo FROM entidades_bancarias;");
  }

  public function informacionBeneficiario__pag__no__cumple($start, $length, $search = '', $columnFilters = [])
  {

    $whereParts = [];

    // 🔎 Filtro global
    if (!empty($search)) {
      $safeSearch = addslashes($search);
      $whereParts[] = "(`nombre` LIKE '%$safeSearch%' 
                          OR `cedula` LIKE '%$safeSearch%' 
                          OR `apellidos` LIKE '%$safeSearch%')";
    }

    // 🔎 Filtros individuales por columna
    if (!empty($columnFilters)) {
      $columnNames = [
        'id',
        'cedula',
        'apellidos',
        'fechaNacimiento',
        'nombre',
        'siglas',
        'nombreInstitucion',
        'area',
        'destreza',
        'genero',
        'nacionalidad',
        'idProvincia',
        'provincia',
        'idCanton',
        'canton',
        'idParroquia',
        'parroquia',
        'direccion',
        'telefono',
        'correo',
        'idifi',
        'nombreCorto',
        'tipoCuenta',
        'numeroCuenta',
        'isspol',
        'issfa',
        'iess',
        'area_mdh',
        'puntaje',
        'condicion_pobreza',
        'beneficios_mdh',
        'beneficiario_jovenes_1',
        'cumplimiento',
        'puntaje_num',
        'orden_puntaje',
        'mindedec_29600',
        'fecha',
        'hora'
      ];

      foreach ($columnFilters as $index => $filterValue) {
        if (!empty($filterValue) && isset($columnNames[$index])) {
          $safeValue = addslashes($filterValue);
          $whereParts[] = "`{$columnNames[$index]}` LIKE '%$safeValue%'";
        }
      }
    }

    $where = '';
    if (!empty($whereParts)) {
      $where = 'WHERE ' . implode(' AND ', $whereParts);
    }

    // 📋 Armar SQL
    $sql = "SELECT `id`,`cedula`,`apellidos`,`fechaNacimiento`,`nombre`,`siglas`,`nombreInstitucion`,
                        `area`,`destreza`,`genero`,`nacionalidad`,`idProvincia`,`provincia`,`idCanton`,
                        `canton`,`idParroquia`,`parroquia`,`direccion`,`telefono`,`correo`,`idifi`,
                        `nombreCorto`,`tipoCuenta`,`numeroCuenta`,`isspol`,`issfa`,`iess`,`area_mdh`,
                        `puntaje`,`condicion_pobreza`,`beneficios_mdh`,`beneficiario_jovenes_1`,
                        `cumplimiento`,`puntaje_num`,`orden_puntaje`,`mindedec_29600`,`fecha`,
                        `hora`
                FROM `beneficiario_anulado`
                $where";

    // ⚙️ Solo aplicar límite si $length != -1
    if ($length != -1) {
      $sql .= " LIMIT $length OFFSET $start";
    }

    $data = $this->constructor->select__talentoHumano($sql);

    // Totales
    $total = $this->constructor->select__talentoHumano("SELECT COUNT(*) AS total FROM `beneficiario_anulado`")[0]['total'];
    $filtered = !empty($where) ? count($data) : $total;

    return [
      'data'     => $data,
      'total'    => $total,
      'filtered' => $filtered
    ];
  }

  public function informacionBeneficiario__pag($start, $length, $search = '', $columnFilters = [])
  {

    $whereParts = [];

    // 🔎 Filtro global
    if (!empty($search)) {
      $safeSearch = addslashes($search);
      $whereParts[] = "(`nombre` LIKE '%$safeSearch%' 
                          OR `cedula` LIKE '%$safeSearch%' 
                          OR `apellidos` LIKE '%$safeSearch%')";
    }

    // 🔎 Filtros individuales por columna
    if (!empty($columnFilters)) {
      $columnNames = [
        'id',
        'cedula',
        'apellidos',
        'fechaNacimiento',
        'nombre',
        'siglas',
        'nombreInstitucion',
        'area',
        'destreza',
        'genero',
        'nacionalidad',
        'idProvincia',
        'provincia',
        'idCanton',
        'canton',
        'idParroquia',
        'parroquia',
        'direccion',
        'telefono',
        'correo',
        'idifi',
        'nombreCorto',
        'tipoCuenta',
        'numeroCuenta',
        'isspol',
        'issfa',
        'iess',
        'area_mdh',
        'puntaje',
        'condicion_pobreza',
        'beneficios_mdh',
        'beneficiario_jovenes_1',
        'cumplimiento',
        'puntaje_num',
        'orden_puntaje',
        'mindedec_29600',
        'fecha',
        'hora',
        'idCredencial'
      ];

      foreach ($columnFilters as $index => $filterValue) {
        if (!empty($filterValue) && isset($columnNames[$index])) {
          $safeValue = addslashes($filterValue);
          $whereParts[] = "`{$columnNames[$index]}` LIKE '%$safeValue%'";
        }
      }
    }

    $where = '';
    if (!empty($whereParts)) {
      $where = 'WHERE ' . implode(' AND ', $whereParts);
    }

    // 📋 Armar SQL
    $sql = "SELECT `id`,`cedula`,`apellidos`,`fechaNacimiento`,`nombre`,`siglas`,`nombreInstitucion`,
                        `area`,`destreza`,`genero`,`nacionalidad`,`idProvincia`,`provincia`,`idCanton`,
                        `canton`,`idParroquia`,`parroquia`,`direccion`,`telefono`,`correo`,`idifi`,
                        `nombreCorto`,`tipoCuenta`,`numeroCuenta`,`isspol`,`issfa`,`iess`,`area_mdh`,
                        `puntaje`,`condicion_pobreza`,`beneficios_mdh`,`beneficiario_jovenes_1`,
                        `cumplimiento`,`puntaje_num`,`orden_puntaje`,`mindedec_29600`,`fecha`,
                        `hora`,`idCredencial`
                FROM `beneficiario`
                $where";

    // ⚙️ Solo aplicar límite si $length != -1
    if ($length != -1) {
      $sql .= " LIMIT $length OFFSET $start";
    }

    $data = $this->constructor->select__talentoHumano($sql);

    // Totales
    $total = $this->constructor->select__talentoHumano("SELECT COUNT(*) AS total FROM `beneficiario`")[0]['total'];
    $filtered = !empty($where) ? count($data) : $total;

    return [
      'data'     => $data,
      'total'    => $total,
      'filtered' => $filtered
    ];
  }

  public function comprobarUsuario__reseteoContrasena($post)
  {

    $consulta = $this->constructor->select("SELECT id FROM reseteo_credencial WHERE codigo='" . $post["codigo"] . "' AND idCredencial='" . $post["idCredencial"] . "' AND estado='A';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (!empty($id)) {

      $contrasena = sha1($post["contrasena__1"]);

      $this->constructor->actualiza__general("UPDATE reseteo_credencial SET estado='I' WHERE idCredencial='" . $post["idCredencial"] . "';");
      $this->constructor->actualiza__general("UPDATE credencial SET contrasena='" . $contrasena . "' WHERE idCredencial='" . $post["idCredencial"] . "';");

      return 1;
    } else {
      return 0;
    }
  }


  public function comprobarUsuario($post)
  {

    $consulta = $this->constructor->select("SELECT idCredencial FROM credencial WHERE usuario='" . $post["usuario"] . "';");
    foreach ($consulta as $valor) {
      $idCredencial = $valor["idCredencial"];
    }

    if (!empty($idCredencial)) {

      $this->constructor->actualiza__general("UPDATE reseteo_credencial SET estado='I' WHERE idCredencial='" . $idCredencial . "';");

      $consulta = $this->constructor->select("SELECT IFNULL((SELECT a1.correo FROM beneficiario_datoscontacto AS a1 WHERE a1.idCredencial=a.idCredencial LIMIT 1),(SELECT a1.email FROM contacto AS a1 WHERE a1.idCredencial=a.idCredencial LIMIT 1)) AS correo FROM credencial AS a  WHERE a.idCredencial='" . $idCredencial . "';");
      foreach ($consulta as $valor) {
        $correo = $valor["correo"];
      }

      $numeroAleatorio = str_pad(rand(0, 999999), 6, "0", STR_PAD_LEFT);


      $this->constructor->inserta__general("reseteo_credencial", ['codigo', 'idCredencial', 'fecha', 'hora', 'estado'], array(
        ':codigo' => $numeroAleatorio,
        ':idCredencial' => $idCredencial,
        ':fecha' =>  $this->fecha,
        ':hora' =>  $this->hora,
        ':estado' => 'A',
      ));


      $bodyMensaje = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>INCENTIVO TRIBUTARIO</title><style type="text/css">body {background:#EEE; padding:30px; font-size:16px;}' . '</style>' . '</head>' . '<div style="font-weight:bold; font-size:10px;">Asunto: Código de recuperación de credenciales</div><br><div style="font-size:10px;">Su código de validación es (el mismo tiene vigencia de 5 minutos):</div><br><div style="display:flex; font-weight:bold;">' . $numeroAleatorio . '</div></div></body></html>';

      $this->constructor->enviarCorreo([$correo], $bodyMensaje);

      return $idCredencial;
    } else {

      return 0;
    }
  }

  public function obtener__rol__definido($post)
  {

    return $this->constructor->select__general("SELECT a.idRol FROM pivote_credencial_rol AS a INNER JOIN rol AS b ON a.idRol=b.idRol WHERE a.idCredencial='" . $post["idCredencial"] . "';");
  }

  public function parroquia__con($idCanton)
  {

    return $this->constructor->select__general("SELECT a.depParroquia, a.nombre FROM parroquia AS a WHERE a.depCanton = '$idCanton' AND EXISTS (SELECT 1 FROM puntos__activate AS a1 WHERE a1.parroquia COLLATE latin1_general_ci LIKE CONCAT('%', a.nombre COLLATE latin1_general_ci, '%')) ORDER BY a.nombre ASC;");
  }

  public function beneficiario__correoElectronico($idCredencial)
  {
    return $this->constructor->select__general("SELECT correo FROM beneficiario_datoscontacto WHERE idCredencial='$idCredencial';");
  }

  public function actualizar__credenciales__beneficiario($post)
  {

    foreach ($this->beneficiario__correoElectronico($post["idCredencial"]) as $valor) {
      $correo = $valor["correo"];
    }

    $contrasena = sha1($post["password"]);
    $this->constructor->actualizacionConsultaParametros("UPDATE credencial SET contrasena=:contrasena WHERE idCredencial=:idCredencial;", [':contrasena' => $contrasena, ':idCredencial' => $post["idCredencial"]]);
    $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_activa_credencial SET estado=:estado WHERE idCredencial=:idCredencial;", [':estado' => 'A', ':idCredencial' => $post["idCredencial"]]);

    $this->constructor__auth->logout();

    $bodyMensaje = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>INCENTIVO TRIBUTARIO</title><style type="text/css">body {background:#EEE; padding:30px; font-size:16px;}' . '</style>' . '</head>' . '<div style="font-weight:bold; font-size:10px;">Asunto: Validación credenciales de usuario</div><br><div style="font-size:10px;">Su credenciales fueron válidadas:</div><br><div style="display:flex;"><span style="font-weight:bold; font-size:10px;">Usuario: </span><span style="font-size:10px;">Cédula de identidad del beneficiario</span></div><br><div style="display:flex;"><span style="font-weight:bold; font-size:10px;">Contraseña: </span><span style="font-size:10px;">' . $post["password"] . '</span></div><br><div font-size:10px;"><span style="font-weight:bold; font-size:10px;">Canales de atención: </span></div><div font-size:10px;"><span style="font-weight:bold; font-size:10px;">Código postal: </span><span style="font-size:10px;">170501 / Quito - Ecuador</span></div><div font-size:10px;"><span style="font-weight:bold; font-size:10px;">Teléfono: </span><span style="font-size:10px;">+593-2 396-9200 ext. 2305</span></div><div font-size:10px;"><span style="font-weight:bold; font-size:10px;">Email: ecuatorianos@deporte.gob.ec</span></div></body></html>';

    $this->constructor->enviarCorreo([$correo], $bodyMensaje);

    return 1;
  }


  public function provincia__dependencia($post)
  {
    return $this->constructor->select__general("SELECT b.idProvincia, b.nombre FROM configuracion_dependencia_provincia AS a INNER JOIN provincia AS b ON a.idProvincia=b.idProvincia WHERE a.idDependencia='" . $post["id"] . "';");
  }

  public function dependencia()
  {
    return $this->constructor->select__general("SELECT id,dependencia FROM configuracion_dependencia WHERE estado='A';");
  }

  public function dependencia__inserta($idDependencia)
  {
    return $this->constructor->select__general("SELECT dependencia AS nombre FROM configuracion_dependencia WHERE id='$idDependencia';");
  }

  public function provincia__buscador($id)
  {
    return $this->constructor->select__general("SELECT nombre FROM provincia WHERE idProvincia='$id';");
  }


  public function canton__buscador($id)
  {
    return $this->constructor->select__general("SELECT nombre FROM canton WHERE depCanton='$id';");
  }

  public function parroquia__buscador($id)
  {
    return $this->constructor->select__general("SELECT nombre FROM parroquia WHERE depParroquia='$id';");
  }

  public function obtener__direccionBeneficiario($post)
  {

    return $this->constructor->select("SELECT provincia,canton,parroquia,direccion FROM beneficiario_domicilio WHERE idCredencial='" . $post["idCredencial"] . "';");
  }

  public function obtenerProvinciaNombres()
  {

    return $this->constructor->select("SELECT idProvincia,nombre FROM provincia;");
  }


  public function obtener__cantonNombres($post)
  {

    $array = array();

    $sanitized_provincia = strtoupper(trim($post["provincia"]));

    $consulta = $this->constructor->select("SELECT idProvincia FROM provincia WHERE nombre LIKE '%$sanitized_provincia%';");
    foreach ($consulta as $valor) {
      array_push($array, $valor["idProvincia"]);
    }

    $depProvinciaBuscar = implode(', ', $array);

    return $this->constructor->select("SELECT depCanton,nombre FROM canton WHERE idProvincia IN ($depProvinciaBuscar);");
  }

  public function obtener__parroquiasNombres($post)
  {

    $array = array();

    $sanitized_canton = strtoupper(trim($post["canton"]));

    $consulta = $this->constructor->select("SELECT depCanton FROM canton WHERE nombre LIKE '%$sanitized_canton%';");
    foreach ($consulta as $valor) {
      array_push($array, $valor["depCanton"]);
    }

    $depCantoBuscar = implode(', ', $array);

    return $this->constructor->select("SELECT idParroquia,nombre FROM parroquia WHERE depCanton IN ($depCantoBuscar);");
  }

  public function obtener__rol__pertenece($post)
  {

    $consulta = $this->constructor->select("SELECT b.nombre FROM pivote_credencial_rol AS a INNER JOIN rol AS b ON a.idRol=b.idRol WHERE a.idCredencial='" . $post["idCredencial"] . "';");
    foreach ($consulta as $valor) {
      $nombre = $valor["nombre"];
    }

    if ($nombre === "Mesa ayuda") {
      return 1;
    } else {
      return 0;
    }
  }


  public function informacionRoles__asignadoRoles($post)
  {

    $idCredencial = $this->informacion__idCredencial($post["cedula"]);

    return $this->constructor->select("SELECT b.nombre FROM pivote_credencial_rol AS a INNER JOIN rol AS b ON a.idRol=b.idRol WHERE a.idCredencial='$idCredencial';");
  }


  public function obtener__idRol($nombreRol)
  {

    $consulta = $this->constructor->select("SELECT idRol FROM rol WHERE nombre LIKE '%$nombreRol%' LIMIT 1;");
    foreach ($consulta as $valor) {
      $idRol = $valor["idRol"];
    }

    return $idRol;
  }

  public function insertarRoles($post)
  {

    $_POST['idUsuario'] = $post["idUsuario"];

    $informacionGeneral = $this->informacionUsuario__id($_POST);
    foreach ($informacionGeneral as $valor) {
      $cedula = $valor["cedula"];
      $password = $valor["password"];
      $nombreCompleto = $valor["nombreCompleto"];
    }

    $insertarCredencial = $this->informacion__idCredencial($cedula);

    if (intval($insertarCredencial) === 0) {

      $this->constructor->inserta__general("credencial", ['usuario', 'contrasena', 'fecha', 'hora', 'estado', 'idCreador'], array(
        ':usuario' => $cedula,
        ':contrasena' => $password,
        ':fecha' =>  $this->fecha,
        ':hora' =>  $this->hora,
        ':estado' =>  'A',
        ':idCreador' =>  $post["idCredencial"],
      ));


      $consultaMaximo = $this->constructor->select("SELECT MAX(idCredencial) AS maximo FROM credencial;");
      foreach ($consultaMaximo as $valorMaximo) {
        $maximo = $valorMaximo["maximo"];
      }


      $this->constructor->inserta__general("usuario", ['cedula', 'nombre', 'fecha', 'hora', 'idCredencial'], array(
        ':cedula' => $cedula,
        ':nombre' => $nombreCompleto,
        ':fecha' =>  $this->fecha,
        ':hora' =>  $this->hora,
        ':idCredencial' => $maximo,
      ));
    }

    $consulta = $this->constructor->select("SELECT idCredencial FROM credencial WHERE usuario='$cedula';");
    foreach ($consulta as $valor) {
      $idCredencial = $valor["idCredencial"];
    }

    $this->constructor->actualiza__general("DELETE FROM pivote_credencial_rol WHERE idCredencial='$idCredencial';");

    $seleccionados = json_decode($post['seleccionados']);
    foreach ($seleccionados as $valor) {

      $idRolBase = $this->obtener__idRol($valor);
      $this->constructor->inserta__general("pivote_credencial_rol", ['idCredencial', 'idRol', 'fecha', 'hora'], array(
        ':idCredencial' => $idCredencial,
        ':idRol' => $idRolBase,
        ':fecha' =>  $this->fecha,
        ':hora' =>  $this->hora,
      ));
    }

    return 1;
  }

  public function informacion__idCredencial($usuario)
  {

    $consulta = $this->constructor->select("SELECT idCredencial FROM credencial WHERE usuario='$usuario';");
    foreach ($consulta as $valor) {
      $idCredencial = $valor["idCredencial"];
    }

    if (!empty($idCredencial)) {
      return $idCredencial;
    } else {
      return 0;
    }
  }

  public function informacionRoles()
  {

    return $this->constructor->select("SELECT idRol,nombre FROM rol WHERE estado='A' AND nombre<>'Administrador' AND nombre<>'Beneficiario' GROUP BY nombre;");
  }

  public function informacionUsuario__id($post)
  {

    $informacionGeneral = $this->constructor->select__talentoHumano("SELECT a.id_usuario,a.cedula,CONCAT_WS(' ',REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(a.nombre, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó'),REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(a.apellido, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó')) AS nombreCompleto,a.usuario, REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(c.descripcionFisicamenteEstructura, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó')  AS area, REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(b.descripcionPuestoInstitucional, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó') AS cargo, a.password  FROM ezonshar_mdepsaddb.th_usuario AS a INNER JOIN ezonshar_mdepsaddb.th_puestoinstitucional AS b ON a.puestoInstitucional=b.id_PuestoInstitucional INNER JOIN ezonshar_mdepsaddb.th_fisicamenteestructura AS c ON c.id_FisicamenteEstructura=a.fisicamenteEstructura WHERE a.id_usuario ='" . $post["idUsuario"] . "';");

    return $informacionGeneral;
  }

  public function informacionUsuario__beneficiario($post)
  {

    $consulta = $this->constructor->select__talentoHumano("select `a`.`id` AS `id`,concat_ws(' ',`a`.`fecha`,`a`.`hora`) AS `fechaHoraEnvioCuestionario`,(select `a1`.`cedula` from `beneficiario_datos_personales` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `cedula`,(select `a1`.`nombres` from `beneficiario_datos_personales` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `nombre`,(select `a1`.`genero` from `beneficiario_datos_personales` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `genero`,(select `a1`.`nacionalidad` from `beneficiario_datos_personales` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `nacionalidad`,(select `a1`.`provincia` from `beneficiario_domicilio` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `provincia`,(select `a1`.`canton` from `beneficiario_domicilio` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `canton`,(select `a1`.`parroquia` from `beneficiario_domicilio` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `parroquia`,(select `a1`.`telefono` from `beneficiario_datoscontacto` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `telefono`,(select `a1`.`correo` from `beneficiario_datoscontacto` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `correo`,(select `a1`.`nombreContactoEmergencia` from `beneficiario_datoscontacto` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `nombreContactoEmergencia`,(select `a1`.`contactoEmergencia` from `beneficiario_datoscontacto` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `contactoEmergencia`,(select `a1`.`tipoCuenta` from `beneficiario_cuenta` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `tipoCuenta`,(select `a1`.`numeroCuenta` from `beneficiario_cuenta` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `numeroCuenta`,(select `a1`.`nombreCorto` from `beneficiario_cuenta` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `nombreCorto`,(select ifnull(`a1`.`fechaEditaCuentaBancaria`,'NO MÓDIFICO') from `beneficiario_validacion` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `fechaEditaCuentaBancaria`,(select `a1`.`tipo` from `beneficiario_validacion` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `actividad`,(select `a1`.`documento` from `beneficiario_validacion` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `documento`,a.idCredencial,(SELECT a1.callePrincipal FROM beneficiario_domicilio AS a1 WHERE a1.idCredencial=a.idCredencial) AS callePrincipal,(SELECT a1.calleSecundaria FROM beneficiario_domicilio AS a1 WHERE a1.idCredencial=a.idCredencial) AS calleSecundaria,(select `a1`.`validezEditaFotografia` from `beneficiario_validacion` `a1` where `a1`.`idCredencial` = `a`.`idCredencial`) AS `validezEditaFotografia` from (`beneficiario_cuestionario_enviado` `a` join `beneficiario_datos_personales` `b1` on(`b1`.`idCredencial` = `a`.`idCredencial`)) WHERE b1.cedula LIKE '%" . $post["nombre"] . "%' OR b1.nombres='%" . $post["nombre"] . "%'  group by `a`.`idCredencial`,`b1`.`cedula` order by `a`.`id` desc;");

    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (empty($id)) {

      return [];
    } else {

      return $consulta;
    }
  }

  public function informacionUsuario($post)
  {

    $informacionGeneral = $this->constructor->select__talentoHumano("SELECT a.id_usuario,a.cedula,CONCAT_WS(' ',REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(a.nombre, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó'),REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(a.apellido, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó')) AS nombreCompleto,a.usuario, REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(c.descripcionFisicamenteEstructura, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó')  AS area, REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(b.descripcionPuestoInstitucional, 'Ã¡', 'á'),'Ã©','é'),'Ã­','í'),'Ã³','ó'),'Ãº','ú'),'Ã‰','É'),'ÃŒ','Í'),'Ã“','Ó'),'Ãš','Ú'),'Ã±','ñ'),'Ã‘','Ñ'),'&#039;',' ` '),'Ã','Á'),'',' '),'Ã','Á'),'SI','SI'),'â€œ',''),'â€',''),'Á²','ó') AS cargo, a.password  FROM ezonshar_mdepsaddb.th_usuario AS a INNER JOIN ezonshar_mdepsaddb.th_puestoinstitucional AS b ON a.puestoInstitucional=b.id_PuestoInstitucional INNER JOIN ezonshar_mdepsaddb.th_fisicamenteestructura AS c ON c.id_FisicamenteEstructura=a.fisicamenteEstructura WHERE a.nombre LIKE '%" . $post["nombre"] . "%' OR a.apellido LIKE '%" . $post["nombre"] . "%' OR a.cedula LIKE '%" . $post["nombre"] . "%' OR a. usuario LIKE '%" . $post["nombre"] . "%' OR b.descripcionPuestoInstitucional LIKE '%" . $post["nombre"] . "%' OR c.descripcionFisicamenteEstructura LIKE '%" . $post["nombre"] . "%';");

    return $informacionGeneral;
  }

  public function reporteriaBeneficiarios__no()
  {
    return $this->constructor->obtenerDatosDataTablet(
      "vista_beneficiarios_no_cumple_criterio",
      "id",
      [
        'id',
        'cedula',
        'apellidos',
        'fechaNacimiento',
        'nombre',
        'siglas',
        'nombreInstitucion',
        'area',
        'destreza',
        'genero',
        'nacionalidad',
        'idProvincia',
        'provincia',
        'idCanton',
        'canton',
        'idParroquia',
        'parroquia',
        'direccion',
        'telefono',
        'correo',
        'idifi',
        'nombreCorto',
        'tipoCuenta',
        'numeroCuenta',
        'isspol',
        'issfa',
        'iess',
        'area_mdh',
        'puntaje',
        'condicion_pobreza',
        'beneficios_mdh',
        'beneficiario_jovenes_1',
        'cumplimiento',
        'puntaje_num',
        'orden_puntaje',
        'mindedec_29600',
        'fecha',
        'hora',
      ]
    );
  }

  public function reporteriaBeneficiarios()
  {
    return $this->constructor->obtenerDatosDataTablet(
      "vista_beneficiarios_cumple_criterio",
      "id",
      [
        'id',
        'cedula',
        'apellidos',
        'fechaNacimiento',
        'nombre',
        'siglas',
        'nombreInstitucion',
        'area',
        'destreza',
        'genero',
        'nacionalidad',
        'idProvincia',
        'provincia',
        'idCanton',
        'canton',
        'idParroquia',
        'parroquia',
        'direccion',
        'telefono',
        'correo',
        'idifi',
        'nombreCorto',
        'tipoCuenta',
        'numeroCuenta',
        'isspol',
        'issfa',
        'iess',
        'area_mdh',
        'puntaje',
        'condicion_pobreza',
        'beneficios_mdh',
        'beneficiario_jovenes_1',
        'cumplimiento',
        'puntaje_num',
        'orden_puntaje',
        'mindedec_29600',
        'fecha',
        'hora',
        'idCredencial'
      ]
    );
  }

  public function obtenerRespuestas()
  {

    return $this->constructor->select("SELECT a.id,a.nombre,idPregunta FROM cuestionario_respuesta AS a WHERE a.estado='A';");
  }

  public function comprobar__formulario__funcion__documento($idCredencial)
  {

    $consulta = $this->constructor->select("SELECT documento FROM beneficiario_validacion WHERE idCredencial='$idCredencial';");

    foreach ($consulta as $valor) {
      $documento = $valor["documento"];
    }

    return $documento;
  }

  public function datosCuentaBancaria($post)
  {

    return $this->constructor->select("SELECT tipoCuenta, numeroCuenta,nombreCorto FROM beneficiario_cuenta WHERE idCredencial='" . $post["idCredencial"] . "';");
  }

  public function actualizar__contactoEmergencia($idCredencial, $contacto, $nombre)
  {

    $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_datoscontacto SET contactoEmergencia=:contactoEmergencia,nombreContactoEmergencia=:nombreContactoEmergencia WHERE idCredencial=:idCredencial;", [':contactoEmergencia' => $contacto, ':idCredencial' => $idCredencial, ':nombreContactoEmergencia' => strtoupper($nombre)]);
  }

  public function select__cuentaBancariaValidada($tipoCuenta, $numeroCuenta, $nombreCorto, $idCredencial)
  {

    $consulta = $this->constructor->select("SELECT id FROM beneficiario_cuenta WHERE tipoCuenta='$tipoCuenta' AND numeroCuenta='$numeroCuenta' AND nombreCorto='$nombreCorto' AND idCredencial='$idCredencial';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }


    if (!empty($id)) {
      return $id;
    } else {
      return 0;
    }
  }

  public function obtenerIP()
  {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
      return $_SERVER['REMOTE_ADDR'];
    }
  }


  public function encontrar__beneficiario__validacion($idCredencial)
  {

    $consulta = $this->constructor->select("SELECT idCredencial AS id FROM beneficiario_validacion WHERE idCredencial='$idCredencial';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (!empty($id)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function niveles__existentes__id($indice, $idCredencial)
  {

    if (intval($indice) === 1) {
      $consulta = $this->constructor->select("SELECT id FROM beneficiario_validacion WHERE idCredencial='$idCredencial';");
      foreach ($consulta as $valor) {
        $id = $valor["id"];
      }
      if (!empty($id)) {
        return 0;
      } else {
        return 1;
      }
    } else if (intval($indice) === 2) {
      $consulta = $this->constructor->select("SELECT id FROM beneficiario_validacion WHERE idCredencial='$idCredencial' AND seccion2 IS NULL;");
      foreach ($consulta as $valor) {
        $id = $valor["id"];
      }
      if (!empty($id)) {
        return 1;
      } else {
        return 0;
      }
    } else if (intval($indice) === 3) {
      $consulta = $this->constructor->select("SELECT id FROM beneficiario_validacion WHERE idCredencial='$idCredencial' AND seccion3 IS NULL;");
      foreach ($consulta as $valor) {
        $id = $valor["id"];
      }
      if (!empty($id)) {
        return 1;
      } else {
        return 0;
      }
    } else if (intval($indice) === 4) {
      $consulta = $this->constructor->select("SELECT id FROM beneficiario_validacion WHERE idCredencial='$idCredencial' AND seccion4 IS NULL;");
      foreach ($consulta as $valor) {
        $id = $valor["id"];
      }
      if (!empty($id)) {
        return 1;
      } else {
        return 0;
      }
    }
  }

  public function ingresar__informacion($post)
  {

    if (intval($post["indice"]) === 1 && intval($this->niveles__existentes__id(intval($post["indice"]), $post["idCredencial"])) === 1) {


      $this->constructor->inserta__general("beneficiario_validacion", ['seccion1', 'fechaSeccion1', 'horaSeccion1', 'ipSeccion1', 'idCredencial'], array(
        ':seccion1' => 'A',
        ':fechaSeccion1' =>  $this->fecha,
        ':horaSeccion1' =>  $this->hora,
        ':ipSeccion1' => $this->obtenerIP(),
        ':idCredencial' => $post["idCredencial"]
      ));
    } else if (intval($post["indice"]) === 2 && $post["editarCuentaBancariaValidada"] === "true") {

      $consulta = $this->constructor->select("SELECT tipoCuenta,numeroCuenta,idEntidadBancaria FROM beneficiario_cuenta WHERE idCredencial='" . $post["idCredencial"] . "';");
      foreach ($consulta as $valor) {
        $this->constructor->inserta__general("beneficiario_cuenta_actualizacion", ['tipoCuenta', 'numeroCuenta', 'idEntidadBancaria', 'idCredencial', 'fecha', 'hora', 'ip'], array(
          ':tipoCuenta' => $valor["tipoCuenta"],
          ':numeroCuenta' => $valor["numeroCuenta"],
          ':idEntidadBancaria' => $valor["idEntidadBancaria"],
          ':idCredencial' => $post["idCredencial"],
          ':fecha' =>  $this->fecha,
          ':hora' =>  $this->hora,
          ':ip' => $this->obtenerIP()
        ));
      }

      $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_cuenta SET tipoCuenta=:tipoCuenta, numeroCuenta=:numeroCuenta, idEntidadBancaria=:idEntidadBancaria,fechaActualiza=:fechaActualiza,horaActualiza=:horaActualiza,ipActualiza=:ipActualiza WHERE idCredencial=:idCredencial;", [':tipoCuenta' => $post["tipoCuenta"], ':numeroCuenta' => $post["numeroCuenta"], ':idEntidadBancaria' => $post["nombreCorto"], ':fechaActualiza' => $this->fecha, ':horaActualiza' => $this->hora, ':ipActualiza' => $this->obtenerIP(), ':idCredencial' => $post["idCredencial"]]);

      $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_validacion SET seccion2=:seccion2, fechaSeccion2=:fechaSeccion2, horaSeccion2=:horaSeccion2, ipSeccion2=:ipSeccion2 WHERE idCredencial=:idCredencial;", [':seccion2' => 'A', ':fechaSeccion2' => $this->fecha, ':horaSeccion2' => $this->hora, ':ipSeccion2' => $this->obtenerIP(), ':idCredencial' => $post["idCredencial"]]);
    } else if (intval($this->niveles__existentes__id(intval($post["indice"]), $post["idCredencial"])) === 1 && intval($post["indice"]) === 2) {

      $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_validacion SET seccion2=:seccion2, fechaSeccion2=:fechaSeccion2, horaSeccion2=:horaSeccion2, ipSeccion2=:ipSeccion2 WHERE idCredencial=:idCredencial;", [':seccion2' => 'A', ':fechaSeccion2' => $this->fecha, ':horaSeccion2' => $this->hora, ':ipSeccion2' => $this->obtenerIP(), ':idCredencial' => $post["idCredencial"]]);
    } else if (intval($post["indice"]) === 3 && intval($this->niveles__existentes__id(intval($post["indice"]), $post["idCredencial"])) === 1) {

      $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_validacion SET seccion3=:seccion3, fechaSeccion3=:fechaSeccion3, horaSeccion3=:horaSeccion3, ipSeccion3=:ipSeccion3 WHERE idCredencial=:idCredencial;", [':seccion3' => 'A', ':fechaSeccion3' => $this->fecha, ':horaSeccion3' => $this->hora, ':ipSeccion3' => $this->obtenerIP(), ':idCredencial' => $post["idCredencial"]]);
    } else if (intval($post["indice"]) === 4 && intval($this->niveles__existentes__id(intval($post["indice"]), $post["idCredencial"])) === 1) {

      $consulta = $this->constructor->select("SELECT id FROM reseteo_credencial WHERE codigo='" . $post["codigo"] . "' AND idCredencial='" . $post["idCredencial"] . "' AND estado='A';");
      foreach ($consulta as $valor) {
        $idValidacion = $valor["id"];
      }

      if (empty($idValidacion)) {
        return 10;
      }

      $passwordEncriptado = sha1($post["password"]);

      $this->constructor->actualizacionConsultaParametros("UPDATE credencial SET contrasena=:contrasena WHERE idCredencial=:idCredencial;", [':contrasena' => $passwordEncriptado, ':idCredencial' => $post["idCredencial"]]);

      $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario_validacion SET seccion4=:seccion4, fechaSeccion4=:fechaSeccion4, horaSeccion4=:horaSeccion4, ipSeccion4=:ipSeccion4 WHERE idCredencial=:idCredencial;", [':seccion4' => 'A', ':fechaSeccion4' => $this->fecha, ':horaSeccion4' => $this->hora, ':ipSeccion4' => $this->obtenerIP(), ':idCredencial' => $post["idCredencial"]]);

      $this->constructor->actualiza__general("UPDATE reseteo_credencial SET estado='I' WHERE idCredencial='" . $post["idCredencial"] . "';");

      $consulta = $this->constructor->select("SELECT correo,(SELECT a1.nombres FROM beneficiario_datos_personales AS a1 WHERE a1.idCredencial=beneficiario_datoscontacto.idCredencial) AS nombre, (SELECT a1.cedula FROM beneficiario_datos_personales AS a1 WHERE a1.idCredencial=beneficiario_datoscontacto.idCredencial) AS cedula FROM beneficiario_datoscontacto WHERE idCredencial='" . $post["idCredencial"] . "';");
      foreach ($consulta as $valor) {
        $correo = $valor["correo"];
        $nombre = $valor["nombre"];
        $cedula = $valor["cedula"];
      }


      $bodyMensaje = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>JOVENES EN ACCIÓN</title><style type="text/css">body {background:#EEE; padding:30px; font-size:16px;}' . '</style>' . '</head>' . '<div style="font-weight:bold; font-size:10px;">Asunto: Finalización registro Jovenes en acción</div><br><div style="font-size:10px;">Estimado ' . $nombre . ' con cédula ' . $cedula . ' a finalizado el registro de Jovenes en acción satisfactoriamente.</div></body></html>';

      $this->constructor->enviarCorreo([$correo], $bodyMensaje);

    }


    return 1;
  }

  public function obtener__contacto__emergencia__nombre($post)
  {

    $consulta = $this->constructor->select("SELECT nombreContactoEmergencia FROM beneficiario_datoscontacto WHERE idCredencial='" . $post["idCredencial"] . "';");
    foreach ($consulta as $valor) {
      $nombreContactoEmergencia = $valor["nombreContactoEmergencia"];
    }

    return $nombreContactoEmergencia;
  }

  public function obtener__contacto__emergencia($post)
  {

    $consulta = $this->constructor->select("SELECT contactoEmergencia FROM beneficiario_datoscontacto WHERE idCredencial='" . $post["idCredencial"] . "';");
    foreach ($consulta as $valor) {
      $contactoEmergencia = $valor["contactoEmergencia"];
    }

    return $contactoEmergencia;
  }

  public function comprobar__formulario($post)
  {

    return $this->constructor->select("SELECT id,seccion1,seccion2,seccion3,seccion4 FROM beneficiario_validacion WHERE idCredencial='" . $post["idCredencial"] . "';");
  }

  public function parroquia($idCanton)
  {

    return $this->constructor->select__general("SELECT depParroquia,nombre FROM parroquia WHERE depCanton='$idCanton' ORDER BY nombre ASC;");
  }

  public function canton($idProvincia)
  {

    return $this->constructor->select__general("SELECT depCanton,nombre FROM canton WHERE idProvincia='$idProvincia' ORDER BY nombre ASC;");
  }

  public function provincia()
  {

    return $this->constructor->select__general("SELECT idProvincia,nombre FROM provincia ORDER BY nombre ASC;");
  }

  public function dinardap__ruc($ruc)
  {

    return $this->constructor__dinardap->dinardap__ruc($ruc);
  }

  public function funcionario__comprobar($cedula)
  {

    $consulta = $this->constructor->select__talentoHumano("SELECT b.id_rol FROM ezonshar_mdepsaddb.th_usuario AS a INNER JOIN ezonshar_mdepsaddb.th_usuario_roles AS b ON a.id_usuario = b.id_usuario WHERE a.usuario='$cedula';");

    foreach ($consulta as $valor) {
      $idRol = $valor["id_rol"];
    }


    if (!empty($idRol)) {
      return $idRol;
    } else {
      return 0;
    }
  }

  public function encontrarValidacion($idCredencial)
  {

    $consulta = $this->constructor->select("SELECT id FROM beneficiario_activa_credencial WHERE idCredencial='$idCredencial' AND estado='E';");

    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }


    if (!empty($id)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function encontrarValidacion__activado__idCredencial($idCredencial)
  {

    $consulta = $this->constructor->select("SELECT id FROM beneficiario_activa_credencial WHERE idCredencial='$idCredencial' AND estado='A';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (!empty($id)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function menu($post)
  {

    if (!empty($post["idCredencial"]) && $post["idCredencial"] !== 'null') {

      $array = array();


      $idRolComprobar = $this->funcionario__comprobar($post["cedula"]);


      if (intval($idRolComprobar) !== 0) {

        $idRolUtilizar = $this->arrayRolesFuncionarios[intval($idRolComprobar)];

        $consulta__interfaz = $this->constructor->select("SELECT a.path, a.name, a.text, a.icon FROM interfaz AS a INNER JOIN perfiltransaccion AS b ON a.idInterfaz = b.idInterfaz WHERE a.estado = 'A' AND b.idRol='$idRolUtilizar' GROUP BY a.idInterfaz;");
      } else {


        $consulta = $this->constructor->select__general('SELECT idRol FROM pivote_credencial_rol WHERE idCredencial = :idCredencial;', ['idCredencial' => $post["idCredencial"]]);

        foreach ($consulta as $valor) {
          array_push($array, $valor["idRol"]);
        }

        $array = array_filter($array, function ($value) {
          return !empty($value);
        });

        if (empty($array)) {
          return 0;
        }

        $rolesPlaceholder = implode(',', array_map(function ($role) {
          return ":role" . $role;
        }, $array));


        $params = ['estado' => 'A'];

        foreach ($array as $index => $role) {
          $params['role' . $role] = $role;
        }

        if (in_array(2, $array)) {

          $obtenerCredencial__paraValidar = $this->encontrarValidacion($post["idCredencial"]);
          $obtenerCredencial__validada = $this->encontrarValidacion__activado__idCredencial($post["idCredencial"]);

          if ($obtenerCredencial__validada === 1) {
            $consulta__interfaz = $this->constructor->select__general("SELECT a.path, a.name, a.text, a.icon FROM interfaz AS a INNER JOIN perfiltransaccion AS b ON a.idInterfaz = b.idInterfaz WHERE (a.idInterfaz='2' || a.idInterfaz='9') AND  a.estado = 'A' AND b.idRol IN(2)  GROUP BY a.idInterfaz;");
          } else if ($obtenerCredencial__paraValidar === 1) {
            $consulta__interfaz = $this->constructor->select__general("SELECT a.path, a.name, a.text, a.icon FROM interfaz AS a INNER JOIN perfiltransaccion AS b ON a.idInterfaz = b.idInterfaz WHERE a.estado = 'A' AND b.idRol IN(2) AND a.idInterfaz='8' GROUP BY a.idInterfaz;");
          } else {
            $consulta__interfaz = $this->constructor->select__general("SELECT a.path, a.name, a.text, a.icon FROM interfaz AS a INNER JOIN perfiltransaccion AS b ON a.idInterfaz = b.idInterfaz WHERE a.estado = 'A' AND b.idRol IN(2) AND a.idInterfaz='2' GROUP BY a.idInterfaz;");
          }
        } else {

          $consulta__interfaz = $this->constructor->select__general(
            "SELECT a.path, a.name, a.text, a.icon 
                 FROM interfaz AS a 
                 INNER JOIN perfiltransaccion AS b ON a.idInterfaz = b.idInterfaz 
                 WHERE a.estado = :estado AND b.idRol IN($rolesPlaceholder) GROUP BY a.idInterfaz;",
            $params
          );
        }
      }

      return $consulta__interfaz;
    } else {
      return 0;
    }
  }


  public function salir()
  {

    $this->constructor__auth->logout();

    return 1;
  }

  public function funcionario($usuario, $password)
  {

    $array = array();

    $encriptado = sha1($password);

    $aplicativo__talento__humano = $this->constructor->select__general__talentoHumano('SELECT a.usuario AS cedula,a.nombre AS nombre,a.id_usuario AS idCredencial,b.id_rol FROM ezonshar_mdepsaddb.th_usuario AS a INNER JOIN ezonshar_mdepsaddb.th_usuario_roles AS b ON a.id_usuario = b.id_usuario WHERE a.cedula=:usuario AND a.`password`=:password AND a.estadoUsuario=:estadoUsuario;', ['usuario' => $usuario, 'password' => $encriptado, 'estadoUsuario' => 'A']);

    foreach ($aplicativo__talento__humano as $valor__funcionario) {
      array_push($array, $valor__funcionario["cedula"]);
      array_push($array, $valor__funcionario["nombre"]);
      array_push($array, $valor__funcionario["idCredencial"]);
      array_push($array, $valor__funcionario["id_rol"]);
    }

    return $array;
  }


  public function funcionario__consulta($usuario, $password)
  {

    $array = array();

    $encriptado = sha1($password);

    return $this->constructor->select__talentoHumano("SELECT a.usuario AS cedula,a.nombre AS nombre,a.id_usuario AS idCredencial,b.id_rol FROM ezonshar_mdepsaddb.th_usuario AS a INNER JOIN ezonshar_mdepsaddb.th_usuario_roles AS b ON a.id_usuario = b.id_usuario WHERE a.cedula='$usuario' AND a.password='$encriptado' LIMIT 1;");
  }

  public function funcionario__consulta__inicial($usuario)
  {

    $array = array();

    $aplicativo__talento__humano = $this->constructor->select__general__talentoHumano('SELECT a.cedula AS cedula FROM ezonshar_mdepsaddb.th_usuario AS a INNER JOIN ezonshar_mdepsaddb.th_usuario_roles AS b ON a.id_usuario = b.id_usuario WHERE a.cedula=:usuario AND a.estadoUsuario=:estadoUsuario;', ['usuario' => $usuario, 'estadoUsuario' => 'A']);

    foreach ($aplicativo__talento__humano as $valor) {
      $cedula = $valor["cedula"];
    }

    if (!empty($cedula)) {
      return $cedula;
    } else {
      return 0;
    }
  }


  public function beneficiario__consulta__inicial($usuario)
  {

    $array = array();

    $consulta = $this->constructor->select("SELECT id,cedula, apellidos, fechaNacimiento, nombre, siglas, nombreInstitucion, area, destreza, genero, nacionalidad, idProvincia, provincia, idCanton, canton, idParroquia, parroquia, direccion, telefono, correo, idifi, nombreCorto, tipoCuenta, numeroCuenta, isspol, issfa, iess, area_mdh, puntaje, condicion_pobreza, beneficios_mdh, beneficiario_jovenes_1, cumplimiento, puntaje_num, orden_puntaje, mindedec_29600,idCredencial, (SELECT a1.id FROM beneficiario_cuenta AS a1 WHERE a1.idCredencial=beneficiario.idCredencial) AS idBanco_cuenta, (SELECT a1.tipoCuenta FROM beneficiario_cuenta AS a1 WHERE a1.idCredencial=beneficiario.idCredencial) AS tipoCuenta_banco, (SELECT a1.numeroCuenta FROM beneficiario_cuenta AS a1 WHERE a1.idCredencial=beneficiario.idCredencial) AS numeroCuenta_banco, (SELECT a1.idEntidadBancaria FROM beneficiario_cuenta AS a1 WHERE a1.idCredencial=beneficiario.idCredencial) AS idEntidadBancaria_banco,(SELECT a2.nombre FROM beneficiario_cuenta AS a1 INNER JOIN tipo_cuenta AS a2 ON a2.id=a1.tipoCuenta WHERE a1.idCredencial=beneficiario.idCredencial) AS tipoCuenta_nombre,(SELECT a2.razonSocial FROM beneficiario_cuenta AS a1 INNER JOIN entidades_bancarias AS a2 ON a2.id=a1.idEntidadBancaria WHERE a1.idCredencial=beneficiario.idCredencial) AS cuentaBancaria_nombre FROM beneficiario WHERE cedula='$usuario';");

    foreach ($consulta as $valor) {
      $array["id"] = $valor["id"];
      $array["cedula"] = $valor["cedula"];
      $array["apellidos"] = $valor["apellidos"];
      $array["fechaNacimiento"] = $valor["fechaNacimiento"];
      $array["nombre"] = $valor["nombre"];
      $array["siglas"] = $valor["siglas"];
      $array["nombreInstitucion"] = $valor["nombreInstitucion"];
      $array["area"] = $valor["area"];
      $array["destreza"] = $valor["destreza"];
      $array["genero"] = $valor["genero"];
      $array["nacionalidad"] = $valor["nacionalidad"];
      $array["idProvincia"] = $valor["idProvincia"];
      $array["provincia"] = $valor["provincia"];
      $array["idCanton"] = $valor["idCanton"];
      $array["canton"] = $valor["canton"];
      $array["idParroquia"] = $valor["idParroquia"];
      $array["parroquia"] = $valor["parroquia"];
      $array["direccion"] = $valor["direccion"];
      $array["telefono"] = $valor["telefono"];
      $array["correo"] = $valor["correo"];
      $array["idifi"] = $valor["idifi"];
      $array["nombreCorto"] = $valor["nombreCorto"];
      $array["tipoCuenta"] = $valor["tipoCuenta"];
      $array["numeroCuenta"] = $valor["numeroCuenta"];
      $array["isspol"] = $valor["isspol"];
      $array["issfa"] = $valor["issfa"];
      $array["iess"] = $valor["iess"];
      $array["area_mdh"] = $valor["area_mdh"];
      $array["puntaje"] = $valor["puntaje"];
      $array["condicion_pobreza"] = $valor["condicion_pobreza"];
      $array["beneficios_mdh"] = $valor["beneficios_mdh"];
      $array["beneficiario_jovenes_1"] = $valor["beneficiario_jovenes_1"];
      $array["cumplimiento"] = $valor["cumplimiento"];
      $array["puntaje_num"] = $valor["puntaje_num"];
      $array["orden_puntaje"] = $valor["orden_puntaje"];
      $array["mindedec_29600"] = $valor["mindedec_29600"];
      $array["idCredencial"] = $valor["idCredencial"];

      $array["idBanco_cuenta"] = $valor["idBanco_cuenta"];
      $array["tipoCuenta_banco"] = $valor["tipoCuenta_banco"];
      $array["numeroCuenta_banco"] = $valor["numeroCuenta_banco"];
      $array["idEntidadBancaria_banco"] = $valor["idEntidadBancaria_banco"];
      $array["tipoCuenta_nombre"] = $valor["tipoCuenta_nombre"];
      $array["cuentaBancaria_nombre"] = $valor["cuentaBancaria_nombre"];
    }

    if (count($array) > 0) {
      return $array;
    } else {
      return 0;
    }
  }

  public function existe__credencial($usuario)
  {

    $consulta = $this->constructor->select("SELECT idCredencial FROM credencial WHERE usuario='$usuario';");
    foreach ($consulta as $valor) {
      $idCredencial = $valor["idCredencial"];
    }

    if (!empty($idCredencial)) {
      return 1;
    } else {
      return 0;
    }
  }

  public function enviarCorreo__beneficiario($email, $codigo)
  {

    $bodyMensaje = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>INCENTIVO TRIBUTARIO</title><style type="text/css">body {background:#EEE; padding:30px; font-size:16px;}' . '</style>' . '</head>' . '<div style="font-weight:bold; font-size:10px;">Asunto: Código de validación benficiario:</div><br><br><div style="font-size:10px;">Su código de validación para acceder al aplicativo de ecuatorianos en acción por parte del <span style="font-weight:bold;">Ministerio del deporte</span> es <span style="font-weight:bold;">' . $codigo . '</span></div></div><div font-size:10px;"><span style="font-weight:bold; font-size:10px;">Email: ecuatorianos@deporte.gob.ec</span></div></body></html>';

    $this->constructor->enviarCorreo([$email], $bodyMensaje);
  }

  public function generarCodigoUnico($longitud = 6)
  {
    return str_pad(mt_rand(0, 999999), $longitud, '0', STR_PAD_LEFT);
  }

  public function beneficiarios_integracion($arrayBeneficiario, $usuario)
  {

    $this->constructor->inserta__general("credencial", ['usuario', 'fecha', 'hora', 'estado'], array(
      ':usuario' => $usuario,
      ':fecha' =>  $this->fecha,
      ':hora' =>  $this->hora,
      ':estado' => 'A',
    ));

    $consulta = $this->constructor->select('SELECT MAX(idCredencial) AS maximo FROM credencial;');
    foreach ($consulta as $valor) {
      $maximo = $valor["maximo"];
    }

    $this->constructor->inserta__general("pivote_credencial_rol", ['idCredencial', 'idRol', 'fecha', 'hora'], array(
      ':idCredencial' => $maximo,
      ':idRol' => 2,
      ':fecha' =>  $this->fecha,
      ':hora' =>  $this->hora,
    ));

    $this->constructor->actualizacionConsultaParametros("UPDATE beneficiario SET idCredencial=:idCredencial,fecha=:fecha, hora=:hora WHERE id=:id;", [':idCredencial' => $maximo, ':id' => $arrayBeneficiario["id"], ':fecha' => $this->fecha, ':hora' => $this->hora]);

    $this->constructor->inserta__general("beneficiario_datos_personales", ['cedula', 'fechaNacimiento', 'nombres', 'genero', 'nacionalidad', 'idCredencial'], array(
      ':cedula' => $arrayBeneficiario["cedula"],
      ':fechaNacimiento' => $arrayBeneficiario["fechaNacimiento"],
      ':nombres' => $arrayBeneficiario["nombre"] . " " . $arrayBeneficiario["apellidos"],
      ':genero' => $arrayBeneficiario["genero"],
      ':nacionalidad' => $arrayBeneficiario["nacionalidad"],
      ':idCredencial' => $maximo,
    ));


    $this->constructor->inserta__general("beneficiario_domicilio", ['provincia', 'canton', 'parroquia', 'direccion', 'idCredencial'], array(
      ':provincia' => $arrayBeneficiario["provincia"],
      ':canton' => $arrayBeneficiario["canton"],
      ':parroquia' => $arrayBeneficiario["parroquia"],
      ':direccion' => $arrayBeneficiario["direccion"],
      ':idCredencial' => $maximo,
    ));

    $this->constructor->inserta__general("beneficiario_datoscontacto", ['telefono', 'correo', 'idCredencial'], array(
      ':telefono' => $arrayBeneficiario["telefono"],
      ':correo' => $arrayBeneficiario["correo"],
      ':idCredencial' => $maximo,
    ));

    $consulta__banco = $this->constructor->select("SELECT a2.id AS id_entidad_bancaria
                                                  FROM beneficiario AS a1
                                                  INNER JOIN entidades_bancarias AS a2
                                                  WHERE a1.idCredencial = '$maximo'
                                                  ORDER BY
                                                      (
                                                          (a2.razonSocial COLLATE latin1_general_ci LIKE CONCAT('%', SUBSTRING_INDEX(a1.nombreCorto, ' ', 1) COLLATE latin1_general_ci, '%')) +
                                                          (a2.razonSocial COLLATE latin1_general_ci LIKE CONCAT('%', SUBSTRING_INDEX(SUBSTRING_INDEX(a1.nombreCorto, ' ', 2), ' ', -1) COLLATE latin1_general_ci, '%')) +
                                                          (a2.razonSocial COLLATE latin1_general_ci LIKE CONCAT('%', SUBSTRING_INDEX(SUBSTRING_INDEX(a1.nombreCorto, ' ', 3), ' ', -1) COLLATE latin1_general_ci, '%'))
                                                      ) DESC
                                                  LIMIT 1;");

    foreach ($consulta__banco as $valorBancario) {
      $id_entidad_bancaria = $valorBancario["id_entidad_bancaria"];
    }

    $tipoCuentaAsignada = 0;
    if ($arrayBeneficiario["tipoCuenta"] === "AHOR") {
      $tipoCuentaAsignada = 1;
    } else {
      $tipoCuentaAsignada = 2;
    }

    $this->constructor->inserta__general("beneficiario_cuenta", ['tipoCuenta', 'numeroCuenta', 'idEntidadBancaria', 'idCredencial'], array(
      ':tipoCuenta' => $tipoCuentaAsignada,
      ':numeroCuenta' => $arrayBeneficiario["numeroCuenta"],
      ':idEntidadBancaria' => $id_entidad_bancaria,
      ':idCredencial' => $maximo,
    ));
  }

  public function encontrarValidacion__activado($usuario)
  {

    $consulta = $this->constructor->select("SELECT idCredencial FROM credencial WHERE usuario='$usuario';");
    foreach ($consulta as $valor) {
      $idCredencial = $valor["idCredencial"];
    }

    if (!empty($idCredencial)) {
      $consulta = $this->constructor->select("SELECT id FROM beneficiario_activa_credencial WHERE idCredencial='$idCredencial' AND estado='A';");
      foreach ($consulta as $valor) {
        $id = $valor["id"];
      }

      if (!empty($id)) {
        return 1;
      } else {
        return 0;
      }
    } else {
      return 0;
    }
  }


  public function auth__inicial($post)
  {

    $aplicativo = $this->constructor->select__general('SELECT b.cedula FROM credencial AS a INNER JOIN usuario AS b ON a.idCredencial = b.idCredencial WHERE a.usuario = :usuario AND a.estado= :estado;', ['usuario' => $post["usuario"], 'estado' => 'A']);

    foreach ($aplicativo as $valor) {
      $cedula = $valor["cedula"];
    }

    $cedula__funcionario = $this->funcionario__consulta__inicial($post["usuario"]);
    $arrayBeneficiario = $this->beneficiario__consulta__inicial($post["usuario"]);


    $consultaaNegado = $this->constructor->select('SELECT id FROM beneficiario_anulado WHERE cedula="' . $post["usuario"] . '";');
    foreach ($consultaaNegado as $valorNegado) {
      $valorNegado = $valorNegado["id"];
    }

    $activadoValidacion = $this->encontrarValidacion__activado($post["usuario"]);

    $contrasenaValidar = $this->constructor->select('SELECT contrasena FROM credencial WHERE usuario="' . $post["usuario"] . '";');
    foreach ($contrasenaValidar as $valorContrasena) {
      $contrasenaValidados = $valorContrasena["contrasena"];
    }

    if(!empty($contrasenaValidados)){
      return 1;
    }else if (!empty($valorNegado)) {
      return 200;
    } else if ((!empty($arrayBeneficiario["id"]) && intval($activadoValidacion) === 0)) {


      $existeBeneficiario = $this->existe__credencial($post["usuario"]);
      $codigoGenerado = $this->generarCodigoUnico();


      if (intval($existeBeneficiario) === 0) {
        $this->beneficiarios_integracion($arrayBeneficiario, $post["usuario"]);
      }

      $aplicativo = $this->constructor->select__general('SELECT a.idCredencial FROM credencial AS a WHERE a.usuario = :usuario AND a.estado= :estado;', ['usuario' => $post["usuario"], 'estado' => 'A']);

      foreach ($aplicativo as $valor) {
        $idCredencialBd = $valor["idCredencial"];
      }

      $this->constructor->actualizacionConsultaParametros("UPDATE beneficiarios_codigo SET estado='I' WHERE idCredencial=:idCredencial;", [':idCredencial' => $idCredencialBd]);

      $this->constructor->inserta__general("beneficiarios_codigo", ['codigo', 'estado', 'idCredencial', 'fecha', 'hora'], array(
        ':codigo' => $codigoGenerado,
        ':estado' => 'A',
        ':idCredencial' => $idCredencialBd,
        ':fecha' =>  $this->fecha,
        ':hora' =>  $this->hora,
      ));

      return 2;

    } else if ((!empty($cedula) || intval($activadoValidacion) === 1) && empty($cedula__funcionario) && $post["usuario"] !== "1720433905") {
      return 1;
    } else if (!empty($cedula__funcionario) || $post["usuario"] === "1720433905") {
      return 1;
    } else {

      return 0;
    }
  }


  public function obtener__idCredencial($usuario)
  {

    $consulta = $this->constructor->select("SELECT idCredencial FROM credencial WHERE usuario='$usuario';");
    foreach ($consulta as $valor) {
      $idCredencial = $valor["idCredencial"];
    }

    if (!empty($idCredencial)) {
      return $idCredencial;
    } else {
      return 0;
    }
  }

  public function validar__beneficiario($tabla, $campo, $valor__tomado, $idCredencial, $presedencia)
  {

    if ($campo === "fechaNacimiento" && $presedencia === "mes") {
      $consulta = $this->constructor->select("SELECT $campo AS valor FROM beneficiario WHERE idCredencial='$idCredencial' AND MONTH($campo)=$valor__tomado;");
    } else if ($campo === "fechaNacimiento" && $presedencia === "dia") {
      $consulta = $this->constructor->select("SELECT $campo AS valor FROM beneficiario WHERE idCredencial='$idCredencial' AND DAY($campo)=$valor__tomado;");
    } else {
      $consulta = $this->constructor->select("SELECT $campo AS valor FROM beneficiario WHERE idCredencial='$idCredencial' AND $campo LIKE '%$valor__tomado%';");
    }

    foreach ($consulta as $valor) {
      $valor = $valor["valor"];
    }

    if (empty($valor)) {
      return "No";
    } else {
      return $valor;
    }
  }

  public function validar__cuestionario__enviado($idCredencial)
  {

    $consulta = $this->constructor->select("SELECT id FROM beneficiario_cuestionario_enviado WHERE idCredencial='$idCredencial';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (empty($id)) {
      return 0;
    } else {
      return 1;
    }
  }

  public function validar__activar__credenciales($idCredencial)
  {

    $consulta = $this->constructor->select("SELECT id FROM beneficiario_activa_credencial WHERE idCredencial='$idCredencial';");
    foreach ($consulta as $valor) {
      $id = $valor["id"];
    }

    if (empty($id)) {
      return 0;
    } else {
      return 1;
    }
  }


  public function auth__beneficiario($post)
  {

    $idCredencial = $this->obtener__idCredencial($post["usuario"]);

    $mesNacimiento = $this->validar__beneficiario('beneficiario_datos_personales', 'fechaNacimiento', $post["mesNacimiento"], $idCredencial, 'mes');
    $diaNacimiento = $this->validar__beneficiario('beneficiario_datos_personales', 'fechaNacimiento', $post["diaNacimientoForm"], $idCredencial, 'dia');
    $provincia = $this->validar__beneficiario('beneficiario_domicilio', 'provincia', $post["provincia"], $idCredencial, false);
    $cuestionarioEnviado = $this->validar__cuestionario__enviado($idCredencial);
    $validarCredenciales = $this->validar__activar__credenciales($idCredencial);

    if ($mesNacimiento !== "No" && $diaNacimiento !== "No" && $provincia !== "No") {

      $arrayAsociativo = $this->beneficiario__consulta__inicial($post["usuario"]);

      $jwt = $this->constructor__auth->auth(strtoupper($post["usuario"]), $post["password"]);
      $arrayAsociativo['jwt'] = $jwt;
      $arrayAsociativo['idCredencial'] = $idCredencial;
      $arrayAsociativo['cuestionarioEnviado'] = $cuestionarioEnviado;

      if (intval($cuestionarioEnviado) === 1 && intval($validarCredenciales) === 0) {

        $this->constructor->inserta__general("beneficiario_activa_credencial", ['idCredencial', 'fecha', 'hora', 'estado'], array(
          ':idCredencial' => $idCredencial,
          ':fecha' =>  $this->fecha,
          ':hora' =>  $this->hora,
          ':estado' => 'E',
        ));
      }

      $validarCredenciales__activados = $this->encontrarValidacion($idCredencial);

      if (intval($validarCredenciales__activados) === 1) {
        $arrayAsociativo['ingresarActivo__password'] = 1;
      } else {
        $arrayAsociativo['ingresarActivo__password'] = 0;
      }

      return $arrayAsociativo;
    } else {

      return 0;
    }
  }

  public function auth($post)
  {

    $encriptado = sha1($post["password"]);

    $aplicativo__b = $this->constructor->select__general('SELECT b.cedula, b.nombre, a.idCredencial FROM credencial AS a INNER JOIN beneficiario AS b ON a.idCredencial = b.idCredencial WHERE a.usuario = :usuario AND a.contrasena = :contrasena AND a.estado= :estado;', ['usuario' => $post["usuario"], 'contrasena' => $encriptado, 'estado' => 'A']);

    foreach ($aplicativo__b as $valor__b) {
      $cedula__b = $valor__b["cedula"];
      $nombre__b = $valor__b["nombre"];
      $idCredencial__b = $valor__b["idCredencial"];
    }

    $aplicativo = $this->constructor->select__general('SELECT b.cedula, b.nombre, a.idCredencial FROM credencial AS a INNER JOIN usuario AS b ON a.idCredencial = b.idCredencial WHERE a.usuario = :usuario AND a.contrasena = :contrasena AND a.estado= :estado;', ['usuario' => $post["usuario"], 'contrasena' => $encriptado, 'estado' => 'A']);

    foreach ($aplicativo as $valor) {
      $cedula = $valor["cedula"];
      $nombre = $valor["nombre"];
      $idCredencial = $valor["idCredencial"];
    }

    if ((!empty($cedula__b) && !empty($nombre__b))) {

      $arrayAsociativo = $this->beneficiario__consulta__inicial($post["usuario"]);
      $jwt = $this->constructor__auth->auth(strtoupper($post["usuario"]), $post["password"]);
      $arrayAsociativo['jwt'] = $jwt;
      $arrayAsociativo['idCredencial'] = $idCredencial__b;


      $consulta = $this->constructor->select("SELECT ruta FROM interfaz WHERE idInterfaz='2';");


      foreach ($consulta as $valor) {
        $ruta = $valor["ruta"];
      }

      $arrayAsociativo[0]['ruta'] = $ruta;

      setcookie("idCredencial", $idCredencial__b, time() + 86400, "/", "", isset($_SERVER["HTTPS"]), true);


      return $arrayAsociativo;
    } else if ((!empty($cedula) && !empty($nombre))) {

      $jwt = $this->constructor__auth->auth(strtoupper($post["usuario"]), $post["password"]);
      $aplicativo[0]['jwt'] = $jwt;

      $consulta = $this->constructor->select("SELECT d.ruta FROM credencial AS a INNER JOIN pivote_credencial_rol AS b ON a.idCredencial=b.idCredencial INNER JOIN perfiltransaccion AS c ON c.idRol=b.idRol INNER JOIN interfaz AS d ON d.idInterfaz=c.idInterfaz WHERE a.idCredencial='$idCredencial' GROUP BY a.idCredencial LIMIT 1;");


      foreach ($consulta as $valor) {
        $ruta = $valor["ruta"];
      }


      if (!empty($ruta) && !empty($idCredencial)) {

        $aplicativo[0]['ruta'] = $ruta;

        setcookie("idCredencial", $idCredencial, time() + 86400, "/", "", isset($_SERVER["HTTPS"]), true);

        return $aplicativo;
      } else {

        return 0;
      }
    } else {
      return 0;
    }
  }
}
