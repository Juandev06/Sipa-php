<?php namespace App\Controllers;

use App\Models\LoginModel;

    class Usuarios extends BaseController{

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
            return view('menu',$datos).view('Administrador/usuarios.php',$datos);
        } 
        
        //--------------------------------------------------METODOS DE CONSULTA--------------------------------------------------------------------------	
        // metodo que  consulta todos los usuarios y los inserta en la tabla de la pagina usuarios.php
        public function ConsultarUsuarios(){
            //Traemos la variable del ajax param1.
            $pagina_actual = $this->request->getPostGet('pagina');
            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //contamos cuantos registros hay en la tabla
            $nregistros = $usuarios_db->countAll();
            intval($nregistros);
            // ponemos el limite de cuantos resultados queremos 
            $nmostrar = 10;
            //Realizamos dicha diferencia para mostrar en el paginador
            $numero_paginas = ceil($nregistros/$nmostrar);
            //Ponemos la variable lista en blanco
            $lista = '';

            if ($pagina_actual > 1) {
                //si la pagina actual es mayor a 1 hacemos aparecer el boton de anterior
                $lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:ConsultarDatosUsuarios('.($pagina_actual-1).');">Anterior</a></i>';
                
            }
            for ($i=1; $i <= $numero_paginas ; $i++) { 
                //imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
                if ($i == $pagina_actual) {
                    $lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:ConsultarDatosUsuarios('.$i.');">'.$i.'</a></i>';
                }else{
                    $lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:ConsultarDatosUsuarios('.$i.');">'.$i.'</a></i>';

                }
            }
            if ($pagina_actual < $numero_paginas) {
                $lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:ConsultarDatosUsuarios('.($pagina_actual+1).');">Siguiente</a></i>';
                //si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
            }

            if ($pagina_actual < 1) {
                $limite = 0;
            }else{
                $limite = $nmostrar*($pagina_actual-1);
            }
            //Ordenar por cedula de manera descendente.
            $usuarios_db->orderBy('cedula','DESC');
            //ealizamos la consulta y mostramos el tamaño total de los registros
            $consulta = $usuarios_db->limit($nmostrar,$limite)->find();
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
        // Metodo que consulta el Vehiculo que se envie por POST para editar
        public function ConsultarUsu(){
            // asignamos valores que se van a usar en el metod enviados desde el ajax
            $usuarioscedula = $this->request->getPostGet('usuarios_detalles');
            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //$persona_db->select('personas.*');
            $resultado = $usuarios_db->where('cedula',$usuarioscedula)->findAll();
            
            
            if (sizeof($resultado)>0) {
                $resultado = $resultado[0];
                $retorno['resultado'] = $resultado;
                $retorno['estado'] = "OK##RESULTADO##";
                echo json_encode($retorno);
            }

        }

        //--------------------------------------------------METODOS DE REGISTRO--------------------------------------------------------------------------	
        public function RegistrarUsuarios(){
            // asignamos valores que se van a usar en el metod enviados desde el ajax
            $nombres = $this->request->getPostGet('dato1');
            $apellidos = $this->request->getPostGet('dato2');
            $cedula = $this->request->getPostGet('dato3');
            $password = $this->request->getPostGet('dato4');		
            $telefonos = $this->request->getPostGet('dato5');	
            $email = $this->request->getPostGet('dato6');	
            $departamento = $this->request->getPostGet('dato7');	
            $cargo = $this->request->getPostGet('dato8');
            $tipo = $this->request->getPostGet('dato9');
            $estado = $this->request->getPostGet('dato10');
            $permisos = "No tiene Permisos";
            $passwordh=password_hash($password,PASSWORD_DEFAULT);
            $imagen ="default.png";

            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();

            $usuarios_db ->where('cedula', $cedula);
            //Traemos todos los datos encontrados y lo guardamos en la variable
            $retornar = $usuarios_db->find();  
            
            if (sizeof($retornar)>0) {
                // Creamos un Array con el valor ENCONTRADO!
                $resultado['estado']="ENCONTRADO";
                // Retornamos los valores al ajax
                echo json_encode($resultado);
            }else{
                // creamos el arreglo para insertar a tabla personas
                $datos = 
                [
                    'nombres' => $nombres,
                    'apellidos' => $apellidos,
                    'cedula' => $cedula,
                    'password' => $passwordh,
                    'telefonos' =>$telefonos,
                    'email' =>$email,
                    'departamento' =>$departamento,
                    'cargo' =>$cargo,
                    'tipo' =>$tipo,
                    'permisos' => $permisos,
                    'estado' => $estado,
                    'imagen' => $imagen

                ];
                
                // se inserta en tabla personas
                $usuarios_db->insert($datos);
                // Creamos un Array con el valor ok!
                $resultado['estado']="REGISTRADO";
                // Retornamos los valores al ajax
                return json_encode($resultado);  
            }
            
            
            //var_dump("Hola");
            //print_r("Hola");
            //die();
            
        }
        //--------------------------------------------------FIN METODOS DE REGISTRO--------------------------------------------------------------------------	
        //---------------------------------------------------METODO DE BUSQUEDA----------------------------------------------------------------------
        public function ConsultarBuscador()
        {
            //Asignamos valores que se van a usar en el metod enviados desde el ajax
            $dato_buscar = $this->request->getPostGet('buscar');
            //Instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //Buscamos coincidencias en los datos en la tabla.	
            $usuarios_db->like('cedula',$dato_buscar);
            //Traemos todos los datos encontrados y lo guardamos en la variable
            $retornar = $usuarios_db->find();
            //Realizamos una condicion para validar los elementos encontrados
            if (sizeof($retornar)>0) {
                unset($retornar['cedula']);
                unset($retornar['nombres']);
                unset($retornar['apellidos']);
                unset($retornar['telefonos']);
                unset($retornar['email']);
                unset($retornar['departamento']);
                unset($retornar['cargo']);
                unset($retornar['estado']);
                unset($retornar['tipo']);
                unset($retornar['permisos']);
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
        //-----------------------------ACTUALIZAR DATOS USUARIOS---------------------------------------
        public function ActualizarDatos(){
            // asignamos valores que se van a usar en el metodo enviados desde el ajax
            $editarid = $this->request->getPostGet('dato1');
            $editarnombres = $this->request->getPostGet('dato2');
            $editarapellidos = $this->request->getPostGet('dato3');	
            $editarcedula = $this->request->getPostGet('dato4');
            $editartelefonos = 	$this->request->getPostGet('dato5');
            $editaremail = 	$this->request->getPostGet('dato6');	
            $editardepartamento = 	$this->request->getPostGet('dato7');
            $editarcargo = 	$this->request->getPostGet('dato8');
            $editarestado = 	$this->request->getPostGet('dato9');
            $editartipo = 	$this->request->getPostGet('dato10');
            $editarpassword = 	$this->request->getPostGet('dato11');
            $permisos = 	$this->request->getPostGet('dato12');
            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //Contamos la cantidad de caracteres que tiene la variable
            $caract=strlen($editarpassword);
            
            if($caract > 20)
            {   
                //indicamos los valores que vamos a actualizar por medio de un array
                $datos=[
                    'nombres' => $editarnombres,
                    'apellidos' => $editarapellidos,
                    'cedula' => $editarcedula,
                    'telefonos' => $editartelefonos,
                    'email' => $editaremail,
                    'departamento' => $editardepartamento,
                    'cargo' => $editarcargo,
                    'estado' => $editarestado,
                    'tipo' => $editartipo,
                    'permisos' => $permisos,
                ];
                //Actualizamos los datos en la tabla.	
                $usuarios_db->update($editarid,$datos);
                //Realizamos una condición para verificar su hubo columnas afectadas	
                if($usuarios_db->affectedRows()>0){
                    //Creamos un array con la condicion update
                    $resultado['status']="OK##UPDATE";
                    //Enviamos la condición por peticion ajax
                    echo json_encode($resultado);
                }

            }else{
                //indicamos los valores que vamos a actualizar por medio de un array
                $datos=[
                    'nombres' => $editarnombres,
                    'apellidos' => $editarapellidos,
                    'cedula' => $editarcedula,
                    'telefonos' => $editartelefonos,
                    'email' => $editaremail,
                    'departamento' => $editardepartamento,
                    'password' => password_hash($editarpassword, PASSWORD_DEFAULT),
                    'cargo' => $editarcargo,
                    'estado' => $editarestado,
                    'tipo' => $editartipo,
                    'permisos' => $permisos,
                ];
                //Actualizamos los datos en la tabla.	
                $usuarios_db->update($editarid,$datos);
                //Realizamos una condición para verificar su hubo columnas afectadas	
                if($usuarios_db->affectedRows()>0){
                    //Creamos un array con la condicion update
                    $resultado['status']="OK##UPDATE";
                    //Enviamos la condición por peticion ajax
                    echo json_encode($resultado);
                }
            }

            
        }
        //-------------------------FIN ACTUALIZAR DATOS VEHICULOS---------------------------------------
    }