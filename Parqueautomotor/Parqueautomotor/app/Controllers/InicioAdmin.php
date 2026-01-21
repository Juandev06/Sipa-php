<?php namespace App\Controllers;
use App\Models\LoginModel;
use App\Models\ConductoresModel;
use App\Models\VehiculosModel;



class InicioAdmin extends BaseController{

	public function  __construct(){
		// debemos crear de nuevo el $session debido a que en los metodos contructor no se puede ingresar a los helpers
		//del basecontroller
		$session = \Config\Services::session();

		if ($session->has('tipo') && $session->get( (('tipo') == "Administrador"))) {
			return false;	
			//validamos que el campo exista y el tipo para poder ejecutar nuestro metodo index
		}else{
			header('Location: '.base_url());
		}
		die();
	}

	public function index(){
		$datos['session'] = $this->session->get();
		return view('../Views/menu.php',$datos).view('../Views/Administrador/Inicio.php',$datos);
	}
	//--------------------------------------------------------------------
	// Función que cuenta los conductores activos y en vacaciones
		public function Contadores(){
			$conductores =  new ConductoresModel();
			$consultarconductores_activos = $conductores->where(['estado'=>'activo'])->countAllResults();
			$consultaconductores_vacaciones = $conductores->where(['estado'=>'vacaciones'])->countAllResults();
			
			$vehiculos =  new VehiculosModel();
			$consultarvehiculos_activos = $vehiculos->where(['estado'=>'Activo'])->countAllResults();
			$consultarvehiculos_mantenimiento = $vehiculos->where(['estado'=>'Mantenimiento'])->countAllResults();
			
			$data['conductorA'] = $consultarconductores_activos;
			$data['conductorV'] = $consultaconductores_vacaciones;
			$data['vehiculoA'] = $consultarvehiculos_activos;
			$data['vehiculoM'] = $consultarvehiculos_mantenimiento;

			return json_encode($data);
		}
	// Fin Función que cuenta los conductores activos y en vacaciones

	// metodo que  consulta todos los Conductores y los inserta en la tabla 
		public function ListarConductores()
		{
			//Traemos la variable del ajax param1.
			$pagina_actual = $this->request->getPostGet('pagina');
			//instanciamos la tabla que vamos a usar de la bd.
			$conductores_db = new ConductoresModel();
			//contamos cuantos registros hay en la tabla
			$nregistros = $conductores_db->countAll();
			intval($nregistros);
			// ponemos el limite de cuantos resultados queremos 
			$nmostrar = 10;
			//Realizamos dicha diferencia para mostrar en el paginador
			$numero_paginas = ceil($nregistros/$nmostrar);
			//Ponemos la variable lista en blanco
			$lista = '';

			if ($pagina_actual > 1) {
				//si la pagina actual es mayor a 1 hacemos aparecer el boton de anterior
				$lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:Listardatosconductores('.($pagina_actual-1).');">Anterior</a></i>';	
			}
			for ($i=1; $i <= $numero_paginas ; $i++) { 
				//imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
				if ($i == $pagina_actual) {
					$lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:Listardatosconductores('.$i.');">'.$i.'</a></i>';
				}else{
					$lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:Listardatosconductores('.$i.');">'.$i.'</a></i>';
				}
			}
			if ($pagina_actual < $numero_paginas) {
				$lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:Listardatosconductores('.($pagina_actual+1).');">Siguiente</a></i>';
				//si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
			}

			if ($pagina_actual < 1) {
				$limite = 0;
			}else{
				$limite = $nmostrar*($pagina_actual-1);
			}
			//Ordenar por id de manera descendente.
			$conductores_db->orderBy('idconductores');
			//Realizamos la consulta y mostramos el tamaño total de los registros
			$consulta = $conductores_db->limit($nmostrar,$limite)->find();
			if (sizeof($consulta)>0) {

				$data['resultado'] = $consulta;
				$data['paginador'] = $lista;
				$data['limite'] = $limite;
				$data['estado'] = "OK##ENCONTRADOS";
				
				return json_encode($data);
			}else{
				$data['estado'] = "ERROR##UNDEFINED";
				return json_encode($data);
			
			}
		}
	// Fin metodo que  consulta todos los Conductores y los inserta en la tabla 

	// metodo que  consulta todos los Vehiculos y los inserta en la tabla 
	public function ListarVehiculos()
	{
		//Traemos la variable del ajax param1.
		$pagina_actual = $this->request->getPostGet('pagina');
		//instanciamos la tabla que vamos a usar de la bd.
		$vehiculos_db = new VehiculosModel();
		//contamos cuantos registros hay en la tabla
		$nregistros = $vehiculos_db->countAll();
		intval($nregistros);
		// ponemos el limite de cuantos resultados queremos 
		$nmostrar = 10;
		//Realizamos dicha diferencia para mostrar en el paginador
		$numero_paginas = ceil($nregistros/$nmostrar);
		//Ponemos la variable lista en blanco
		$lista = '';

		if ($pagina_actual > 1) {
			//si la pagina actual es mayor a 1 hacemos aparecer el boton de anterior
			$lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:Listardatosvehiculos('.($pagina_actual-1).');">Anterior</a></i>';	
		}
		for ($i=1; $i <= $numero_paginas ; $i++) { 
			//imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
			if ($i == $pagina_actual) {
				$lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:Listardatosvehiculos('.$i.');">'.$i.'</a></i>';
			}else{
				$lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:Listardatosvehiculos('.$i.');">'.$i.'</a></i>';
			}
		}
		if ($pagina_actual < $numero_paginas) {
			$lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:Listardatosvehiculos('.($pagina_actual+1).');">Siguiente</a></i>';
			//si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
		}

		if ($pagina_actual < 1) {
			$limite = 0;
		}else{
			$limite = $nmostrar*($pagina_actual-1);
		}
		//Ordenar por id de manera descendente.
		$vehiculos_db->orderBy('id');
		//Realizamos la consulta y mostramos el tamaño total de los registros
		$consulta = $vehiculos_db->limit($nmostrar,$limite)->find();
		if (sizeof($consulta)>0) {

			$data['resultado2'] = $consulta;
			$data['paginador2'] = $lista;
			$data['limite2'] = $limite;
			$data['estado2'] = "OK##ENCONTRADOS";
			
			return json_encode($data);
		}else{
			$data['estado2'] = "ERROR##UNDEFINED";
			return json_encode($data);
		
		}
	}
// Fin metodo que  consulta todos los Conductores y los inserta en la tabla 
	
}

