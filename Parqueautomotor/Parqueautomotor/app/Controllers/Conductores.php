<?php namespace App\Controllers;
    use App\Models\LoginModel;
    use App\Models\ConductoresModel;
    

    class Conductores extends BaseController{
        
        public function  __construct(){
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
        public function index(){
            //Guardamos en la variable datos la session del usuario
            $datos['session'] = $this->session->get();
            //Mostramos la vista menu.php y dentro de ella lo que ahi en la carpeta Admin/Usuario.php
            return view('menu',$datos).view('Administrador/conductores.php',$datos);
        }

            // METODOS DE REGISTRO
                public function Registrarconductor()
                {
                    //Instancio la variable file
                    $file = new \CodeIgniter\Files\File('../public/img/Conductores/Licencia/');
                    $file1 = new \CodeIgniter\Files\File('../public/img/Conductores/Cedula/');
                    //Guardo las variables de sesion
                    $nombrec=$_SESSION['nombres']." ".$_SESSION['apellidos'];
                    //Obtengo el archivo que envie del form
                    $file = $this->request->getFile('seleccionardocumento');
                    $file1 = $this->request->getFile('seleccionardocumento1');
                    //Optenemos el valor del formulario id enviado por el FormData
                    $registronombres = $_POST['registronombres'];
                    $registroapellidos = $_POST['registroapellidos'];
                    $registrocedula = $_POST['registrocedula'];
                    $registrotelefonos = $_POST['registrotelefonos'];
                    $registrofelicencia = $_POST['registrofelicencia'];
                    $registrofvlicencia = $_POST['registrofvlicencia'];
                    $registroestado = $_POST['registroestado'];
                
                    $hoy = date("d/m/Y");
                    //Extraigo la extencion del archivo
                    $ext = $file->getExtension();
                    $ext1 = $file1->getExtension();
                    $nombrelicencia = "licencia".$registrocedula.".".$ext;
                    $nombrecedula = "cedula".$registrocedula.".".$ext1;

                    //Instanciamos la tabla que vamos a usar de la bd.
                    $conductores_db = new ConductoresModel();
                    //Buscamos coincidencias en los datos en la tabla.	
                    $conductores_db->where('cedula',$registrocedula);
                    //Traemos todos los datos encontrados y lo guardamos en la variable
                    $retornar = $conductores_db->find();
                    //Realizamos una condicion para validar los elementos encontrados
                    if (sizeof($retornar)>0) {
                        // Creamos un Array con el valor ENCONTRADO!
                        $resultado['estado']="ENCONTRADO";
                        // Retornamos los valores al ajax
                        echo json_encode($resultado);
                    }else{
                        //Evaluo la extencion del archivo
                        if ( ($ext=="pdf") && ($ext1=="pdf")) 
                        {
                            //Muevo el archivo y le doy nombre
                            $file->move(WRITEPATH.'../public/img/Conductores/Licencia/',$nombrelicencia);
                            $file1->move(WRITEPATH.'../public/img/Conductores/Cedula/',$nombrecedula);
                            //instanciamos la tabla personas
                            $conductores_db = new ConductoresModel();
                                //indicamos los valores que vamos a actualizar por medio de un array
                            $datos=[
                                'nombres' => $registronombres,
                                'apellidos' => $registroapellidos,
                                'imagenlicencia' =>  $nombrelicencia,
                                'imagencedula' =>  $nombrecedula,
                                'telefonos' =>  $registrotelefonos,
                                'felicencia' =>  $registrofelicencia,
                                'fvlicencia' =>  $registrofvlicencia,
                                'cedula' =>  $registrocedula,
                                'usuario'=> $nombrec,
                                'estado'=> $registroestado,
                                'fcreacion' => $hoy
                            ];
                            //Actualizamos los datos en la tabla
                            $conductores_db->insert($datos);
                            // Creamos un Array con el valor REGISTRADO!
                            $resultado['estado']="REGISTRADO";
                            // Retornamos los valores al ajax
                            echo json_encode($resultado);
                    
                        } else{
                            // Creamos un Array con el valor ERROR!
                            $resultado['estado'] = "ERROR";
                            // Retornamos los valores al ajax
                            echo json_encode($resultado);
                        } 
                    }


                    
                }
                public function EditarConductor()
                {
                    //Instancio la variable file
                    $file = new \CodeIgniter\Files\File('../public/img/Conductores/Licencia');
                    $file1 = new \CodeIgniter\Files\File('../public/img/Conductores/Cedula');
                    //Guardo las variables de sesion
                    $nombrec=$_SESSION['nombres']." ".$_SESSION['apellidos'];
                    //Obtengo el archivo que envie del form
                    $file = $this->request->getFile('seleccionardocumentos');
                    $file1 = $this->request->getFile('seleccionardocumentos1');
                    //Optenemos el valor del formulario id enviado por el FormData
                    $id = $_POST['idconductores'];
                    $editarnombres = $_POST['editarnombres'];
                    $editarapellidos = $_POST['editarapellidos'];
                    $editarcedula = $_POST['editarcedula'];
                    $editartelefonos = $_POST['editartelefonos'];
                    $editarfelicencia = $_POST['editarfelicencia'];
                    $editarfvlicencia = $_POST['editarfvlicencia'];
                    $editarestado = $_POST['editarestado'];
                    //Guardamos la fecha de modificacion
                    $hoy = date("d/m/Y");
                    //Extraigo la extencion del archivo
                    $ext = $file->getExtension();
                    $ext1 = $file1->getExtension();
                    
                    //Renombro el Archivo
                    $nombrelicencia="licencia".$editarcedula.".".$ext;
                    $nombrecedula="cedula".$editarcedula.".".$ext1;
                    //Evaluo la extencion del archivo
                    if ($ext==""&&$ext1=="")
                    {
                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                        $conductores_db = new ConductoresModel();    
                        //indicamos los valores que vamos a actualizar por medio de un array
                        $datos=[
                            'nombres' => $editarnombres,
                            'apellidos' => $editarapellidos,
                            'usuarioedita'=> $nombrec,
                            'cedula'=> $editarcedula,
                            'telefonos'=> $editartelefonos,
                            'felicencia'=> $editarfelicencia,
                            'fvlicencia'=> $editarfvlicencia,
                            'estado'=> $editarestado,
                            'fmodificacion' => $hoy
                        ];
                        //Actualizamos los datos en la tabla
                        $conductores_db->update($id,$datos);
                        // Creamos un Array con el valor REGISTRADO!
                        $resultado['estado']="EDITADO";
                        // Retornamos los valores al ajax
                        echo json_encode($resultado);
                    
                    } else
                    {
                        if (($ext=="pdf")&&($ext1=="")) 
                        {
                            //Eliminamos el archivo que existe de la variable $foto
                            unlink('../public/img/Conductores/Licencia/'.$nombrelicencia);
                            //Muevo el archivo y le doy nombre
                            $file->move(WRITEPATH.'../public/img/Conductores/Licencia/',  $nombrelicencia);
                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                            $conductores_db = new ConductoresModel();
                            
                            //indicamos los valores que vamos a actualizar por medio de un array
                            $datos=[
                                'nombres' => $editarnombres,
                                'apellidos' => $editarapellidos,
                                'usuarioedita'=> $nombrec,
                                'cedula'=> $editarcedula,
                                'telefonos'=> $editartelefonos,
                                'felicencia'=> $editarfelicencia,
                                'fvlicencia'=> $editarfvlicencia,
                                'estado'=> $editarestado,
                                'imagenlicencia'=> $nombrelicencia,
                                'fmodificacion' => $hoy
                            ];
                            //Actualizamos los datos en la tabla
                            $conductores_db->update($id,$datos);   
                            // Creamos un Array con el valor ok!
                            $resultado['estado'] ="EDITADO";
                            // Retornamos los valores al ajax
                            echo json_encode($resultado);
                        } else
                        {
                            if (($ext=="")&&($ext1=="pdf")) 
                            {
                                //Eliminamos el archivo que existe de la variable $foto
                                unlink('../public/img/Conductores/Cedula/'.$nombrecedula);
                                //Muevo el archivo y le doy nombre
                                $file1->move(WRITEPATH.'../public/img/Conductores/Cedula/',$nombrecedula);
                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                $conductores_db = new ConductoresModel();
                                
                                //indicamos los valores que vamos a actualizar por medio de un array
                                $datos=[
                                    'nombres' => $editarnombres,
                                    'apellidos' => $editarapellidos,
                                    'usuarioedita'=> $nombrec,
                                    'cedula'=> $editarcedula,
                                    'telefonos'=> $editartelefonos,
                                    'felicencia'=> $editarfelicencia,
                                    'fvlicencia'=> $editarfvlicencia,
                                    'estado'=> $editarestado,
                                    'imagencedula' =>  $nombrecedula,
                                    'fmodificacion' => $hoy
                                ];
                                //Actualizamos los datos en la tabla
                                $conductores_db->update($id,$datos);   
                                // Creamos un Array con el valor editado!
                                $resultado['estado'] ="EDITADO";
                                // Retornamos los valores al ajax
                                echo json_encode($resultado);
                            }else{
                                if (($ext=="pdf")&&($ext1=="pdf")) 
                                {
                                    //Eliminamos el archivo que existe de la variable $foto
                                    unlink('../public/img/Conductores/Licencia/'.$nombrelicencia);
                                    unlink('../public/img/Conductores/Cedula/'.$nombrecedula);
                                    //Muevo el archivo y le doy nombre
                                    $file->move(WRITEPATH.'../public/img/Conductores/Licencia/',$nombrelicencia);
                                    $file1->move(WRITEPATH.'../public/img/Conductores/Cedula/',$nombrecedula);
                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                    $conductores_db = new ConductoresModel();
                                    
                                    //indicamos los valores que vamos a actualizar por medio de un array
                                    $datos=[
                                        'nombres' => $editarnombres,
                                        'apellidos' => $editarapellidos,
                                        'usuarioedita'=> $nombrec,
                                        'cedula'=> $editarcedula,
                                        'telefonos'=> $editartelefonos,
                                        'felicencia'=> $editarfelicencia,
                                        'fvlicencia'=> $editarfvlicencia,
                                        'estado'=> $editarestado,
                                        'imagenlicencia' =>  $nombrelicencia,
                                        'imagencedula' =>  $nombrecedula,
                                        'fmodificacion' => $hoy
                                    ];
                                    //Actualizamos los datos en la tabla
                                    $conductores_db->update($id,$datos);   
                                    // Creamos un Array con el valor editado!
                                    $resultado['estado'] ="EDITADO";
                                    // Retornamos los valores al ajax
                                    echo json_encode($resultado);
                                }else{
                                    // Creamos un Array con el valor ERROR!
                                    $resultado['estado'] = "ERROR";
                                    // Retornamos los valores al ajax
                                    echo json_encode($resultado);
                                }
                            }
                        
                        }  
                    }
                }        
            // FIN METODOS DE REGISTRO
            
            // METODOS DE CONSULTA	
                // metodo que  consulta todos los documentos de manuales  y los inserta en la tabla de la pagina M.php
                    public function ConsultarConductores()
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
                            $lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:ConsultarConductores('.($pagina_actual-1).');">Anterior</a></i>';
                            
                        }
                        for ($i=1; $i <= $numero_paginas ; $i++) { 
                            //imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
                            if ($i == $pagina_actual) {
                                $lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:ConsultarConductores('.$i.');">'.$i.'</a></i>';
                            }else{
                                $lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:ConsultarConductores('.$i.');">'.$i.'</a></i>';

                            }
                        }
                        if ($pagina_actual < $numero_paginas) {
                            $lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:ConsultarConductores('.($pagina_actual+1).');">Siguiente</a></i>';
                            //si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
                        }

                        if ($pagina_actual < 1) {
                            $limite = 0;
                        }else{
                            $limite = $nmostrar*($pagina_actual-1);
                        }
                        //Ordenar por cedula de manera descendente.
                        $conductores_db->orderBy('idconductores');
                        //ealizamos la consulta y mostramos el tamaño total de los registros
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
                // Metodo que consulta el Documento que se envie por POST para editar
                    public function ConsultarDoc()
                    {
                        // asignamos valores que se van a usar en el metod enviados desde el ajax
                        $iddocumento = $this->request->getPostGet('documento_detalles');
                        //instanciamos la tabla que vamos a usar de la bd.
                        $conductores_db = new ConductoresModel();
                        //$persona_db->select('personas.*');
                        $resultado = $conductores_db->where('idconductores',$iddocumento)->findAll();
                        //evaluamos si encontramos informacion
                        if (sizeof($resultado)>0) {
                            //Guardamos la informacion en la variable
                            $resultado = $resultado[0];
                            $retorno['resultado'] = $resultado;
                            $retorno['estado'] = "OK##RESULTADO##";
                            //Enviamos la informacion a la pagina
                            echo json_encode($retorno);
                        }

                    }
            // FIN METODOS DE CONSULTA	
            
            // METODO DE BUSQUEDA
                public function ConsultarBuscador()
                {
                    //Asignamos valores que se van a usar en el metod enviados desde el ajax
                    $dato_buscar = $this->request->getPostGet('buscar');
                    //Instanciamos la tabla que vamos a usar de la bd.
                    $conductores_db = new ConductoresModel();
                    //Buscamos coincidencias en los datos en la tabla.	
                    $conductores_db->like('cedula',$dato_buscar);
                    //Traemos todos los datos encontrados y lo guardamos en la variable
                    $retornar = $conductores_db->find();
                    //Realizamos una condicion para validar los elementos encontrados
                    if (sizeof($retornar)>0) {
                        unset($retornar['idconductores']);
                        unset($retornar['apellidos']);
                        unset($retornar['nombres']);
                        unset($retornar['usuario']);
                        unset($retornar['fmodificacion']);
                        unset($retornar['cedula']);
                        unset($retornar['telefonos']);
                        unset($retornar['felicencia']);
                        unset($retornar['fvlicencia']);
                        unset($retornar['estado']);
                        unset($retornar['imagenlicencia']);
                        unset($retornar['imagencedula']);
                        //Guardaos todos los datos en un array
                        $datos['resultado'] = $retornar;
                        //Guardamos en otro estado la condicion	
                        $datos['estado'] = "##OK##ENCONTRADO";
                        //Lo enviamos al formulario por ajax
                        echo json_encode($datos);
                    }else{
                        //Creamos un array con el error
                        $datos['estado'] = "##ERROR##ENCONTRADO";
                        //Lo enviamos al formulario por ajax
                        echo json_encode($datos);
                    }
                
                }
                public function verDoc()
                {
                    // asignamos valores que se van a usar en el metod enviados desde el ajax
                    $iddocumento = $this->request->getPostGet('documento_detalles');
                    //instanciamos la tabla que vamos a usar de la bd.
                    $conductores_db = new ConductoresModel();
                    //$persona_db->select('personas.*');
                    $resultado = $conductores_db->where('idconductores',$iddocumento)->findAll();
                    //evaluamos si encontramos informacion
                    if (sizeof($resultado)>0) {
                    //Guardamos la informacion en la variable
                    $resultado = $resultado[0];
                    $retorno['resultado'] = $resultado;
                    $retorno['estado'] = "OK##RESULTADO##";
                    //Enviamos la informacion a la pagina
                    echo json_encode($retorno);
                    }
                
                }
            // FIN METODOS DE BUSQUEDA	
        
        
        
    }