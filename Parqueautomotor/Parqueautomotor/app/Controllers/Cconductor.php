<?php namespace App\Controllers;
    use App\Models\LoginModel;
    use App\Models\ConductoresModel;
    use App\Models\VehiculosModel;
    use App\Models\CombustibleModel;
    use App\Models\CconductorModel;

    class Cconductor extends BaseController{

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
            return view('menu',$datos).view('Administrador/cconductor.php',$datos);
        } 

        //Metodo que Edita la Información del Combustible
            public function AsignarConductor()
            {
                //Optenemos el valor del formulario id enviado por el FormData
                $idconductor = $_POST['id'];
                $registroplacaconductores =  $_POST['registroplacaconductores'];
                $registroconductor =  $_POST['registroconductor'];               
                
                //Guardamos la fecha de modificacion
                $hoy = date("d/m/Y");
                
                //instanciamos la tabla ConductoresModel y CconductorModel
                $vehiculos_db = new VehiculosModel();   
                $conductor_db = new CconductorModel();    
                //indicamos los valores que vamos a actualizar por medio de un array
                $datos=[
                    'idconductor' => $registroconductor,
                    'fcreacion' => $hoy
                ];
                $datos2=[
                    'placa'=> $registroplacaconductores,
                    'conductor'=> $registroconductor,
                    'fecha' => $hoy,   
                ];

                //Actualizamos los datos en la tabla
                $vehiculos_db->update($idconductor,$datos);
                //$conductor_db->insert($datos2);
                //Realizamos una condición para verificar su hubo columnas afectadas	
                if( ($vehiculos_db->affectedRows()>0)){
                    //Inserto los datos en la tabla conductor
                    $conductor_db->insert($datos2);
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
                    $lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:Listarvehiculos('.($pagina_actual-1).');">Anterior</a></i>';
                        
                }

                for ($i=1; $i <= $numero_paginas ; $i++) { 
                    //imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
                    if ($i == $pagina_actual) {
                        $lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:Listarvehiculos('.$i.');">'.$i.'</a></i>';
                    }else{
                        $lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:Listarvehiculos('.$i.');">'.$i.'</a></i>';
                    }
                }

                if ($pagina_actual < $numero_paginas) {
                    $lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:Listarvehiculos('.($pagina_actual+1).');">Siguiente</a></i>';
                    //si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
                }

                if ($pagina_actual < 1) {
                    $limite = 0;
                }else{
                    $limite = $nmostrar*($pagina_actual-1);
                }

                //Ordenar por cedula de manera descendente.
                $vehiculos_db->orderBy('id', 'ASC');
                //ralizamos la consulta y mostramos el tamaño total de los registros
                $consulta = $vehiculos_db->limit($nmostrar,$limite)->find();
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

        //Metodo de Busqueda
            public function ConsultarBuscador()
            {
                //Asignamos valores que se van a usar en el metod enviados desde el ajax
                $dato_buscar = $this->request->getPostGet('buscar');
                $paginaactual=1;
                //Instanciamos la tabla que vamos a usar de la bd.
                $vehiculos_db = new VehiculosModel();
                //Buscamos coincidencias en los datos en la tabla.	
                $vehiculos_db->like('placa',$dato_buscar);
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $retornar = $vehiculos_db->find();

                //contamos cuantos registros hay en el array
                $nregistros = count($retornar);
                // ponemos el limite de cuantos resultados queremos 
                $nmostrar = 10;
                //Realizamos dicha diferencia para mostrar en el paginador
                $numero_paginas = ceil($nregistros/$nmostrar);
                //Ponemos la variable lista en blanco
                $lista = '';

                

                //Realizamos una condicion para validar los elementos encontrados
                if (sizeof($retornar)>0)
                {
                    unset($retornar['id']);
                    unset($retornar['placa']);
                    unset($retornar['clase']);
                    unset($retornar['fcreacion']);
                    unset($retornar['idconductor']);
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
            public function VerConductor()
            {
                // asignamos valores que se van a usar en el metod enviados desde el ajax
                $iddocumento = $this->request->getPostGet('documento_detalles');
                //instanciamos la tabla que vamos a usar de la bd.
                $vehiculos_db = new VehiculosModel();
                $conductores_db = new ConductoresModel();

                //Buscamos el id en la Base de Datos
                $resultado = $vehiculos_db->where('id',$iddocumento)->findAll();
                //Buscamos todos los conductores en la Base de Datos
                $conductores = $conductores_db->find();

               //evaluamos si encontramos informacion
               if (sizeof($resultado)>0) 
               {
                //Guardamos la informacion en la variable
                $resultado = $resultado[0];
                $retorno['resultado'] = $resultado;
                $retorno['resultado2'] = $conductores;
                $retorno['estado'] = "OK##RESULTADO##";
                //Enviamos la informacion a la pagina
                echo json_encode($retorno);
                }else{
                    $retorno['resultado'] =  $resultado;
                    $retorno['estado'] = "Error";
                    echo json_encode($retorno);

                }
            }
        //Fin Metodo Consultar

    }