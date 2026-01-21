<?php namespace App\Controllers;
    use App\Models\LoginModel;

    class Perfil extends BaseController{
        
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
            return view('menu',$datos).view('Login/perfil.php',$datos);
        } 

        // Metodo que consulta el Usuario que se envie por POST para editar
        public function ConsultarUsu(){
            // asignamos valores que se van a usar en el metod enviados desde el ajax
            $ideditar = $this->request->getPostGet('dato1');
            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //$persona_db->select('personas.*');
            $resultado = $usuarios_db->where('id_usuario',$ideditar)->findAll();
            
            
            if (sizeof($resultado)>0) {
                $resultado = $resultado[0];
                $retorno['resultado'] = $resultado;
                $retorno['estado'] = "OK##RESULTADO##";
                echo json_encode($retorno);
            }

        }
        //
        //-----------------------------ACTUALIZAR DATOS USUARIOS---------------------------------------
        public function ActualizarDatos(){
            // asignamos valores que se van a usar en el metodo enviados desde el ajax
            $editarid = $this->request->getPostGet('dato1');
            $editarnombres = $this->request->getPostGet('dato2');
            $editarapellidos = $this->request->getPostGet('dato3');	
            $editarcedula = $this->request->getPostGet('dato4');
            $editartelefonos = 	$this->request->getPostGet('dato5');
            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //indicamos los valores que vamos a actualizar por medio de un array
            $datos=[
                'nombres' => $editarnombres,
                'apellidos' => $editarapellidos,
                'cedula' => $editarcedula,
                'telefonos' => $editartelefonos,
            ];
            //Actualizamos los datos en la tabla.	
            $usuarios_db->update($editarid,$datos);
            //Realizamos una condición para verificar su hubo columnas afectadas	
            if($usuarios_db->affectedRows()>0){
                //Creamos un array con la condicion update
                $resultado['status']="OK##UPDATE";
                //Actualizamos los datos de la session
                session()->set([
                    'nombres' => $editarnombres,
                    'apellidos' => $editarapellidos,
                    'cedula' => $editarcedula,
                    'telefonos' => $editartelefonos
                  ]);
                //Enviamos la condición por peticion ajax
                echo json_encode($resultado);
            }
        }
        //-----------------------------FIN ACTUALIZAR DATOS USUARIOS---------------------------------------
        //-----------------------------ACTUALIZAR PASSWORD USUARIOS---------------------------------------
        public function ActualizarDatosPassword(){
            // asignamos valores que se van a usar en el metodo enviados desde el ajax
            $editarid = $this->request->getPostGet('dato1');
            $editarp1 = $this->request->getPostGet('dato2');
            $editarp2 = $this->request->getPostGet('dato3');	
            $editarpassword = $this->request->getPostGet('dato4');

            //instanciamos la tabla que vamos a usar de la bd.
            $usuarios_db = new LoginModel();
            //validamos password digitado corresponde al del sistema
            if (password_verify($editarp1,$editarp2))
            {   
                //Creamos un array con los datos que vamos a guardar en la bd
                $datos=[
                    //Encriptamos el nuevo password
                    'password' => password_hash($editarpassword, PASSWORD_DEFAULT)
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
                //Creamos un array con la condicion update
                $resultado['status']="error";
                //Enviamos la condición por peticion ajax
                echo json_encode($resultado);
            }  
        }
        //-------------------------FIN ACTUALIZAR PASSWORD USUARIOS---------------------------------------
        //-------------------------------ACTUALIZAR FOTO PERFIL-------------------------------------------
    
        public function SubirFotoPerfil()
        {
            //Instancio la variable file
            $file = new \CodeIgniter\Files\File('../img/usuarios');
            //Guardo las variables de sesion
            $idusuario=$_SESSION['id_usuario'];
            $cedula=$_SESSION['cedula'];
            $foto=$_SESSION['imagen'];
            //Obtengo el archivo que envie del form
            $file = $this->request->getFile('imagen_perfil');
            
            //Extraigo la extencion del archivo
            $ext = $file->getExtension();
            
            //Evaluo la extencion del archivo
            if (($ext=="jpg") || ($ext=="png") || ($ext=="JPG") || ($ext=="PNG")) 
            {
                //Evaluo si el nombre en la bd es default.foto
                if ($foto=="default.png")
                {
                    //Muevo el archivo y le doy nombre
                    $file->move(WRITEPATH.'../public/img/usuarios', $cedula.".".$ext);
                    //instanciamos la tabla personas
                    $usuarios_db = new LoginModel();
                    //indicamos los valores que vamos a actualizar por medio de un array
                    $datos=[
                    'imagen' => $cedula.".".$ext
                    ];
                    //Actualizamos los datos en la tabla
                    $usuarios_db->update($idusuario,$datos);
                    $name=$cedula.".".$ext;
                    session()->set([
                        'imagen' => $name
                    ]);
                    // Creamos un Array con el valor ok!
                    $resultado="ok";
                    // Retornamos los valores al ajax
                    echo json_encode($resultado);
                }else{
                    //Eliminamos el archivo que existe de la variable $foto
                    unlink('../public/img/usuarios/'.$foto);
                    //Muevo el archivo y le doy nombre
                    $name= $cedula.".".$ext;
                    $file->move(WRITEPATH.'../public/img/usuarios', $cedula.".".$ext);
                    //instanciamos la tabla personas
                    $usuarios_db = new LoginModel();
                    //indicamos los valores que vamos a actualizar por medio de un array
                    $datos=[
                        'imagen' => $cedula.".".$ext
                    ];
                    //Actualizamos los datos en la tabla
                    $usuarios_db->update($idusuario,$datos);
                    //Creamos una variable para guardar el nombre del archivo
                    $name=$cedula.".".$ext;
                    session()->set([
                        'imagen' => $name
                    ]);
                    // Creamos un Array con el valor ok!
                    $retorno['estado'] = "OK";
                    // Retornamos los valores al ajax
                    echo json_encode($retorno);
                }
            } else{
                // Creamos un Array con el valor ERROR!
                $retorno['estado'] = "ERROR";
                // Retornamos los valores al ajax
                echo json_encode($retorno);
            }    
        }
        //---------------------------FIN ACTUALIZAR FOTO PERFIL-------------------------------------------      
    }
    //var_dump( $ext);
           // print_r( $ext);
            //die();