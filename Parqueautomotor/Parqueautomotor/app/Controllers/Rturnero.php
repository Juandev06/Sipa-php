<?php namespace App\Controllers;
    use App\Models\LoginModel;
    use App\Models\TurneroModel;
    use App\Models\SalaModel;
    

    class Rturnero extends BaseController{
        
        public function  __construct()
        {
            // debemos crear de nuevo el $session debido a que en los metodos contructor no se puede ingresar a los helpers
            //del basecontroller
            $session = \Config\Services::session();

            if ($session->has('tipo') && $session->get( (('tipo') == "Administrador")||(('tipo') == "Superusuario")||(('tipo') == "Usuario"))) {
                //validamos que el campo exista y el tipo para poder ejecutar nuestro metodo index
                return false;	
            }else{
                //De lo contrario devuelve al Login del Sistema
                header('Location: '.base_url());
            }
            die();
        }
        public function index()
        {
            //Guardamos en la variable datos la session del usuario
            $datos['session'] = $this->session->get();
            $tipo= session('tipo');
            if( ($tipo == "AT1")||($tipo == "AT2"))
            {
                $turnerodb = new TurneroModel();
                $turneros = $turnerodb->findAll();
                //Mostramos la vista menu.php y dentro de ella lo que ahi en la carpeta Admin/Usuario.php
                return view('menu',$datos).view('Turnero/turnero.php',["turneros"=>$turneros,]);

            }else
            {
                //Guardamos en la variable datos la session del usuario
                $datos['session'] = $this->session->get();
                //Mostramos la vista menu.php y dentro de ella lo que ahi en la carpeta Admin/Usuario.php
                return view('menu',$datos).view('Turnero/sala.php',$datos);
            }
                
            
        }
        //Funciones de Registro	
            public function RegistrarTurno()
            {
                // asignamos valores que se van a usar en el metod enviados desde el ajax
                $turno = $this->request->getPostGet('dato1');
                $usuario = $this->request->getPostGet('dato2');
                $hoy = date("d/m/Y");

                //instanciamos la tabla que vamos a usar de la bd.
                $turnero_db = new TurneroModel();
                $sala_db = new SalaModel();

                //Realizamos una condicion para validar los elementos encontrados
                $nregistros = $turnero_db->countAll();
                //Buscamos coincidencias en los datos en la tabla.	
                $turnero_db->like('registro',$nregistros);
                $busquedasala = $sala_db->where('caja',$usuario)->findAll();
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $busqueda = $turnero_db->find();

                if (sizeof($busqueda)>0) 
                {
                    //Creamos una variable la cual va a guardar el turno
                    $siguiente = ($busqueda[0]['turno']) + $turno ;
                    if($siguiente == "101")
                    {
                        $reinicio="1";
                        //Creamos un array con los datos que vamos a almacenar en la base de datos
                        $datos = 
                        [
                            'turno' => $reinicio,
                            'caja' => $usuario,
                            'fecha' => $hoy,
                        ];
                        //se inserta en tabla turnero
                        $turnero_db->insert($datos);//indicamos los valores que vamos a actualizar por medio de un array

                    }
                 else{
                    //Creamos un array con los datos que vamos a almacenar en la base de datos
                    $datos = 
                    [
                        'turno' => $siguiente,
                        'caja' => $usuario,
                        'fecha' => $hoy,
                    ];
                    //se inserta en tabla turnero
                    $turnero_db->insert($datos);//indicamos los valores que vamos a actualizar por medio de un array
                    $datos2=[
                        'turno' => $siguiente,
                    ];
                    //Actualizamos los datos en la tabla.
                    $actsala = ($busquedasala[0]['rsala']);	
                    $sala_db->update($actsala,$datos2);
                    
                    //devolvemos el estado en el front end
                    $resultado['estado']="REGISTRADO";
                    $resultado['estado1']=$busquedasala;
                    // Retornamos los valores al ajax
                    return json_encode($resultado); 
                 }

                    
                } else{
                    $datos = 
                    [
                        'turno' => $turno,
                        'caja' => $usuario,
                        'fecha' => $hoy,
                    ];
                    //se inserta en tabla turnero
                    $turnero_db->insert($datos);
                    $resultado['estado']="REGISTRADO";
                    // Retornamos los valores al ajax
                    return json_encode($resultado);  
                }
                 
            }

            public function RegistrarEstado()
            {
                // asignamos valores que se van a usar en el metod enviados desde el ajax
                $estado = $this->request->getPostGet('dato1');
                $usuario = $this->request->getPostGet('dato2');

                //instanciamos la tabla que vamos a usar de la bd
                $sala_db = new SalaModel();

                //Buscamos el usuario en la Base de Datos
                $busquedasala = $sala_db->where('caja',$usuario)->findAll();

                
                    $datos=[
                        'estado' => $estado,
                    ];
                    //Actualizamos los datos en la tabla.
                    $actsala = ($busquedasala[0]['rsala']);	
                    $sala_db->insert($actsala,$datos);
                    
                    //devolvemos el estado en el front end
                    $resultado['estado']="REGISTRADO";
                    $resultado['estado1']=$busquedasala;
                    $resultado['estado2']=$estado;
                    // Retornamos los valores al ajax
                    return json_encode($resultado); 
                
                 
            }
        //Fin Funciones de Registro	
        // Función que Consulta los Turnos y Estados
            public function ConsultarTurno(){
                $sala_db = new SalaModel();
                $consultarat1 = $sala_db->where('caja','Atención al Cliente 1')->findAll();
                $consultarat2 = $sala_db->where('caja','Atención al Cliente 2')->findAll();
                
                
                $data['turno1'] = ($consultarat1[0]['turno']);
                $data['turno2'] = ($consultarat2[0]['turno']);
                $data['estado1'] = ($consultarat1[0]['estado']);
                $data['estado2'] = ($consultarat2[0]['estado']);
                
                return json_encode($data);
            }
        //Función que Consulta los Turnos y Estados

        //Función que Consulta el ultimo turno para el sonido
            public function SonidoTurno()
            {
                //instanciamos la tabla que vamos a usar de la bd.
                $turnero_db = new TurneroModel();

                //Realizamos una condicion para validar los elementos encontrados
                $nregistros = $turnero_db->countAll();
                //Buscamos coincidencias en los datos en la tabla.	
                $turnero_db->like('registro',$nregistros);
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $busqueda = $turnero_db->find();

                if (sizeof($busqueda)>0) 
                {
                    //Creamos una variable la cual va a guardar el turno
                    $siguiente = ($busqueda[0]['turno']);
                    
                    //devolvemos el estado en el front end
                    $resultado['estado']="Encontrado";
                    $resultado['estado1']=$siguiente;
                    // Retornamos los valores al ajax
                    return json_encode($resultado); 
                } 
                 
            }
        //Fin Función que Consulta el ultimo turno para el sonido
    }