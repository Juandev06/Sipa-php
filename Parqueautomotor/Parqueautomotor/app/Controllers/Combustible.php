<?php namespace App\Controllers;
    use App\Models\LoginModel;
    use App\Models\ConductoresModel;
    use App\Models\VehiculosModel;
    use App\Models\CombustibleModel;

    class Combustible extends BaseController{

        public function  __construct(){
            // debemos crear de nuevo el $session debido a que en los metodos contructor no se puede ingresar a los helpers del basecontroller
            $session = \Config\Services::session();
            //Validamos el tipo de ussurio guardada en la variable session
            if ($session->has('tipo') && $session->get( (('tipo') == "Administrador")||(('tipo') == "Superusuario")||(('tipo') == "Usuario"))) {
                //validamos que el campo exista y el tipo para poder ejecutar nuestro metodo index
                return false;	
            }else{
                //De lo contrario devuelve al Login del Sistema
                header('Location: '.base_url());
            }
            die();
        }
    
        public function index(){
            //Guardamos en la variable datos la session del usuario
            $datos['session'] = $this->session->get();
            //Mostramos la vista menu.php y dentro de ella lo que ahi en la carpeta Admin/Usuario.php
            return view('menu',$datos).view('Administrador/combustible.php',$datos);
        } 
        
        
        //Metodo que registra el Combustible diario de los vehiculos
            public function RegistrarCombustible()
            {
                //Guardo las variables de sesion
                $nombrec=$_SESSION['nombres']." ".$_SESSION['apellidos'];

                //Optenemos el valor del formulario id enviado por el FormData
                $registroplaca = $_POST['registroplaca'];
                $registrotipoc= $_POST['registrotipoc'];
				$registrofechac= $_POST['registrofechac'];
				$registrokm=$_POST['registrokm'];
				$registroprecioc=$_POST['registroprecioc'];
				$registrogalonesc=$_POST['registrogalonesc'];
				$registrototalc=$_POST['registrototalc'];
                $registrofac=$_POST['registrofac'];

                // Creamos la variable hoy que va a guardar la fecha de hoy
                $hoy = date("d/m/Y");
                //Instanciamos la tabla que vamos a usar de la bd.
                $combustible_db = new CombustibleModel();
                //Buscamos coincidencias en los datos en la tabla.	
                $combustible_db->where('factura',$registrofac);
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $retornar = $combustible_db->find();

                //Validamos si existe alguna Cohincidencia en la db
                if (sizeof($retornar)>0) {
                    // Creamos un Array con el valor ENCONTRADO!
                    $resultado['estado']="ENCONTRADO";
                    // Retornamos los valores al ajax
                    echo json_encode($resultado);
                }else{
                     //indicamos los valores que vamos a actualizar por medio de un array
                    $datos=[
                        'placa' => $registroplaca,  
                        'fecha' => $registrofechac, 
                        'tcombustible' => $registrotipoc,
                        'kilometraje' => $registrokm,
                        'precio' => $registroplaca,  
                        'ngalones' => $registrogalonesc,
                        'precio' => $registroprecioc,
                        'factura' => $registrofac, 
                        'fcreacion' => $hoy,
                        'total' => $registrototalc,   
                    ];
                    //Actualizamos los datos en la tabla
                    $combustible_db->insert($datos);
                    // Creamos un Array con el valor ok!
                    $resultado['estado']="REGISTRADO";
                    // Retornamos los valores al ajax
                    echo json_encode($resultado);  

                }  
            } 
        //Fin Metodo Registrar

        //Metodo que Edita la Información del Combustible
            public function EditarCombustible()
            {
                //Optenemos el valor del formulario id enviado por el FormData
                $idcombustible = $_POST['idcombustible'];
                $editarplaca = $_POST['editarplaca'];
                $editartipoc = $_POST['editartipoc'];
                $editarfecha = $_POST['editarfecha'];
                $editarprecioc = $_POST['editarprecioc'];
                $editarkm = $_POST['editarkm'];
                $editarngalones = $_POST['editarngalones'];
                $editartotalc = $_POST['editartotalc'];
                $editarfac = $_POST['editarfac'];
                
                //Guardamos la fecha de modificacion
                $hoy = date("d/m/Y");
                
                //instanciamos la tabla ConductoresModel y VAConductoresModel
                $combustible_db = new CombustibleModel();    
                //indicamos los valores que vamos a actualizar por medio de un array
                $datos=[
                    'idcombustible' => $idcombustible,
                    'placa' => $editarplaca,
                    'fecha' => $editarfecha,
                    'tcombustible' => $editartipoc,
                    'kilometraje' => $editarkm,
                    'precio' => $editarprecioc,
                    'ngalones' => $editarngalones,
                    'total' => $editartotalc,
                    'factura' => $editarfac,
                    'fmodificacion' => $hoy
                ];
                //Actualizamos los datos en la tabla
                $combustible_db->update($idcombustible,$datos);
                //Realizamos una condición para verificar su hubo columnas afectadas	
                if($combustible_db->affectedRows()>0){
                    //Creamos un array con la condicion update
                    $resultado['estado']="EDITADO";
                    //Enviamos la condición por peticion ajax
                    echo json_encode($resultado);
                }else{
                    // Creamos un Array con el valor REGISTRADO!
                    $resultado['estado']="ERROR";
                    // Retornamos los valores al ajax
                    echo json_encode($resultado);
                }    
            } 
        //Fin Metodo Editar

        //Metodo que Lista todo el combustible Registrado en la BD y los muestra en una tabla
            public function ListarCombustible()
            {
                //Traemos la variable del ajax param1.
                $pagina_actual = $this->request->getPostGet('pagina');
                //instanciamos la tabla que vamos a usar de la bd.
                $combustible_db = new CombustibleModel();
                //contamos cuantos registros hay en la tabla
                $nregistros = $combustible_db->countAll();
                intval($nregistros);
                // ponemos el limite de cuantos resultados queremos 
                $nmostrar = 150;
                //Realizamos dicha diferencia para mostrar en el paginador
                $numero_paginas = ceil($nregistros/$nmostrar);
                //Ponemos la variable lista en blanco
                $lista = '';

                if ($pagina_actual > 1) {
                    //si la pagina actual es mayor a 1 hacemos aparecer el boton de anterior
                    $lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:Listarcombustible('.($pagina_actual-1).');">Anterior</a></i>';
                        
                }

                for ($i=1; $i <= $numero_paginas ; $i++) { 
                    //imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
                    if ($i == $pagina_actual) {
                        $lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:Listarcombustible('.$i.');">'.$i.'</a></i>';
                    }else{
                        $lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:Listarcombustible('.$i.');">'.$i.'</a></i>';
                    }
                }

                if ($pagina_actual < $numero_paginas) {
                    $lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:Listarcombustible('.($pagina_actual+1).');">Siguiente</a></i>';
                    //si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
                }

                if ($pagina_actual < 1) {
                    $limite = 0;
                }else{
                    $limite = $nmostrar*($pagina_actual-1);
                }

                //Ordenar por cedula de manera descendente.
                $combustible_db->orderBy('fecha', 'DESC');
                //ralizamos la consulta y mostramos el tamaño total de los registros
                $consulta = $combustible_db->limit($nmostrar,$limite)->find();
                //Evaluamos si existe Información en la bd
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
        //Fin Metodo Listar Combustible

        // Metodo que  consulta todos las placas y los inserta en el select 
            public function ListarPlaca()
            {
                
                $combustible_db = new VehiculosModel();
                $consulta = $combustible_db->find();

                if (sizeof($consulta)>0) {

                    $data['resultado'] = $consulta;
                    $data['estado'] = "OK##ENCONTRADOS";
                    
                    return json_encode($data);
                }else{
                    $data['estado'] = "ERROR##UNDEFINED";
                    return json_encode($data);
                
                }
                
            }
        // Fin Metodo Listar Placa

        //Metodo de Busqueda
            public function ConsultarBuscador()
            {
                //Asignamos valores que se van a usar en el metod enviados desde el ajax
                $dato_buscar = $this->request->getPostGet('buscar');
                $paginaactual=1;
                //Instanciamos la tabla que vamos a usar de la bd.
                $combustible_db = new CombustibleModel();
                //Ordenar por fecha de manera descendente.
                $combustible_db->orderBy('fecha', 'DESC');
                //Buscamos coincidencias en los datos en la tabla.	
                $combustible_db->like('placa',$dato_buscar);
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $retornar = $combustible_db->find();

                //contamos cuantos registros hay en el array
                $nregistros = count($retornar);
                // ponemos el limite de cuantos resultados queremos 
                $nmostrar = 150;
                //Realizamos dicha diferencia para mostrar en el paginador
                $numero_paginas = ceil($nregistros/$nmostrar);
                //Ponemos la variable lista en blanco
                $lista = '';

                

                //Realizamos una condicion para validar los elementos encontrados
                if (sizeof($retornar)>0)
                {
                    unset($retornar['idcombustible']);
                    unset($retornar['placa']);
                    unset($retornar['tcombustible']);
                    unset($retornar['fecha']);
                    unset($retornar['kilometraje']);
                    unset($retornar['precio']);
                    unset($retornar['ngalones']);
                    unset($retornar['total']);
                    unset($retornar['factura']);
                    //Guardaos todos los datos en un array
                    $datos['resultado'] = $retornar;
                    //Guardamos en otro estado la condicion	
                    $datos['estado'] = "##OK##ENCONTRADO";

                    $datos['cuenta'] = $nregistros;
                    //Lo enviamos al formulario por ajax
                    echo json_encode($datos);
                }else{
                    //Creamos un array con el error
                    $datos['estado'] = "##ERROR##ENCONTRADO";
                    //Lo enviamos al formulario por ajax
                    echo json_encode($datos);
                }
            
            }
        //Fin Metodo de Busqueda

        //Metodo que Imprime la Información del Combustible Consultado para Editar
            public function VerCombustible()
            {
                // asignamos valores que se van a usar en el metod enviados desde el ajax
                $iddocumento = $this->request->getPostGet('documento_detalles');
                //instanciamos la tabla que vamos a usar de la bd.
                $combustible_db = new CombustibleModel();
                //Buscamos el id en la Base de Datos
                $resultado = $combustible_db->where('idcombustible',$iddocumento)->findAll();
               //evaluamos si encontramos informacion
               if (sizeof($resultado)>0) 
               {
                //Guardamos la informacion en la variable
                $resultado = $resultado[0];
                $retorno['resultado'] = $resultado;
                $retorno['estado'] = "OK##RESULTADO##";
                //Enviamos la informacion a la pagina
                echo json_encode($retorno);
                }
            }
        //Fin Metodo Consultar

    }