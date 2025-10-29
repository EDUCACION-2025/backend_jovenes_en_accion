<?php


namespace App\Routes\RoutesAdmin;

use App\Presentation\Controllers\ControllersAdmin;
use App\Seguridad\Seguridad;
use HTMLPurifier;
use HTMLPurifier_Config;


class BaseAdministrator
{


   private $repositorio;
   private $constructor;
   private $constructor__seguridad;

   public function __construct()
   {
      $this->constructor = new ControllersAdmin();
      $this->constructor__seguridad = new Seguridad();
   }

   public function observableAxios__terminacionValidacion()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->niveles__existentes__id(4,$_POST["idCredencial"]);
      echo json_encode($jason);
   }


   public function observableAxios__generar__codigo()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->observableAxios__generar__codigo($_POST);
      echo json_encode($jason);
   }

   public function cumplimiento__finalizar()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->cumplimiento__finalizar($_POST);
      echo json_encode($jason);
   }

   public function observableAxios__cargar_capacitacion()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->observableAxios__cargar_capacitacion($_POST);
      echo json_encode($jason);
   }

   public function observableAxios__cargar__edicionCuenta()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->observableAxios__cargar__edicionCuenta($_POST);
      echo json_encode($jason);
   }

   public function observableAxios__cargar_asignacion()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->observableAxios__cargar_asignacion($_POST);
      echo json_encode($jason);
   }

   public function observableAxios__cargar_datos_bancarios()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->observableAxios__cargar_datos_bancarios($_POST);
      echo json_encode($jason);
   }

   public function observableAxios__obtener__tipo__cuenta()
   {
      $jason['mensaje'] = $this->constructor->observableAxios__obtener__tipo__cuenta();
      echo json_encode($jason);
   }

   public function observableAxios__obtener__bancos()
   {
      $jason['mensaje'] = $this->constructor->observableAxios__obtener__bancos();
      echo json_encode($jason);
   }

   public function informacionBeneficiario__excel__no__cumplen()
   {
      ini_set('memory_limit', '550M');
      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      // 🔹 Convertir JSON a arrays PHP
      if (isset($_POST['columns'])) {
         $_POST['columns'] = json_decode($_POST['columns'], true);
      }

      if (isset($_POST['search'])) {
         $_POST['search'] = json_decode($_POST['search'], true);
      }

      // Debug para ver los datos procesados
      file_put_contents('debug_excel.txt', print_r($_POST, true));

      $start  = isset($_POST['start']) ? (int)$_POST['start'] : 0;
      $length = isset($_POST['length']) ? (int)$_POST['length'] : 20;

      // Capturar filtro global
      $search = '';
      if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
         $search = $_POST['search']['value'];
      }

      // Capturar filtros individuales (column[x][search][value])
      $columnFilters = [];
      if (isset($_POST['columns']) && is_array($_POST['columns'])) {
         foreach ($_POST['columns'] as $index => $col) {
            if (!empty($col['search']['value'])) {
               $columnFilters[$index] = $col['search']['value'];
            }
         }
      }

      $resultado = $this->constructor->informacionBeneficiario__pag__no__cumple($start, $length, $search, $columnFilters);

      echo json_encode([
         'informacion'     => $resultado['data'],
         'draw'            => $_POST['draw'] ?? 1,
         'recordsTotal'    => $resultado['total'],
         'recordsFiltered' => $resultado['filtered'],
         'data'            => $resultado['data']
      ]);
   }

   public function informacionBeneficiario__excel()
   {
      ini_set('memory_limit', '550M');
      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      // 🔹 Convertir JSON a arrays PHP
      if (isset($_POST['columns'])) {
         $_POST['columns'] = json_decode($_POST['columns'], true);
      }

      if (isset($_POST['search'])) {
         $_POST['search'] = json_decode($_POST['search'], true);
      }

      // Debug para ver los datos procesados
      file_put_contents('debug_excel.txt', print_r($_POST, true));

      $start  = isset($_POST['start']) ? (int)$_POST['start'] : 0;
      $length = isset($_POST['length']) ? (int)$_POST['length'] : 20;

      // Capturar filtro global
      $search = '';
      if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
         $search = $_POST['search']['value'];
      }

      // Capturar filtros individuales (column[x][search][value])
      $columnFilters = [];
      if (isset($_POST['columns']) && is_array($_POST['columns'])) {
         foreach ($_POST['columns'] as $index => $col) {
            if (!empty($col['search']['value'])) {
               $columnFilters[$index] = $col['search']['value'];
            }
         }
      }

      $resultado = $this->constructor->informacionBeneficiario__pag($start, $length, $search, $columnFilters);

      echo json_encode([
         'informacion'     => $resultado['data'],
         'draw'            => $_POST['draw'] ?? 1,
         'recordsTotal'    => $resultado['total'],
         'recordsFiltered' => $resultado['filtered'],
         'data'            => $resultado['data']
      ]);
   }

   public function informacionBeneficiario__sin()
   {
      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      // Parámetros DataTables
      $start  = isset($_POST['start']) ? (int)$_POST['start'] : 0;
      $length = isset($_POST['length']) ? (int)$_POST['length'] : 20;
      $search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

      // Llamada a método que hace paginación
      $resultado = $this->constructor->informacionBeneficiario__pag($start, $length, $search);

      echo json_encode([
         'draw'            => $_POST['draw'] ?? 1,
         'recordsTotal'    => $resultado['total'],
         'recordsFiltered' => $resultado['filtered'],
         'data'            => $resultado['data']
      ]);
   }

   public function comprobarUsuario__reseteoContrasena()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->comprobarUsuario__reseteoContrasena($_POST);
      echo json_encode($jason);
   }

   public function comprobarUsuario()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->comprobarUsuario($_POST);
      echo json_encode($jason);
   }

   public function obtener__rol__definido()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->obtener__rol__definido($_POST);
      echo json_encode($jason);
   }

   public function parroquia__con()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['parroquia'] = $this->constructor->parroquia__con($idCanton);
      echo json_encode($jason);
   }

   public function actualizar__credenciales__beneficiario()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->actualizar__credenciales__beneficiario($_POST);
      echo json_encode($jason);
   }

   public function provincia__dependencia()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->provincia__dependencia($_POST);
      echo json_encode($jason);
   }

   public function dependencia()
   {

      $jason['informacion'] = $this->constructor->dependencia();
      echo json_encode($jason);
   }

   public function obtenerProvinciaNombres()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['provincia'] = $this->constructor->obtenerProvinciaNombres();
      echo json_encode($jason);
   }


   public function obtener__cantonNombres()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['canton'] = $this->constructor->obtener__cantonNombres($_POST);
      echo json_encode($jason);
   }

   public function obtener__parroquiasNombres()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->obtener__parroquiasNombres($_POST);
      echo json_encode($jason);
   }

   public function obtener__rol__pertenece()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->obtener__rol__pertenece($_POST);
      echo json_encode($jason);
   }

   public function informacionRoles__asignadoRoles()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->informacionRoles__asignadoRoles($_POST);
      echo json_encode($jason);
   }

   public function insertarRoles()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->insertarRoles($_POST);
      echo json_encode($jason);
   }

   public function informacionRoles()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->informacionRoles();
      echo json_encode($jason);
   }

   public function informacionUsuario__beneficiario()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->informacionUsuario__beneficiario($_POST);
      echo json_encode($jason);
   }

   public function informacionUsuario()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->informacionUsuario($_POST);
      echo json_encode($jason);
   }

   public function reporteriaBeneficiarios__no()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);
      echo json_encode($this->constructor->reporteriaBeneficiarios__no());
   }


   public function reporteriaBeneficiarios()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);
      echo json_encode($this->constructor->reporteriaBeneficiarios());
   }

   public function datosCuentaBancaria()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->datosCuentaBancaria($_POST);
      echo json_encode($jason);
   }

   public function obtener__contacto__emergencia()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->obtener__contacto__emergencia($_POST);
      $jason['informacion__2'] = $this->constructor->obtener__contacto__emergencia__nombre($_POST);
      echo json_encode($jason);
   }

   public function ingresar__informacion()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['mensaje'] = $this->constructor->ingresar__informacion($_POST);
      echo json_encode($jason);
   }

   public function comprobar__formulario()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacion'] = $this->constructor->comprobar__formulario($_POST);
      $jason['parroquias'] = $this->constructor->obtener__parroquiasNombres($_POST);
      $jason['direccion'] = $this->constructor->obtener__direccionBeneficiario($_POST);
      echo json_encode($jason);
   }

   public function provincia()
   {

      $jason['provincia'] = $this->constructor->provincia();
      echo json_encode($jason);
   }

   public function canton()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['canton'] = $this->constructor->canton($idProvincia);
      echo json_encode($jason);
   }

   public function parroquia()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['parroquia'] = $this->constructor->parroquia($idCanton);
      echo json_encode($jason);
   }


   public function dinardap__ruc()
   {

      extract($_POST);

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);


      $jason['dinardap__ruc'] = $this->constructor->dinardap__ruc($ruc);
      echo json_encode($jason);
   }

   public function menu()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['menu'] = $this->constructor->menu($_POST);

      echo json_encode($jason);
   }


   public function salir()
   {

      $jason['mensaje'] = $this->constructor->salir();

      echo json_encode($jason);
   }


   public function auth__inicial()
   {

      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacionValidada'] = $this->constructor->auth__inicial($_POST);

      echo json_encode($jason);
   }

   public function auth__beneficiario()
   {


      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacionValidada'] = $this->constructor->auth__beneficiario($_POST);

      echo json_encode($jason);
   }

   public function auth()
   {


      $purifier = $this->constructor__seguridad->purificar();
      $this->constructor__seguridad->purifyFormData($_POST, $purifier);

      $jason['informacionValidada'] = $this->constructor->auth($_POST);

      echo json_encode($jason);
   }


   public function rutas__compuestas()
   {


      $arrayAsociativo = array();

      $nombresFunciones = get_class_methods($this);

      foreach ($nombresFunciones as $valor) {

         if ($valor != "rutas__compuestas") {
            $arrayAsociativo['/servidor/' . $valor] = $valor;
         }
      }

      return $arrayAsociativo;
   }
}
