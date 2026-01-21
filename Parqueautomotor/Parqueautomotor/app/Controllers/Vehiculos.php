<?php namespace App\Controllers;
    use App\Models\LoginModel;
    use App\Models\ConductoresModel;
    use App\Models\VehiculosModel;
    

    class Vehiculos extends BaseController{
        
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
            return view('menu',$datos).view('Administrador/vehiculos.php',$datos);
        }
        //METODOS DE REGISTRO
            public function Registrarvehiculo()
            {
                //Instancio la variable file
                $file = new \CodeIgniter\Files\File('../public/img/Vehiculos/Tpropiedad/');
                $file1 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Soat/');
                $file2 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Tecnomecanica/');
                $file3 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Impuesto/');
                $file4 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Ffrontal/');
                $file5 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Flateral/');
                //Guardo las variables de sesion
                $nombrec=$_SESSION['nombres']." ".$_SESSION['apellidos'];
                //Obtengo el archivo que envie del form
                $file = $this->request->getFile('seleccionartp');
                $file1 = $this->request->getFile('seleccionarsoat');
                $file2 = $this->request->getFile('seleccionarrt');
                $file3 = $this->request->getFile('seleccionarimp');
                $file4 = $this->request->getFile('seleccionarff');
                $file5 = $this->request->getFile('seleccionarfl');
                //Optenemos el valor del formulario id enviado por el FormData
                $registropropietario = $_POST['registropropietario'];
                $registroid = $_POST['registroid'];
                $registrotp = $_POST['registrotp'];
                $registrovsoat = $_POST['registrovsoat'];
                $registrovtm = $_POST['registrovtm'];
                $registrovimpuesto = $_POST['registrovimpuesto'];
                $registroestado = $_POST['registroestado'];
                $registroseccion = $_POST['registroseccion'];
                $registroclase = $_POST['registroclase'];
                $registroplaca = $_POST['registroplaca'];
                $registromodelo = $_POST['registromodelo'];
                $registromarca = $_POST['registromarca'];
                $registrocolor = $_POST['registrocolor'];
                $registrocapacidad = $_POST['registrocapacidad'];
                $registrocilindraje = $_POST['registrocilindraje'];
                $registrocombustible = $_POST['registrocombustible'];
                $registroavaluo = $_POST['registroavaluo'];
                $registrotcaja = $_POST['registrotcaja'];
                $registronmotor = $_POST['registronmotor'];
                $registronserie = $_POST['registronserie'];
                $registronchasis = $_POST['registronchasis'];
                $registroconductor = $_POST['registroconductores1'];
                
                $hoy = date("d/m/Y");
                //Extraigo la extencion del archivo
                $ext = $file->getExtension();
                $ext1 = $file1->getExtension();
                $ext2 = $file2->getExtension();
                $ext3 = $file3->getExtension();
                $ext4 = $file4->getExtension();
                $ext5 = $file5->getExtension();
                $nombretpropiedad = "Tpropiedad".$registroplaca.".".$ext;
                $nombresoat = "Soat".$registroplaca.".".$ext1;
                $nombrert = "Tecnomecanica".$registroplaca.".".$ext2;
                $nombresi = "Impuesto".$registroplaca.".".$ext3;
                $nombreff = "Ffrontal".$registroplaca.".".$ext4;
                $nombrefl = "Flateral".$registroplaca.".".$ext5;
                
                //Instanciamos la tabla que vamos a usar de la bd.
                $vehiculos_db = new VehiculosModel();
                //Buscamos coincidencias en los datos en la tabla.	
                $vehiculos_db->where('placa',$registroplaca);
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $retornar = $vehiculos_db->find();
                //Realizamos una condicion para validar los elementos encontrados
                if (sizeof($retornar)>0) {
                    // Creamos un Array con el valor ENCONTRADO!
                    $resultado['estado']="ENCONTRADO";
                    // Retornamos los valores al ajax
                    echo json_encode($resultado);
                }else{
                    //Evaluo la extencion del archivo
                    if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="pdf")) 
                    {
                        //Muevo el archivo y le doy nombre
                        $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',$nombretpropiedad);
                        $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',$nombresoat);
                        $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',$nombrert);
                        $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',$nombresi);
                        $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',$nombreff);
                        $file5->move(WRITEPATH.'../public/img/Vehiculos/Flateral/',$nombrefl);
                        //instanciamos la tabla vehiculo y conductores
                        $vehiculos_db = new VehiculosModel();
                        $conductores_db = new ConductoresModel();


                        //indicamos los valores que vamos a actualizar por medio de un array
                        $datos=[
                            'stp' => $nombretpropiedad,
                            'ssoat' => $nombresoat,
                            'srt' => $nombrert,
                            'si' => $nombresi,
                            'sff' => $nombreff,
                            'sfl' => $nombrefl,
                            'propietario' => $registropropietario,
                            'identificacion' => $registroid,
                            'tpropiedad' => $registrotp,
                            'vsoat' => $registrovsoat,
                            'vtmecanica' => $registrovtm,
                            'vimpuesto' => $registrovimpuesto,
                            'estado' => $registroestado,
                            'seccion' => $registroseccion,
                            'clase' => $registroclase,
                            'placa' => $registroplaca,
                            'modelo' => $registromodelo,
                            'marca' => $registromarca,
                            'color' => $registrocolor,
                            'capacidad' => $registrocapacidad,
                            'cilindraje' => $registrocilindraje,
                            'combustible' => $registrocombustible,
                            'avaluo' => $registroavaluo,
                            'tcaja' => $registrotcaja,
                            'nmotor' => $registronmotor,
                            'nserie' => $registronserie,
                            'nchasis' => $registronchasis,
                            'fcreacion' => $hoy,
                            'idconductor' => $registroconductor,
                        ];
                        //Actualizamos los datos en la tabla
                        $vehiculos_db->insert($datos);
                        // Creamos un Array con el valor ok!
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
            public function EditarVehiculos()
            {
                //Instancio la variable file
                $file = new \CodeIgniter\Files\File('../public/img/Vehiculos/Tpropiedad/');
                $file1 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Soat/');
                $file2 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Tecnomecanica/');
                $file3 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Impuesto/');
                $file4 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Ffrontal/');
                $file5 = new \CodeIgniter\Files\File('../public/img/Vehiculos/Flateral/');
                //Guardo las variables de sesion
                $nombrec=$_SESSION['nombres']." ".$_SESSION['apellidos'];
                //Obtengo el archivo que envie del form
                $file = $this->request->getFile('editartp');
                $file1 = $this->request->getFile('editarsoat');
                $file2 = $this->request->getFile('editarrt');
                $file3 = $this->request->getFile('editarsi');
                $file4 = $this->request->getFile('editarff');
                $file5 = $this->request->getFile('editarfl');
                //Optenemos el valor del formulario id enviado por el FormData
                $id = $_POST['idvehiculos'];
                $editarpropietario = $_POST['editarpropietario'];
                $editarid = $_POST['editarid'];
                $editartpropiedad = $_POST['editartpropiedad'];
                $editarvsoat = $_POST['editarvsoat'];
                $editarvtm = $_POST['editarvtm'];
                $editarvimpuesto = $_POST['editarvimpuesto'];
                $editarestado = $_POST['editarestado'];
                $editarseccion = $_POST['editarseccion'];
                $editarclase = $_POST['editarclase'];
                $editarplaca = $_POST['editarplaca'];
                $editarmodelo = $_POST['editarmodelo'];
                $editarmarca = $_POST['editarmarca'];
                $editarcolor = $_POST['editarcolor'];
                $editarcapacidad = $_POST['editarcapacidad'];
                $editarcilindraje = $_POST['editarcilindraje'];
                $editarcombustible = $_POST['editarcombustible'];
                $editaravaluo = $_POST['editaravaluo'];
                $editartcaja = $_POST['editartcaja'];
                $editarnmotor = $_POST['editarnmotor'];
                $editarnserie = $_POST['editarnserie'];
                $editarnchasis = $_POST['editarnchasis'];
                //Guardamos la fecha de modificacion
                $hoy = date("d/m/Y");
                //Extraigo la extencion del archivo
                $ext = $file->getExtension();
                $ext1 = $file1->getExtension(); 
                $ext2 = $file2->getExtension();   
                $ext3 = $file3->getExtension();  
                $ext4 = $file4->getExtension(); 
                $ext5 = $file5->getExtension(); 
                //Renombro el Archivo
                $nombretpropiedad = "Tpropiedad".$editarplaca.".".$ext;
                $nombresoat = "Soat".$editarplaca.".".$ext1;
                $nombrert = "Tecnomecanica".$editarplaca.".".$ext2;
                $nombresi = "Impuesto".$editarplaca.".".$ext3;
                $nombreff = "Ffrontal".$editarplaca.".".$ext4;
                $nombrefl = "Flateral".$editarplaca.".".$ext5;
                //Evaluo la extencion del archivo
                if (($ext=="") && ($ext1=="") && ($ext2=="") && ($ext3=="") && ($ext4=="") && ($ext5==""))
                {
                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                    $vehiculos_db = new VehiculosModel();    
                    //indicamos los valores que vamos a actualizar por medio de un array
                    $datos=[
                        'propietario' => $editarpropietario,
                        'identificacion' => $editarid,
                        'tpropiedad' => $editartpropiedad,
                        'vsoat' => $editarvsoat,
                        'vtmecanica' => $editarvtm,
                        'vimpuesto' => $editarvimpuesto,
                        'estado' => $editarestado,
                        'seccion' => $editarseccion,
                        'clase' => $editarclase,
                        'placa' => $editarplaca,
                        'modelo' => $editarmodelo,
                        'marca' => $editarmarca,
                        'color' => $editarcolor,
                        'capacidad' => $editarcapacidad,
                        'cilindraje' => $editarcilindraje,
                        'combustible' => $editarcombustible,
                        'avaluo' => $editaravaluo,
                        'tcaja' => $editartcaja,
                        'nmotor' => $editarnmotor,
                        'nserie' => $editarnserie,
                        'nchasis' => $editarnchasis,
                        'fmodificacion' => $hoy
                    ];
                    //Actualizamos los datos en la tabla
                    $vehiculos_db->update($id,$datos);
                    // Creamos un Array con el valor REGISTRADO!
                    $resultado['estado']="EDITADO";
                    // Retornamos los valores al ajax
                    echo json_encode($resultado);
                } else
                {
                    if (($ext=="pdf") && ($ext1=="") && ($ext2=="") && ($ext3=="") && ($ext4=="") && ($ext5==""))
                    {
                        //Eliminamos el archivo que existe de la variable $foto
                        unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                        //Muevo el archivo y le doy nombre
                        $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                        //instanciamos la tabla VehiculosModel 
                        $vehiculos_db = new VehiculosModel();    
                        //indicamos los valores que vamos a actualizar por medio de un array
                        $datos=[
                            'propietario' => $editarpropietario,
                            'identificacion' => $editarid,
                            'tpropiedad' => $editartpropiedad,
                            'vsoat' => $editarvsoat,
                            'vtmecanica' => $editarvtm,
                            'vimpuesto' => $editarvimpuesto,
                            'estado' => $editarestado,
                            'seccion' => $editarseccion,
                            'clase' => $editarclase,
                            'placa' => $editarplaca,
                            'modelo' => $editarmodelo,
                            'marca' => $editarmarca,
                            'color' => $editarcolor,
                            'capacidad' => $editarcapacidad,
                            'cilindraje' => $editarcilindraje,
                            'combustible' => $editarcombustible,
                            'avaluo' => $editaravaluo,
                            'tcaja' => $editartcaja,
                            'nmotor' => $editarnmotor,
                            'nserie' => $editarnserie,
                            'nchasis' => $editarnchasis,
                            'stp' => $nombretpropiedad,
                            'fmodificacion' => $hoy
                        ];
                        //Actualizamos los datos en la tabla
                        $vehiculos_db->update($id,$datos);
                        // Creamos un Array con el valor REGISTRADO!
                        $resultado['estado']="EDITADO";
                        // Retornamos los valores al ajax
                        echo json_encode($resultado);   
                    }else
                    {
                        if (($ext=="") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="") && ($ext4=="") && ($ext5=="") )
                        {
                            //Eliminamos el archivo que existe de la variable $foto
                            unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                            //Muevo el archivo y le doy nombre
                            $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                            //instanciamos la tabla VehiculosModel 
                            $vehiculos_db = new VehiculosModel();    
                            //indicamos los valores que vamos a actualizar por medio de un array
                            $datos=[
                                'propietario' => $editarpropietario,
                                'identificacion' => $editarid,
                                'tpropiedad' => $editartpropiedad,
                                'vsoat' => $editarvsoat,
                                'vtmecanica' => $editarvtm,
                                'vimpuesto' => $editarvimpuesto,
                                'estado' => $editarestado,
                                'seccion' => $editarseccion,
                                'clase' => $editarclase,
                                'placa' => $editarplaca,
                                'modelo' => $editarmodelo,
                                'marca' => $editarmarca,
                                'color' => $editarcolor,
                                'capacidad' => $editarcapacidad,
                                'cilindraje' => $editarcilindraje,
                                'combustible' => $editarcombustible,
                                'avaluo' => $editaravaluo,
                                'tcaja' => $editartcaja,
                                'nmotor' => $editarnmotor,
                                'nserie' => $editarnserie,
                                'nchasis' => $editarnchasis,
                                'ssoat' => $nombresoat,
                                'fmodificacion' => $hoy
                            ];
                            //Actualizamos los datos en la tabla
                            $vehiculos_db->update($id,$datos);
                            // Creamos un Array con el valor REGISTRADO!
                            $resultado['estado']="EDITADO";
                            // Retornamos los valores al ajax
                            echo json_encode($resultado);   
                        }else
                        {
                            if (($ext=="") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="") && ($ext5=="") )
                            {
                                //Eliminamos el archivo que existe de la variable $foto
                                unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                //Muevo el archivo y le doy nombre
                                $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                //instanciamos la tabla VehiculosModel 
                                $vehiculos_db = new VehiculosModel();    
                                //indicamos los valores que vamos a actualizar por medio de un array
                                $datos=[
                                    'propietario' => $editarpropietario,
                                    'identificacion' => $editarid,
                                    'tpropiedad' => $editartpropiedad,
                                    'vsoat' => $editarvsoat,
                                    'vtmecanica' => $editarvtm,
                                    'vimpuesto' => $editarvimpuesto,
                                    'estado' => $editarestado,
                                    'seccion' => $editarseccion,
                                    'clase' => $editarclase,
                                    'placa' => $editarplaca,
                                    'modelo' => $editarmodelo,
                                    'marca' => $editarmarca,
                                    'color' => $editarcolor,
                                    'capacidad' => $editarcapacidad,
                                    'cilindraje' => $editarcilindraje,
                                    'combustible' => $editarcombustible,
                                    'avaluo' => $editaravaluo,
                                    'tcaja' => $editartcaja,
                                    'nmotor' => $editarnmotor,
                                    'nserie' => $editarnserie,
                                    'nchasis' => $editarnchasis,
                                    'srt' => $nombrert,
                                    'fmodificacion' => $hoy
                                ];
                                //Actualizamos los datos en la tabla
                                $vehiculos_db->update($id,$datos);
                                // Creamos un Array con el valor REGISTRADO!
                                $resultado['estado']="EDITADO";
                                // Retornamos los valores al ajax
                                echo json_encode($resultado);   
                            }else
                            {
                                if (($ext=="") && ($ext1=="") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="") && ($ext5=="") )
                                {
                                    //Eliminamos el archivo que existe de la variable $foto
                                    unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                    //Muevo el archivo y le doy nombre
                                    $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                    //instanciamos la tabla VehiculosModel 
                                    $vehiculos_db = new VehiculosModel();    
                                    //indicamos los valores que vamos a actualizar por medio de un array
                                    $datos=[
                                        'propietario' => $editarpropietario,
                                        'identificacion' => $editarid,
                                        'tpropiedad' => $editartpropiedad,
                                        'vsoat' => $editarvsoat,
                                        'vtmecanica' => $editarvtm,
                                        'vimpuesto' => $editarvimpuesto,
                                        'estado' => $editarestado,
                                        'seccion' => $editarseccion,
                                        'clase' => $editarclase,
                                        'placa' => $editarplaca,
                                        'modelo' => $editarmodelo,
                                        'marca' => $editarmarca,
                                        'color' => $editarcolor,
                                        'capacidad' => $editarcapacidad,
                                        'cilindraje' => $editarcilindraje,
                                        'combustible' => $editarcombustible,
                                        'avaluo' => $editaravaluo,
                                        'tcaja' => $editartcaja,
                                        'nmotor' => $editarnmotor,
                                        'nserie' => $editarnserie,
                                        'nchasis' => $editarnchasis,
                                        'si' => $nombresi,
                                        'fmodificacion' => $hoy
                                    ];
                                    //Actualizamos los datos en la tabla
                                    $vehiculos_db->update($id,$datos);
                                    // Creamos un Array con el valor REGISTRADO!
                                    $resultado['estado']="EDITADO";
                                    // Retornamos los valores al ajax
                                    echo json_encode($resultado);   
                                }else
                                {
                                    if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="") && ($ext5==""))
                                    {
                                        //Eliminamos el archivo que existe de la variable $foto
                                        unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                        unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                        unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                        //Muevo el archivo y le doy nombre
                                        $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                        $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                        $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                        //instanciamos la tabla VehiculosModel 
                                        $vehiculos_db = new VehiculosModel();    
                                        //indicamos los valores que vamos a actualizar por medio de un array
                                        $datos=[
                                            'propietario' => $editarpropietario,
                                            'identificacion' => $editarid,
                                            'tpropiedad' => $editartpropiedad,
                                            'vsoat' => $editarvsoat,
                                            'vtmecanica' => $editarvtm,
                                            'vimpuesto' => $editarvimpuesto,
                                            'estado' => $editarestado,
                                            'seccion' => $editarseccion,
                                            'clase' => $editarclase,
                                            'placa' => $editarplaca,
                                            'modelo' => $editarmodelo,
                                            'marca' => $editarmarca,
                                            'color' => $editarcolor,
                                            'capacidad' => $editarcapacidad,
                                            'cilindraje' => $editarcilindraje,
                                            'combustible' => $editarcombustible,
                                            'avaluo' => $editaravaluo,
                                            'tcaja' => $editartcaja,
                                            'nmotor' => $editarnmotor,
                                            'nserie' => $editarnserie,
                                            'nchasis' => $editarnchasis,
                                            'stp' => $nombretpropiedad,
                                            'ssoat' => $nombresoat,
                                            'srt' => $nombrert,
                                            'fmodificacion' => $hoy
                                        ];
                                        //Actualizamos los datos en la tabla
                                        $vehiculos_db->update($id,$datos);
                                        // Creamos un Array con el valor REGISTRADO!
                                        $resultado['estado']="EDITADO";
                                        // Retornamos los valores al ajax
                                        echo json_encode($resultado);   
                                    }else
                                    {
                                        if (($ext=="") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                        {
                                            //Eliminamos el archivo que existe de la variable $foto
                                            unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                            unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                            unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                            //Muevo el archivo y le doy nombre
                                            $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                            $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                            $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                            //instanciamos la tabla VehiculosModel 
                                            $vehiculos_db = new VehiculosModel();    
                                            //indicamos los valores que vamos a actualizar por medio de un array
                                            $datos=[
                                                'propietario' => $editarpropietario,
                                                'identificacion' => $editarid,
                                                'tpropiedad' => $editartpropiedad,
                                                'vsoat' => $editarvsoat,
                                                'vtmecanica' => $editarvtm,
                                                'vimpuesto' => $editarvimpuesto,
                                                'estado' => $editarestado,
                                                'seccion' => $editarseccion,
                                                'clase' => $editarclase,
                                                'placa' => $editarplaca,
                                                'modelo' => $editarmodelo,
                                                'marca' => $editarmarca,
                                                'color' => $editarcolor,
                                                'capacidad' => $editarcapacidad,
                                                'cilindraje' => $editarcilindraje,
                                                'combustible' => $editarcombustible,
                                                'avaluo' => $editaravaluo,
                                                'tcaja' => $editartcaja,
                                                'nmotor' => $editarnmotor,
                                                'nserie' => $editarnserie,
                                                'nchasis' => $editarnchasis,
                                                'ssoat' => $nombresoat,
                                                'srt' => $nombrert,
                                                'si' => $nombresi,
                                                'fmodificacion' => $hoy
                                            ];
                                            //Actualizamos los datos en la tabla
                                            $vehiculos_db->update($id,$datos);
                                            // Creamos un Array con el valor REGISTRADO!
                                            $resultado['estado']="EDITADO";
                                            // Retornamos los valores al ajax
                                            echo json_encode($resultado);   
                                        }else
                                        {
                                            if (($ext=="pdf") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                            {
                                                //Eliminamos el archivo que existe de la variable $foto
                                                unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                //Muevo el archivo y le doy nombre
                                                $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                //instanciamos la tabla VehiculosModel 
                                                $vehiculos_db = new VehiculosModel();    
                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                $datos=[
                                                    'propietario' => $editarpropietario,
                                                    'identificacion' => $editarid,
                                                    'tpropiedad' => $editartpropiedad,
                                                    'vsoat' => $editarvsoat,
                                                    'vtmecanica' => $editarvtm,
                                                    'vimpuesto' => $editarvimpuesto,
                                                    'estado' => $editarestado,
                                                    'seccion' => $editarseccion,
                                                    'clase' => $editarclase,
                                                    'placa' => $editarplaca,
                                                    'modelo' => $editarmodelo,
                                                    'marca' => $editarmarca,
                                                    'color' => $editarcolor,
                                                    'capacidad' => $editarcapacidad,
                                                    'cilindraje' => $editarcilindraje,
                                                    'combustible' => $editarcombustible,
                                                    'avaluo' => $editaravaluo,
                                                    'tcaja' => $editartcaja,
                                                    'nmotor' => $editarnmotor,
                                                    'nserie' => $editarnserie,
                                                    'nchasis' => $editarnchasis,
                                                    'stp' => $nombretpropiedad,
                                                    'srt' => $nombrert,
                                                    'si' => $nombresi,
                                                    'fmodificacion' => $hoy
                                                ];
                                                //Actualizamos los datos en la tabla
                                                $vehiculos_db->update($id,$datos);
                                                // Creamos un Array con el valor REGISTRADO!
                                                $resultado['estado']="EDITADO";
                                                // Retornamos los valores al ajax
                                                echo json_encode($resultado);   
                                            }else
                                            {
                                                if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                                {
                                                    //Eliminamos el archivo que existe de la variable $foto
                                                    unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                    unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                    unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                    //Muevo el archivo y le doy nombre
                                                    $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                    $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                    $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                    //instanciamos la tabla VehiculosModel 
                                                    $vehiculos_db = new VehiculosModel();    
                                                    //indicamos los valores que vamos a actualizar por medio de un array
                                                    $datos=[
                                                        'propietario' => $editarpropietario,
                                                        'identificacion' => $editarid,
                                                        'tpropiedad' => $editartpropiedad,
                                                        'vsoat' => $editarvsoat,
                                                        'vtmecanica' => $editarvtm,
                                                        'vimpuesto' => $editarvimpuesto,
                                                        'estado' => $editarestado,
                                                        'seccion' => $editarseccion,
                                                        'clase' => $editarclase,
                                                        'placa' => $editarplaca,
                                                        'modelo' => $editarmodelo,
                                                        'marca' => $editarmarca,
                                                        'color' => $editarcolor,
                                                        'capacidad' => $editarcapacidad,
                                                        'cilindraje' => $editarcilindraje,
                                                        'combustible' => $editarcombustible,
                                                        'avaluo' => $editaravaluo,
                                                        'tcaja' => $editartcaja,
                                                        'nmotor' => $editarnmotor,
                                                        'nserie' => $editarnserie,
                                                        'nchasis' => $editarnchasis,
                                                        'stp' => $nombretpropiedad,
                                                        'ssoat' => $nombresoat,
                                                        'si' => $nombresi,
                                                        'fmodificacion' => $hoy
                                                    ];
                                                    //Actualizamos los datos en la tabla
                                                    $vehiculos_db->update($id,$datos);
                                                    // Creamos un Array con el valor REGISTRADO!
                                                    $resultado['estado']="EDITADO";
                                                    // Retornamos los valores al ajax
                                                    echo json_encode($resultado);   
                                                }else
                                                {
                                                    if (($ext=="") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="") && ($ext5==""))
                                                    {
                                                        //Eliminamos el archivo que existe de la variable $foto
                                                        unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                        unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                        //Muevo el archivo y le doy nombre
                                                        $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                        $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                        //instanciamos la tabla VehiculosModel 
                                                        $vehiculos_db = new VehiculosModel();    
                                                        //indicamos los valores que vamos a actualizar por medio de un array
                                                        $datos=[
                                                            'propietario' => $editarpropietario,
                                                            'identificacion' => $editarid,
                                                            'tpropiedad' => $editartpropiedad,
                                                            'vsoat' => $editarvsoat,
                                                            'vtmecanica' => $editarvtm,
                                                            'vimpuesto' => $editarvimpuesto,
                                                            'estado' => $editarestado,
                                                            'seccion' => $editarseccion,
                                                            'clase' => $editarclase,
                                                            'placa' => $editarplaca,
                                                            'modelo' => $editarmodelo,
                                                            'marca' => $editarmarca,
                                                            'color' => $editarcolor,
                                                            'capacidad' => $editarcapacidad,
                                                            'cilindraje' => $editarcilindraje,
                                                            'combustible' => $editarcombustible,
                                                            'avaluo' => $editaravaluo,
                                                            'tcaja' => $editartcaja,
                                                            'nmotor' => $editarnmotor,
                                                            'nserie' => $editarnserie,
                                                            'nchasis' => $editarnchasis,
                                                            'ssoat' => $nombresoat,
                                                            'srt' => $nombrert,
                                                            'fmodificacion' => $hoy
                                                        ];
                                                        //Actualizamos los datos en la tabla
                                                        $vehiculos_db->update($id,$datos);
                                                        // Creamos un Array con el valor REGISTRADO!
                                                        $resultado['estado']="EDITADO";
                                                        // Retornamos los valores al ajax
                                                        echo json_encode($resultado);   
                                                    }else
                                                    {
                                                        if (($ext=="pdf") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="") && ($ext5==""))
                                                        {
                                                            //Eliminamos el archivo que existe de la variable $foto
                                                            unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                             unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                            //Muevo el archivo y le doy nombre
                                                            $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                            $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                            //instanciamos la tabla VehiculosModel 
                                                            $vehiculos_db = new VehiculosModel();    
                                                            //indicamos los valores que vamos a actualizar por medio de un array
                                                            $datos=[
                                                                'propietario' => $editarpropietario,
                                                                'identificacion' => $editarid,
                                                                'tpropiedad' => $editartpropiedad,
                                                                'vsoat' => $editarvsoat,
                                                                'vtmecanica' => $editarvtm,
                                                                'vimpuesto' => $editarvimpuesto,
                                                                'estado' => $editarestado,
                                                                'seccion' => $editarseccion,
                                                                'clase' => $editarclase,
                                                                'placa' => $editarplaca,
                                                                'modelo' => $editarmodelo,
                                                                'marca' => $editarmarca,
                                                                'color' => $editarcolor,
                                                                'capacidad' => $editarcapacidad,
                                                                'cilindraje' => $editarcilindraje,
                                                                'combustible' => $editarcombustible,
                                                                'avaluo' => $editaravaluo,
                                                                'tcaja' => $editartcaja,
                                                                'nmotor' => $editarnmotor,
                                                                'nserie' => $editarnserie,
                                                                'nchasis' => $editarnchasis,
                                                                'stp' => $nombretpropiedad,
                                                                'srt' => $nombrert,
                                                                'fmodificacion' => $hoy
                                                            ];
                                                            //Actualizamos los datos en la tabla
                                                            $vehiculos_db->update($id,$datos);
                                                            // Creamos un Array con el valor REGISTRADO!
                                                            $resultado['estado']="EDITADO";
                                                            // Retornamos los valores al ajax
                                                            echo json_encode($resultado);   
                                                        }else
                                                        {
                                                            if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="") && ($ext4=="") && ($ext5==""))
                                                            {
                                                                //Eliminamos el archivo que existe de la variable $foto
                                                                unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                //Muevo el archivo y le doy nombre
                                                                $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                //instanciamos la tabla VehiculosModel 
                                                                $vehiculos_db = new VehiculosModel();    
                                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                                $datos=[
                                                                    'propietario' => $editarpropietario,
                                                                    'identificacion' => $editarid,
                                                                    'tpropiedad' => $editartpropiedad,
                                                                    'vsoat' => $editarvsoat,
                                                                    'vtmecanica' => $editarvtm,
                                                                    'vimpuesto' => $editarvimpuesto,
                                                                    'estado' => $editarestado,
                                                                    'seccion' => $editarseccion,
                                                                    'clase' => $editarclase,
                                                                    'placa' => $editarplaca,
                                                                    'modelo' => $editarmodelo,
                                                                    'marca' => $editarmarca,
                                                                    'color' => $editarcolor,
                                                                    'capacidad' => $editarcapacidad,
                                                                    'cilindraje' => $editarcilindraje,
                                                                    'combustible' => $editarcombustible,
                                                                    'avaluo' => $editaravaluo,
                                                                    'tcaja' => $editartcaja,
                                                                    'nmotor' => $editarnmotor,
                                                                    'nserie' => $editarnserie,
                                                                    'nchasis' => $editarnchasis,
                                                                    'stp' => $nombretpropiedad,
                                                                    'ssoat' => $nombresoat,
                                                                    'fmodificacion' => $hoy
                                                                ];
                                                                //Actualizamos los datos en la tabla
                                                                $vehiculos_db->update($id,$datos);
                                                                // Creamos un Array con el valor REGISTRADO!
                                                                $resultado['estado']="EDITADO";
                                                                // Retornamos los valores al ajax
                                                                echo json_encode($resultado);   
                                                            }else
                                                            {
                                                                if (($ext=="") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                                                {
                                                                    //Eliminamos el archivo que existe de la variable $foto
                                                                    unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                    unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                    //Muevo el archivo y le doy nombre
                                                                    $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                    $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                    //instanciamos la tabla VehiculosModel 
                                                                    $vehiculos_db = new VehiculosModel();    
                                                                    //indicamos los valores que vamos a actualizar por medio de un array
                                                                    $datos=[
                                                                        'propietario' => $editarpropietario,
                                                                        'identificacion' => $editarid,
                                                                        'tpropiedad' => $editartpropiedad,
                                                                        'vsoat' => $editarvsoat,
                                                                        'vtmecanica' => $editarvtm,
                                                                        'vimpuesto' => $editarvimpuesto,
                                                                        'estado' => $editarestado,
                                                                        'seccion' => $editarseccion,
                                                                        'clase' => $editarclase,
                                                                        'placa' => $editarplaca,
                                                                        'modelo' => $editarmodelo,
                                                                        'marca' => $editarmarca,
                                                                        'color' => $editarcolor,
                                                                        'capacidad' => $editarcapacidad,
                                                                        'cilindraje' => $editarcilindraje,
                                                                        'combustible' => $editarcombustible,
                                                                        'avaluo' => $editaravaluo,
                                                                        'tcaja' => $editartcaja,
                                                                        'nmotor' => $editarnmotor,
                                                                        'nserie' => $editarnserie,
                                                                        'nchasis' => $editarnchasis,
                                                                        'srt' => $nombrert,
                                                                        'si' => $nombresi,
                                                                        'fmodificacion' => $hoy
                                                                    ];
                                                                    //Actualizamos los datos en la tabla
                                                                    $vehiculos_db->update($id,$datos);
                                                                    // Creamos un Array con el valor REGISTRADO!
                                                                    $resultado['estado']="EDITADO";
                                                                    // Retornamos los valores al ajax
                                                                    echo json_encode($resultado);   
                                                                }else
                                                                {
                                                                    if (($ext=="") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                                                    {
                                                                        //Eliminamos el archivo que existe de la variable $foto
                                                                        unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                        unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                        //Muevo el archivo y le doy nombre
                                                                        $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                        $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                        //instanciamos la tabla VehiculosModel 
                                                                        $vehiculos_db = new VehiculosModel();    
                                                                        //indicamos los valores que vamos a actualizar por medio de un array
                                                                        $datos=[
                                                                            'propietario' => $editarpropietario,
                                                                            'identificacion' => $editarid,
                                                                            'tpropiedad' => $editartpropiedad,
                                                                            'vsoat' => $editarvsoat,
                                                                            'vtmecanica' => $editarvtm,
                                                                            'vimpuesto' => $editarvimpuesto,
                                                                            'estado' => $editarestado,
                                                                            'seccion' => $editarseccion,
                                                                            'clase' => $editarclase,
                                                                            'placa' => $editarplaca,
                                                                            'modelo' => $editarmodelo,
                                                                            'marca' => $editarmarca,
                                                                            'color' => $editarcolor,
                                                                            'capacidad' => $editarcapacidad,
                                                                            'cilindraje' => $editarcilindraje,
                                                                            'combustible' => $editarcombustible,
                                                                            'avaluo' => $editaravaluo,
                                                                            'tcaja' => $editartcaja,
                                                                            'nmotor' => $editarnmotor,
                                                                            'nserie' => $editarnserie,
                                                                            'nchasis' => $editarnchasis,
                                                                            'ssoat' => $nombresoat,
                                                                            'si' => $nombresi,
                                                                            'fmodificacion' => $hoy
                                                                        ];
                                                                        //Actualizamos los datos en la tabla
                                                                        $vehiculos_db->update($id,$datos);
                                                                        // Creamos un Array con el valor REGISTRADO!
                                                                        $resultado['estado']="EDITADO";
                                                                        // Retornamos los valores al ajax
                                                                        echo json_encode($resultado);   
                                                                    }else
                                                                    {
                                                                        if (($ext=="pdf") && ($ext1=="") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                                                        {
                                                                            //Eliminamos el archivo que existe de la variable $foto
                                                                            unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                            unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                            //Muevo el archivo y le doy nombre
                                                                            $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                            $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                            //instanciamos la tabla VehiculosModel 
                                                                            $vehiculos_db = new VehiculosModel();    
                                                                            //indicamos los valores que vamos a actualizar por medio de un array
                                                                            $datos=[
                                                                                'propietario' => $editarpropietario,
                                                                                'identificacion' => $editarid,
                                                                                'tpropiedad' => $editartpropiedad,
                                                                                'vsoat' => $editarvsoat,
                                                                                'vtmecanica' => $editarvtm,
                                                                                'vimpuesto' => $editarvimpuesto,
                                                                                'estado' => $editarestado,
                                                                                'seccion' => $editarseccion,
                                                                                'clase' => $editarclase,
                                                                                'placa' => $editarplaca,
                                                                                'modelo' => $editarmodelo,
                                                                                'marca' => $editarmarca,
                                                                                'color' => $editarcolor,
                                                                                'capacidad' => $editarcapacidad,
                                                                                'cilindraje' => $editarcilindraje,
                                                                                'combustible' => $editarcombustible,
                                                                                'avaluo' => $editaravaluo,
                                                                                'tcaja' => $editartcaja,
                                                                                'nmotor' => $editarnmotor,
                                                                                'nserie' => $editarnserie,
                                                                                'nchasis' => $editarnchasis,
                                                                                'stp' => $nombretpropiedad,
                                                                                'si' => $nombresi,
                                                                                'fmodificacion' => $hoy
                                                                            ];
                                                                            //Actualizamos los datos en la tabla
                                                                            $vehiculos_db->update($id,$datos);
                                                                            // Creamos un Array con el valor REGISTRADO!
                                                                            $resultado['estado']="EDITADO";
                                                                            // Retornamos los valores al ajax
                                                                            echo json_encode($resultado);   
                                                                        }else
                                                                        {
                                                                            if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="") && ($ext5==""))
                                                                            {
                                                                                //Eliminamos el archivo que existe de la variable $foto
                                                                                unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                //Muevo el archivo y le doy nombre
                                                                                $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                //instanciamos la tabla VehiculosModel 
                                                                                $vehiculos_db = new VehiculosModel();    
                                                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                                                $datos=[
                                                                                    'propietario' => $editarpropietario,
                                                                                    'identificacion' => $editarid,
                                                                                    'tpropiedad' => $editartpropiedad,
                                                                                    'vsoat' => $editarvsoat,
                                                                                    'vtmecanica' => $editarvtm,
                                                                                    'vimpuesto' => $editarvimpuesto,
                                                                                    'estado' => $editarestado,
                                                                                    'seccion' => $editarseccion,
                                                                                    'clase' => $editarclase,
                                                                                    'placa' => $editarplaca,
                                                                                    'modelo' => $editarmodelo,
                                                                                    'marca' => $editarmarca,
                                                                                    'color' => $editarcolor,
                                                                                    'capacidad' => $editarcapacidad,
                                                                                    'cilindraje' => $editarcilindraje,
                                                                                    'combustible' => $editarcombustible,
                                                                                    'avaluo' => $editaravaluo,
                                                                                    'tcaja' => $editartcaja,
                                                                                    'nmotor' => $editarnmotor,
                                                                                    'nserie' => $editarnserie,
                                                                                    'nchasis' => $editarnchasis,
                                                                                    'stp' => $nombretpropiedad,
                                                                                    'ssoat' => $nombresoat,
                                                                                    'srt' => $nombrert,
                                                                                    'si' => $nombresi,
                                                                                    'fmodificacion' => $hoy
                                                                                ];
                                                                                //Actualizamos los datos en la tabla
                                                                                $vehiculos_db->update($id,$datos);
                                                                                // Creamos un Array con el valor REGISTRADO!
                                                                                $resultado['estado']="EDITADO";
                                                                                // Retornamos los valores al ajax
                                                                                echo json_encode($resultado);   
                                                                            }else
                                                                            {
                                                                                if (($ext=="") && ($ext1=="") && ($ext2=="") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                {
                                                                                    //Eliminamos el archivo que existe de la variable $foto
                                                                                    unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                    //Muevo el archivo y le doy nombre
                                                                                    $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                    //instanciamos la tabla VehiculosModel 
                                                                                    $vehiculos_db = new VehiculosModel();    
                                                                                    //indicamos los valores que vamos a actualizar por medio de un array
                                                                                    $datos=[
                                                                                        'propietario' => $editarpropietario,
                                                                                        'identificacion' => $editarid,
                                                                                        'tpropiedad' => $editartpropiedad,
                                                                                        'vsoat' => $editarvsoat,
                                                                                        'vtmecanica' => $editarvtm,
                                                                                        'vimpuesto' => $editarvimpuesto,
                                                                                        'estado' => $editarestado,
                                                                                        'seccion' => $editarseccion,
                                                                                        'clase' => $editarclase,
                                                                                        'placa' => $editarplaca,
                                                                                        'modelo' => $editarmodelo,
                                                                                        'marca' => $editarmarca,
                                                                                        'color' => $editarcolor,
                                                                                        'capacidad' => $editarcapacidad,
                                                                                        'cilindraje' => $editarcilindraje,
                                                                                        'combustible' => $editarcombustible,
                                                                                        'avaluo' => $editaravaluo,
                                                                                        'tcaja' => $editartcaja,
                                                                                        'nmotor' => $editarnmotor,
                                                                                        'nserie' => $editarnserie,
                                                                                        'nchasis' => $editarnchasis,
                                                                                        'sff' => $nombreff,
                                                                                        'fmodificacion' => $hoy
                                                                                    ];
                                                                                    //Actualizamos los datos en la tabla
                                                                                    $vehiculos_db->update($id,$datos);
                                                                                    // Creamos un Array con el valor REGISTRADO!
                                                                                    $resultado['estado']="EDITADO";
                                                                                    // Retornamos los valores al ajax
                                                                                    echo json_encode($resultado);   
                                                                                }else
                                                                                {
                                                                                    if (($ext=="pdf") && ($ext1=="") && ($ext2=="") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                    {
                                                                                        //Eliminamos el archivo que existe de la variable $foto
                                                                                        unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                        unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                        //Muevo el archivo y le doy nombre
                                                                                        $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                        $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                        //instanciamos la tabla VehiculosModel 
                                                                                        $vehiculos_db = new VehiculosModel();    
                                                                                        //indicamos los valores que vamos a actualizar por medio de un array
                                                                                        $datos=[
                                                                                            'propietario' => $editarpropietario,
                                                                                            'identificacion' => $editarid,
                                                                                            'tpropiedad' => $editartpropiedad,
                                                                                            'vsoat' => $editarvsoat,
                                                                                            'vtmecanica' => $editarvtm,
                                                                                            'vimpuesto' => $editarvimpuesto,
                                                                                            'estado' => $editarestado,
                                                                                            'seccion' => $editarseccion,
                                                                                            'clase' => $editarclase,
                                                                                            'placa' => $editarplaca,
                                                                                            'modelo' => $editarmodelo,
                                                                                            'marca' => $editarmarca,
                                                                                            'color' => $editarcolor,
                                                                                            'capacidad' => $editarcapacidad,
                                                                                            'cilindraje' => $editarcilindraje,
                                                                                            'combustible' => $editarcombustible,
                                                                                            'avaluo' => $editaravaluo,
                                                                                            'tcaja' => $editartcaja,
                                                                                            'nmotor' => $editarnmotor,
                                                                                            'nserie' => $editarnserie,
                                                                                            'nchasis' => $editarnchasis,
                                                                                            'stp' => $nombretpropiedad,
                                                                                            'sff' => $nombreff,
                                                                                            'fmodificacion' => $hoy
                                                                                        ];
                                                                                        //Actualizamos los datos en la tabla
                                                                                        $vehiculos_db->update($id,$datos);
                                                                                        // Creamos un Array con el valor REGISTRADO!
                                                                                        $resultado['estado']="EDITADO";
                                                                                        // Retornamos los valores al ajax
                                                                                        echo json_encode($resultado);   
                                                                                    }else
                                                                                    {
                                                                                        if (($ext=="") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                        {
                                                                                            //Eliminamos el archivo que existe de la variable $foto
                                                                                            unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                            unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                            //Muevo el archivo y le doy nombre
                                                                                            $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                            $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                            //instanciamos la tabla VehiculosModel 
                                                                                            $vehiculos_db = new VehiculosModel();    
                                                                                            //indicamos los valores que vamos a actualizar por medio de un array
                                                                                            $datos=[
                                                                                                'propietario' => $editarpropietario,
                                                                                                'identificacion' => $editarid,
                                                                                                'tpropiedad' => $editartpropiedad,
                                                                                                'vsoat' => $editarvsoat,
                                                                                                'vtmecanica' => $editarvtm,
                                                                                                'vimpuesto' => $editarvimpuesto,
                                                                                                'estado' => $editarestado,
                                                                                                'seccion' => $editarseccion,
                                                                                                'clase' => $editarclase,
                                                                                                'placa' => $editarplaca,
                                                                                                'modelo' => $editarmodelo,
                                                                                                'marca' => $editarmarca,
                                                                                                'color' => $editarcolor,
                                                                                                'capacidad' => $editarcapacidad,
                                                                                                'cilindraje' => $editarcilindraje,
                                                                                                'combustible' => $editarcombustible,
                                                                                                'avaluo' => $editaravaluo,
                                                                                                'tcaja' => $editartcaja,
                                                                                                'nmotor' => $editarnmotor,
                                                                                                'nserie' => $editarnserie,
                                                                                                'nchasis' => $editarnchasis,
                                                                                                'ssoat' => $nombresoat,
                                                                                                'sff' => $nombreff,
                                                                                                'fmodificacion' => $hoy
                                                                                            ];
                                                                                            //Actualizamos los datos en la tabla
                                                                                            $vehiculos_db->update($id,$datos);
                                                                                            // Creamos un Array con el valor REGISTRADO!
                                                                                            $resultado['estado']="EDITADO";
                                                                                            // Retornamos los valores al ajax
                                                                                            echo json_encode($resultado);   
                                                                                        }else
                                                                                        {
                                                                                            if (($ext=="") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                            {
                                                                                                //Eliminamos el archivo que existe de la variable $foto
                                                                                                unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                //Muevo el archivo y le doy nombre
                                                                                                $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                //instanciamos la tabla VehiculosModel 
                                                                                                $vehiculos_db = new VehiculosModel();    
                                                                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                $datos=[
                                                                                                    'propietario' => $editarpropietario,
                                                                                                    'identificacion' => $editarid,
                                                                                                    'tpropiedad' => $editartpropiedad,
                                                                                                    'vsoat' => $editarvsoat,
                                                                                                    'vtmecanica' => $editarvtm,
                                                                                                    'vimpuesto' => $editarvimpuesto,
                                                                                                    'estado' => $editarestado,
                                                                                                    'seccion' => $editarseccion,
                                                                                                    'clase' => $editarclase,
                                                                                                    'placa' => $editarplaca,
                                                                                                    'modelo' => $editarmodelo,
                                                                                                    'marca' => $editarmarca,
                                                                                                    'color' => $editarcolor,
                                                                                                    'capacidad' => $editarcapacidad,
                                                                                                    'cilindraje' => $editarcilindraje,
                                                                                                    'combustible' => $editarcombustible,
                                                                                                    'avaluo' => $editaravaluo,
                                                                                                    'tcaja' => $editartcaja,
                                                                                                    'nmotor' => $editarnmotor,
                                                                                                    'nserie' => $editarnserie,
                                                                                                    'nchasis' => $editarnchasis,
                                                                                                    'srt' => $nombrert,
                                                                                                    'sff' => $nombreff,
                                                                                                    'fmodificacion' => $hoy
                                                                                                ];
                                                                                                //Actualizamos los datos en la tabla
                                                                                                $vehiculos_db->update($id,$datos);
                                                                                                // Creamos un Array con el valor REGISTRADO!
                                                                                                $resultado['estado']="EDITADO";
                                                                                                // Retornamos los valores al ajax
                                                                                                echo json_encode($resultado);   
                                                                                            }else
                                                                                            {
                                                                                                if (($ext=="") && ($ext1=="") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="pdf") && ($ext5==""))
                                                                                                {
                                                                                                    //Eliminamos el archivo que existe de la variable $foto
                                                                                                    unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                    unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                    //Muevo el archivo y le doy nombre
                                                                                                    $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                    $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                    //instanciamos la tabla VehiculosModel 
                                                                                                    $vehiculos_db = new VehiculosModel();    
                                                                                                    //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                    $datos=[
                                                                                                        'propietario' => $editarpropietario,
                                                                                                        'identificacion' => $editarid,
                                                                                                        'tpropiedad' => $editartpropiedad,
                                                                                                        'vsoat' => $editarvsoat,
                                                                                                        'vtmecanica' => $editarvtm,
                                                                                                        'vimpuesto' => $editarvimpuesto,
                                                                                                        'estado' => $editarestado,
                                                                                                        'seccion' => $editarseccion,
                                                                                                        'clase' => $editarclase,
                                                                                                        'placa' => $editarplaca,
                                                                                                        'modelo' => $editarmodelo,
                                                                                                        'marca' => $editarmarca,
                                                                                                        'color' => $editarcolor,
                                                                                                        'capacidad' => $editarcapacidad,
                                                                                                        'cilindraje' => $editarcilindraje,
                                                                                                        'combustible' => $editarcombustible,
                                                                                                        'avaluo' => $editaravaluo,
                                                                                                        'tcaja' => $editartcaja,
                                                                                                        'nmotor' => $editarnmotor,
                                                                                                        'nserie' => $editarnserie,
                                                                                                        'nchasis' => $editarnchasis,
                                                                                                        'si' => $nombresi,
                                                                                                        'sff' => $nombreff,
                                                                                                        'fmodificacion' => $hoy
                                                                                                    ];
                                                                                                    //Actualizamos los datos en la tabla
                                                                                                    $vehiculos_db->update($id,$datos);
                                                                                                    // Creamos un Array con el valor REGISTRADO!
                                                                                                    $resultado['estado']="EDITADO";
                                                                                                    // Retornamos los valores al ajax
                                                                                                    echo json_encode($resultado);   
                                                                                                }else
                                                                                                {
                                                                                                    if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                                    {
                                                                                                        //Eliminamos el archivo que existe de la variable $foto
                                                                                                        unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                        unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                        unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                        //Muevo el archivo y le doy nombre
                                                                                                        $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                        $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                        $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                        //instanciamos la tabla VehiculosModel 
                                                                                                        $vehiculos_db = new VehiculosModel();    
                                                                                                        //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                        $datos=[
                                                                                                            'propietario' => $editarpropietario,
                                                                                                            'identificacion' => $editarid,
                                                                                                            'tpropiedad' => $editartpropiedad,
                                                                                                            'vsoat' => $editarvsoat,
                                                                                                            'vtmecanica' => $editarvtm,
                                                                                                            'vimpuesto' => $editarvimpuesto,
                                                                                                            'estado' => $editarestado,
                                                                                                            'seccion' => $editarseccion,
                                                                                                            'clase' => $editarclase,
                                                                                                            'placa' => $editarplaca,
                                                                                                            'modelo' => $editarmodelo,
                                                                                                            'marca' => $editarmarca,
                                                                                                            'color' => $editarcolor,
                                                                                                            'capacidad' => $editarcapacidad,
                                                                                                            'cilindraje' => $editarcilindraje,
                                                                                                            'combustible' => $editarcombustible,
                                                                                                            'avaluo' => $editaravaluo,
                                                                                                            'tcaja' => $editartcaja,
                                                                                                            'nmotor' => $editarnmotor,
                                                                                                            'nserie' => $editarnserie,
                                                                                                            'nchasis' => $editarnchasis,
                                                                                                            'stp' => $nombretpropiedad,
                                                                                                            'ssoat' => $nombresoat,
                                                                                                            'sff' => $nombreff,
                                                                                                            'fmodificacion' => $hoy
                                                                                                        ];
                                                                                                        //Actualizamos los datos en la tabla
                                                                                                        $vehiculos_db->update($id,$datos);
                                                                                                        // Creamos un Array con el valor REGISTRADO!
                                                                                                        $resultado['estado']="EDITADO";
                                                                                                        // Retornamos los valores al ajax
                                                                                                        echo json_encode($resultado);   
                                                                                                    }else
                                                                                                    {
                                                                                                        if (($ext=="pdf") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                                        {
                                                                                                            //Eliminamos el archivo que existe de la variable $foto
                                                                                                            unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                            unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                            unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                            //Muevo el archivo y le doy nombre
                                                                                                            $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                            $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                            $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                            //instanciamos la tabla VehiculosModel 
                                                                                                            $vehiculos_db = new VehiculosModel();    
                                                                                                            //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                            $datos=[
                                                                                                                'propietario' => $editarpropietario,
                                                                                                                'identificacion' => $editarid,
                                                                                                                'tpropiedad' => $editartpropiedad,
                                                                                                                'vsoat' => $editarvsoat,
                                                                                                                'vtmecanica' => $editarvtm,
                                                                                                                'vimpuesto' => $editarvimpuesto,
                                                                                                                'estado' => $editarestado,
                                                                                                                'seccion' => $editarseccion,
                                                                                                                'clase' => $editarclase,
                                                                                                                'placa' => $editarplaca,
                                                                                                                'modelo' => $editarmodelo,
                                                                                                                'marca' => $editarmarca,
                                                                                                                'color' => $editarcolor,
                                                                                                                'capacidad' => $editarcapacidad,
                                                                                                                'cilindraje' => $editarcilindraje,
                                                                                                                'combustible' => $editarcombustible,
                                                                                                                'avaluo' => $editaravaluo,
                                                                                                                'tcaja' => $editartcaja,
                                                                                                                'nmotor' => $editarnmotor,
                                                                                                                'nserie' => $editarnserie,
                                                                                                                'nchasis' => $editarnchasis,
                                                                                                                'stp' => $nombretpropiedad,
                                                                                                                'srt' => $nombrert,
                                                                                                                'sff' => $nombreff,
                                                                                                                'fmodificacion' => $hoy
                                                                                                            ];
                                                                                                            //Actualizamos los datos en la tabla
                                                                                                            $vehiculos_db->update($id,$datos);
                                                                                                            // Creamos un Array con el valor REGISTRADO!
                                                                                                            $resultado['estado']="EDITADO";
                                                                                                            // Retornamos los valores al ajax
                                                                                                            echo json_encode($resultado);   
                                                                                                        }else
                                                                                                        {
                                                                                                            if (($ext=="pdf") && ($ext1=="") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="pdf") && ($ext5==""))
                                                                                                            {
                                                                                                                //Eliminamos el archivo que existe de la variable $foto
                                                                                                                unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                                unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                //Muevo el archivo y le doy nombre
                                                                                                                $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                                $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                //instanciamos la tabla VehiculosModel 
                                                                                                                $vehiculos_db = new VehiculosModel();    
                                                                                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                $datos=[
                                                                                                                    'propietario' => $editarpropietario,
                                                                                                                    'identificacion' => $editarid,
                                                                                                                    'tpropiedad' => $editartpropiedad,
                                                                                                                    'vsoat' => $editarvsoat,
                                                                                                                    'vtmecanica' => $editarvtm,
                                                                                                                    'vimpuesto' => $editarvimpuesto,
                                                                                                                    'estado' => $editarestado,
                                                                                                                    'seccion' => $editarseccion,
                                                                                                                    'clase' => $editarclase,
                                                                                                                    'placa' => $editarplaca,
                                                                                                                    'modelo' => $editarmodelo,
                                                                                                                    'marca' => $editarmarca,
                                                                                                                    'color' => $editarcolor,
                                                                                                                    'capacidad' => $editarcapacidad,
                                                                                                                    'cilindraje' => $editarcilindraje,
                                                                                                                    'combustible' => $editarcombustible,
                                                                                                                    'avaluo' => $editaravaluo,
                                                                                                                    'tcaja' => $editartcaja,
                                                                                                                    'nmotor' => $editarnmotor,
                                                                                                                    'nserie' => $editarnserie,
                                                                                                                    'nchasis' => $editarnchasis,
                                                                                                                    'stp' => $nombretpropiedad,
                                                                                                                    'si' => $nombresi,
                                                                                                                    'sff' => $nombreff,
                                                                                                                    'fmodificacion' => $hoy
                                                                                                                ];
                                                                                                                //Actualizamos los datos en la tabla
                                                                                                                $vehiculos_db->update($id,$datos);
                                                                                                                // Creamos un Array con el valor REGISTRADO!
                                                                                                                $resultado['estado']="EDITADO";
                                                                                                                // Retornamos los valores al ajax
                                                                                                                echo json_encode($resultado);   
                                                                                                            }else
                                                                                                            {
                                                                                                                if (($ext=="") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                                                {
                                                                                                                    //Eliminamos el archivo que existe de la variable $foto
                                                                                                                    unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                                    unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                                    unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                    //Muevo el archivo y le doy nombre
                                                                                                                    $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                                    $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                                    $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                    //instanciamos la tabla VehiculosModel 
                                                                                                                    $vehiculos_db = new VehiculosModel();    
                                                                                                                    //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                    $datos=[
                                                                                                                        'propietario' => $editarpropietario,
                                                                                                                        'identificacion' => $editarid,
                                                                                                                        'tpropiedad' => $editartpropiedad,
                                                                                                                        'vsoat' => $editarvsoat,
                                                                                                                        'vtmecanica' => $editarvtm,
                                                                                                                        'vimpuesto' => $editarvimpuesto,
                                                                                                                        'estado' => $editarestado,
                                                                                                                        'seccion' => $editarseccion,
                                                                                                                        'clase' => $editarclase,
                                                                                                                        'placa' => $editarplaca,
                                                                                                                        'modelo' => $editarmodelo,
                                                                                                                        'marca' => $editarmarca,
                                                                                                                        'color' => $editarcolor,
                                                                                                                        'capacidad' => $editarcapacidad,
                                                                                                                        'cilindraje' => $editarcilindraje,
                                                                                                                        'combustible' => $editarcombustible,
                                                                                                                        'avaluo' => $editaravaluo,
                                                                                                                        'tcaja' => $editartcaja,
                                                                                                                        'nmotor' => $editarnmotor,
                                                                                                                        'nserie' => $editarnserie,
                                                                                                                        'nchasis' => $editarnchasis,
                                                                                                                        'ssoat' => $nombresoat,
                                                                                                                        'srt' => $nombrert,
                                                                                                                        'sff' => $nombreff,
                                                                                                                        'fmodificacion' => $hoy
                                                                                                                    ];
                                                                                                                    //Actualizamos los datos en la tabla
                                                                                                                    $vehiculos_db->update($id,$datos);
                                                                                                                    // Creamos un Array con el valor REGISTRADO!
                                                                                                                    $resultado['estado']="EDITADO";
                                                                                                                    // Retornamos los valores al ajax
                                                                                                                    echo json_encode($resultado);   
                                                                                                                }else
                                                                                                                {
                                                                                                                    if (($ext=="") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="pdf") && ($ext5==""))
                                                                                                                    {
                                                                                                                        //Eliminamos el archivo que existe de la variable $foto
                                                                                                                        unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                                        unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                        unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                        //Muevo el archivo y le doy nombre
                                                                                                                        $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                                        $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                        $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                        //instanciamos la tabla VehiculosModel 
                                                                                                                        $vehiculos_db = new VehiculosModel();    
                                                                                                                        //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                        $datos=[
                                                                                                                            'propietario' => $editarpropietario,
                                                                                                                            'identificacion' => $editarid,
                                                                                                                            'tpropiedad' => $editartpropiedad,
                                                                                                                            'vsoat' => $editarvsoat,
                                                                                                                            'vtmecanica' => $editarvtm,
                                                                                                                            'vimpuesto' => $editarvimpuesto,
                                                                                                                            'estado' => $editarestado,
                                                                                                                            'seccion' => $editarseccion,
                                                                                                                            'clase' => $editarclase,
                                                                                                                            'placa' => $editarplaca,
                                                                                                                            'modelo' => $editarmodelo,
                                                                                                                            'marca' => $editarmarca,
                                                                                                                            'color' => $editarcolor,
                                                                                                                            'capacidad' => $editarcapacidad,
                                                                                                                            'cilindraje' => $editarcilindraje,
                                                                                                                            'combustible' => $editarcombustible,
                                                                                                                            'avaluo' => $editaravaluo,
                                                                                                                            'tcaja' => $editartcaja,
                                                                                                                            'nmotor' => $editarnmotor,
                                                                                                                            'nserie' => $editarnserie,
                                                                                                                            'nchasis' => $editarnchasis,
                                                                                                                            'ssoat' => $nombresoat,
                                                                                                                            'si' => $nombresi,
                                                                                                                            'sff' => $nombreff,
                                                                                                                            'fmodificacion' => $hoy
                                                                                                                        ];
                                                                                                                        //Actualizamos los datos en la tabla
                                                                                                                        $vehiculos_db->update($id,$datos);
                                                                                                                        // Creamos un Array con el valor REGISTRADO!
                                                                                                                        $resultado['estado']="EDITADO";
                                                                                                                        // Retornamos los valores al ajax
                                                                                                                        echo json_encode($resultado);   
                                                                                                                    }else
                                                                                                                    {
                                                                                                                        if (($ext=="") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="pdf") && ($ext5==""))
                                                                                                                        {
                                                                                                                            //Eliminamos el archivo que existe de la variable $foto
                                                                                                                            unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                                            unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                            unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                            //Muevo el archivo y le doy nombre
                                                                                                                            $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                                            $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                            $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                            //instanciamos la tabla VehiculosModel 
                                                                                                                            $vehiculos_db = new VehiculosModel();    
                                                                                                                            //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                            $datos=[
                                                                                                                                'propietario' => $editarpropietario,
                                                                                                                                'identificacion' => $editarid,
                                                                                                                                'tpropiedad' => $editartpropiedad,
                                                                                                                                'vsoat' => $editarvsoat,
                                                                                                                                'vtmecanica' => $editarvtm,
                                                                                                                                'vimpuesto' => $editarvimpuesto,
                                                                                                                                'estado' => $editarestado,
                                                                                                                                'seccion' => $editarseccion,
                                                                                                                                'clase' => $editarclase,
                                                                                                                                'placa' => $editarplaca,
                                                                                                                                'modelo' => $editarmodelo,
                                                                                                                                'marca' => $editarmarca,
                                                                                                                                'color' => $editarcolor,
                                                                                                                                'capacidad' => $editarcapacidad,
                                                                                                                                'cilindraje' => $editarcilindraje,
                                                                                                                                'combustible' => $editarcombustible,
                                                                                                                                'avaluo' => $editaravaluo,
                                                                                                                                'tcaja' => $editartcaja,
                                                                                                                                'nmotor' => $editarnmotor,
                                                                                                                                'nserie' => $editarnserie,
                                                                                                                                'nchasis' => $editarnchasis,
                                                                                                                                'srt' => $nombrert,
                                                                                                                                'si' => $nombresi,
                                                                                                                                'sff' => $nombreff,
                                                                                                                                'fmodificacion' => $hoy
                                                                                                                            ];
                                                                                                                            //Actualizamos los datos en la tabla
                                                                                                                            $vehiculos_db->update($id,$datos);
                                                                                                                            // Creamos un Array con el valor REGISTRADO!
                                                                                                                            $resultado['estado']="EDITADO";
                                                                                                                            // Retornamos los valores al ajax
                                                                                                                            echo json_encode($resultado);   
                                                                                                                        }else
                                                                                                                        {
                                                                                                                            if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="") && ($ext4=="pdf") && ($ext5==""))
                                                                                                                            {
                                                                                                                                //Eliminamos el archivo que existe de la variable $foto
                                                                                                                                unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                                                unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                                                unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                                                unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                                //Muevo el archivo y le doy nombre
                                                                                                                                $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                                                $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                                                $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                                                $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                                //instanciamos la tabla VehiculosModel 
                                                                                                                                $vehiculos_db = new VehiculosModel();    
                                                                                                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                                $datos=[
                                                                                                                                    'propietario' => $editarpropietario,
                                                                                                                                    'identificacion' => $editarid,
                                                                                                                                    'tpropiedad' => $editartpropiedad,
                                                                                                                                    'vsoat' => $editarvsoat,
                                                                                                                                    'vtmecanica' => $editarvtm,
                                                                                                                                    'vimpuesto' => $editarvimpuesto,
                                                                                                                                    'estado' => $editarestado,
                                                                                                                                    'seccion' => $editarseccion,
                                                                                                                                    'clase' => $editarclase,
                                                                                                                                    'placa' => $editarplaca,
                                                                                                                                    'modelo' => $editarmodelo,
                                                                                                                                    'marca' => $editarmarca,
                                                                                                                                    'color' => $editarcolor,
                                                                                                                                    'capacidad' => $editarcapacidad,
                                                                                                                                    'cilindraje' => $editarcilindraje,
                                                                                                                                    'combustible' => $editarcombustible,
                                                                                                                                    'avaluo' => $editaravaluo,
                                                                                                                                    'tcaja' => $editartcaja,
                                                                                                                                    'nmotor' => $editarnmotor,
                                                                                                                                    'nserie' => $editarnserie,
                                                                                                                                    'nchasis' => $editarnchasis,
                                                                                                                                    'stp' => $nombretpropiedad,
                                                                                                                                    'ssoat' => $nombresoat,
                                                                                                                                    'srt' => $nombrert,
                                                                                                                                    'sff' => $nombreff,
                                                                                                                                    'fmodificacion' => $hoy
                                                                                                                                ];
                                                                                                                                //Actualizamos los datos en la tabla
                                                                                                                                $vehiculos_db->update($id,$datos);
                                                                                                                                // Creamos un Array con el valor REGISTRADO!
                                                                                                                                $resultado['estado']="EDITADO";
                                                                                                                                // Retornamos los valores al ajax
                                                                                                                                echo json_encode($resultado);   
                                                                                                                            }else
                                                                                                                            {
                                                                                                                                if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="") && ($ext3=="pdf") && ($ext4=="pdf")  && ($ext5==""))
                                                                                                                                {
                                                                                                                                    //Eliminamos el archivo que existe de la variable $foto
                                                                                                                                    unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                                                    unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                                                    unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                                    unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                                    //Muevo el archivo y le doy nombre
                                                                                                                                    $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                                                    $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                                                    $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                                    $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                                    //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                                    //instanciamos la tabla VehiculosModel 
                                                                                                                                    $vehiculos_db = new VehiculosModel();    
                                                                                                                                    //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                                    $datos=[
                                                                                                                                        'propietario' => $editarpropietario,
                                                                                                                                        'identificacion' => $editarid,
                                                                                                                                        'tpropiedad' => $editartpropiedad,
                                                                                                                                        'vsoat' => $editarvsoat,
                                                                                                                                        'vtmecanica' => $editarvtm,
                                                                                                                                        'vimpuesto' => $editarvimpuesto,
                                                                                                                                        'estado' => $editarestado,
                                                                                                                                        'seccion' => $editarseccion,
                                                                                                                                        'clase' => $editarclase,
                                                                                                                                        'placa' => $editarplaca,
                                                                                                                                        'modelo' => $editarmodelo,
                                                                                                                                        'marca' => $editarmarca,
                                                                                                                                        'color' => $editarcolor,
                                                                                                                                        'capacidad' => $editarcapacidad,
                                                                                                                                        'cilindraje' => $editarcilindraje,
                                                                                                                                        'combustible' => $editarcombustible,
                                                                                                                                        'avaluo' => $editaravaluo,
                                                                                                                                        'tcaja' => $editartcaja,
                                                                                                                                        'nmotor' => $editarnmotor,
                                                                                                                                        'nserie' => $editarnserie,
                                                                                                                                        'nchasis' => $editarnchasis,
                                                                                                                                        'stp' => $nombretpropiedad,
                                                                                                                                        'ssoat' => $nombresoat,
                                                                                                                                        'si' => $nombresi,
                                                                                                                                        'sff' => $nombreff,
                                                                                                                                        'fmodificacion' => $hoy
                                                                                                                                    ];
                                                                                                                                    //Actualizamos los datos en la tabla
                                                                                                                                    $vehiculos_db->update($id,$datos);
                                                                                                                                    // Creamos un Array con el valor REGISTRADO!
                                                                                                                                    $resultado['estado']="EDITADO";
                                                                                                                                    // Retornamos los valores al ajax
                                                                                                                                    echo json_encode($resultado);   
                                                                                                                                }else
                                                                                                                                {
                                                                                                                                    if (($ext=="pdf") && ($ext1=="") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="pdf")  && ($ext5==""))
                                                                                                                                    {
                                                                                                                                        //Eliminamos el archivo que existe de la variable $foto
                                                                                                                                        unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                                                        unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                                                        unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                                        unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                                        //Muevo el archivo y le doy nombre
                                                                                                                                        $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                                                        $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                                                        $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                                        $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                                        //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                                        //instanciamos la tabla VehiculosModel 
                                                                                                                                        $vehiculos_db = new VehiculosModel();    
                                                                                                                                        //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                                        $datos=[
                                                                                                                                            'propietario' => $editarpropietario,
                                                                                                                                            'identificacion' => $editarid,
                                                                                                                                            'tpropiedad' => $editartpropiedad,
                                                                                                                                            'vsoat' => $editarvsoat,
                                                                                                                                            'vtmecanica' => $editarvtm,
                                                                                                                                            'vimpuesto' => $editarvimpuesto,
                                                                                                                                            'estado' => $editarestado,
                                                                                                                                            'seccion' => $editarseccion,
                                                                                                                                            'clase' => $editarclase,
                                                                                                                                            'placa' => $editarplaca,
                                                                                                                                            'modelo' => $editarmodelo,
                                                                                                                                            'marca' => $editarmarca,
                                                                                                                                            'color' => $editarcolor,
                                                                                                                                            'capacidad' => $editarcapacidad,
                                                                                                                                            'cilindraje' => $editarcilindraje,
                                                                                                                                            'combustible' => $editarcombustible,
                                                                                                                                            'avaluo' => $editaravaluo,
                                                                                                                                            'tcaja' => $editartcaja,
                                                                                                                                            'nmotor' => $editarnmotor,
                                                                                                                                            'nserie' => $editarnserie,
                                                                                                                                            'nchasis' => $editarnchasis,
                                                                                                                                            'stp' => $nombretpropiedad,
                                                                                                                                            'srt' => $nombrert,
                                                                                                                                            'si' => $nombresi,
                                                                                                                                            'sff' => $nombreff,
                                                                                                                                            'fmodificacion' => $hoy
                                                                                                                                        ];
                                                                                                                                        //Actualizamos los datos en la tabla
                                                                                                                                        $vehiculos_db->update($id,$datos);
                                                                                                                                        // Creamos un Array con el valor REGISTRADO!
                                                                                                                                        $resultado['estado']="EDITADO";
                                                                                                                                        // Retornamos los valores al ajax
                                                                                                                                        echo json_encode($resultado);   
                                                                                                                                    }else
                                                                                                                                    {
                                                                                                                                        if (($ext=="") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="pdf") && ($ext5==""))
                                                                                                                                        {
                                                                                                                                            //Eliminamos el archivo que existe de la variable $foto
                                                                                                                                            unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                                                            unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                                                            unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                                            unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                                            //Muevo el archivo y le doy nombre
                                                                                                                                            $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                                                            $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                                                            $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                                            $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                                            //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                                            //instanciamos la tabla VehiculosModel 
                                                                                                                                            $vehiculos_db = new VehiculosModel();    
                                                                                                                                            //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                                            $datos=[
                                                                                                                                                'propietario' => $editarpropietario,
                                                                                                                                                'identificacion' => $editarid,
                                                                                                                                                'tpropiedad' => $editartpropiedad,
                                                                                                                                                'vsoat' => $editarvsoat,
                                                                                                                                                'vtmecanica' => $editarvtm,
                                                                                                                                                'vimpuesto' => $editarvimpuesto,
                                                                                                                                                'estado' => $editarestado,
                                                                                                                                                'seccion' => $editarseccion,
                                                                                                                                                'clase' => $editarclase,
                                                                                                                                                'placa' => $editarplaca,
                                                                                                                                                'modelo' => $editarmodelo,
                                                                                                                                                'marca' => $editarmarca,
                                                                                                                                                'color' => $editarcolor,
                                                                                                                                                'capacidad' => $editarcapacidad,
                                                                                                                                                'cilindraje' => $editarcilindraje,
                                                                                                                                                'combustible' => $editarcombustible,
                                                                                                                                                'avaluo' => $editaravaluo,
                                                                                                                                                'tcaja' => $editartcaja,
                                                                                                                                                'nmotor' => $editarnmotor,
                                                                                                                                                'nserie' => $editarnserie,
                                                                                                                                                'nchasis' => $editarnchasis,
                                                                                                                                                'ssoat' => $nombresoat,
                                                                                                                                                'srt' => $nombrert,
                                                                                                                                                'si' => $nombresi,
                                                                                                                                                'sff' => $nombreff,
                                                                                                                                                'fmodificacion' => $hoy
                                                                                                                                            ];
                                                                                                                                            //Actualizamos los datos en la tabla
                                                                                                                                            $vehiculos_db->update($id,$datos);
                                                                                                                                            // Creamos un Array con el valor REGISTRADO!
                                                                                                                                            $resultado['estado']="EDITADO";
                                                                                                                                            // Retornamos los valores al ajax
                                                                                                                                            echo json_encode($resultado);   
                                                                                                                                        }else
                                                                                                                                        {
                                                                                                                                            if (($ext=="pdf") && ($ext1=="pdf") && ($ext2=="pdf") && ($ext3=="pdf") && ($ext4=="pdf") && ($ext5==""))
                                                                                                                                            {
                                                                                                                                                //Eliminamos el archivo que existe de la variable $foto
                                                                                                                                                unlink('../public/img/Vehiculos/Tpropiedad/'.$nombretpropiedad);
                                                                                                                                                unlink('../public/img/Vehiculos/Soat/'.$nombresoat);
                                                                                                                                                unlink('../public/img/Vehiculos/Tecnomecanica/'.$nombrert);
                                                                                                                                                unlink('../public/img/Vehiculos/Impuesto/'.$nombresi);
                                                                                                                                                unlink('../public/img/Vehiculos/Ffrontal/'.$nombreff);
                                                                                                                                                //Muevo el archivo y le doy nombre
                                                                                                                                                $file->move(WRITEPATH.'../public/img/Vehiculos/Tpropiedad/',  $nombretpropiedad);
                                                                                                                                                $file1->move(WRITEPATH.'../public/img/Vehiculos/Soat/',  $nombresoat);
                                                                                                                                                $file2->move(WRITEPATH.'../public/img/Vehiculos/Tecnomecanica/',  $nombrert);
                                                                                                                                                $file3->move(WRITEPATH.'../public/img/Vehiculos/Impuesto/',  $nombresi);
                                                                                                                                                $file4->move(WRITEPATH.'../public/img/Vehiculos/Ffrontal/',  $nombreff);
                                                                                                                                                //instanciamos la tabla ConductoresModel y VAConductoresModel
                                                                                                                                                //instanciamos la tabla VehiculosModel 
                                                                                                                                                $vehiculos_db = new VehiculosModel();    
                                                                                                                                                //indicamos los valores que vamos a actualizar por medio de un array
                                                                                                                                                $datos=[
                                                                                                                                                    'propietario' => $editarpropietario,
                                                                                                                                                    'identificacion' => $editarid,
                                                                                                                                                    'tpropiedad' => $editartpropiedad,
                                                                                                                                                    'vsoat' => $editarvsoat,
                                                                                                                                                    'vtmecanica' => $editarvtm,
                                                                                                                                                    'vimpuesto' => $editarvimpuesto,
                                                                                                                                                    'estado' => $editarestado,
                                                                                                                                                    'seccion' => $editarseccion,
                                                                                                                                                    'clase' => $editarclase,
                                                                                                                                                    'placa' => $editarplaca,
                                                                                                                                                    'modelo' => $editarmodelo,
                                                                                                                                                    'marca' => $editarmarca,
                                                                                                                                                    'color' => $editarcolor,
                                                                                                                                                    'capacidad' => $editarcapacidad,
                                                                                                                                                    'cilindraje' => $editarcilindraje,
                                                                                                                                                    'combustible' => $editarcombustible,
                                                                                                                                                    'avaluo' => $editaravaluo,
                                                                                                                                                    'tcaja' => $editartcaja,
                                                                                                                                                    'nmotor' => $editarnmotor,
                                                                                                                                                    'nserie' => $editarnserie,
                                                                                                                                                    'nchasis' => $editarnchasis,
                                                                                                                                                    'stp' => $nombretpropiedad,
                                                                                                                                                    'ssoat' => $nombresoat,
                                                                                                                                                    'srt' => $nombrert,
                                                                                                                                                    'si' => $nombresi,
                                                                                                                                                    'sff' => $nombreff,
                                                                                                                                                    'fmodificacion' => $hoy
                                                                                                                                                ];
                                                                                                                                                //Actualizamos los datos en la tabla
                                                                                                                                                $vehiculos_db->update($id,$datos);
                                                                                                                                                // Creamos un Array con el valor REGISTRADO!
                                                                                                                                                $resultado['estado']="EDITADO";
                                                                                                                                                // Retornamos los valores al ajax
                                                                                                                                                echo json_encode($resultado);   
                                                                                                                                            }
                                                                                                                                        }
                                                                                                                                    }
                                                                                                                                }
                                                                                                                            }
                                                                                                                        }
                                                                                                                    }
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }   
                                                }
                                            }
                                        }
                                    }      
                                    
                                }
                            }
                        } 
                    }
                }
            }

        //Fin METODOS DE REGISTRO

        // METODOS DE CONSULTA	
            // metodo que  consulta todos los vehiculos y los inserta en la tabla de la pagina M.php
            public function ConsultarVehiculos()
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
                    $lista = $lista.'<li class="page-item"><a style="color:white;" class="page-link  botones_naranjas " href="javascript:ConsultarVehiculos('.($pagina_actual-1).');">Anterior</a></i>';
                        
                }
                for ($i=1; $i <= $numero_paginas ; $i++) { 
                    //imprimimos la cantidad de botones de acuerdo a la cantidad de registros que queramos mostrar
                    if ($i == $pagina_actual) {
                        $lista = $lista.'<li class=" page-item active "  aria-current="page"><a class="page-link  botones_naranjas bordes_naranjas "href="javascript:ConsultarVehiculos('.$i.');">'.$i.'</a></i>';
                    }else{
                        $lista = $lista.'<li class="page-item bordes_naranjas"><a style="color:black;" class="page-link  bordes_naranjas" href="javascript:ConsultarVehiculos('.$i.');">'.$i.'</a></i>';

                    }
                }
                if ($pagina_actual < $numero_paginas) {
                    $lista = $lista.'<li class="page-item"><a style="color:white;" class="botones_naranjas bordes_naranjas page-link  " href="javascript:ConsultarVehiculos('.($pagina_actual+1).');">Siguiente</a></i>';
                    //si la pagina actual es mayor al numero de paginas entonces mostramos el boton de siguiente
                }

                if ($pagina_actual < 1) {
                    $limite = 0;
                }else{
                    $limite = $nmostrar*($pagina_actual-1);
                }
                //Ordenar por cedula de manera descendente.
                $vehiculos_db->orderBy('id');
                //ealizamos la consulta y mostramos el tamaño total de los registros
                $consulta = $vehiculos_db->limit($nmostrar,$limite)->find();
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
            // metodo que  consulta todos los conductores y los inserta en el select 
            public function ConsultarConductores()
            {
                
                $conductores_db = new ConductoresModel();
                $consulta = $conductores_db->find();
                if (sizeof($consulta)>0) {

                    $data['resultado'] = $consulta;
                    $data['estado'] = "OK##ENCONTRADOS";
                    
                    return json_encode($data);
                }else{
                    $data['estado'] = "ERROR##UNDEFINED";
                    return json_encode($data);
                
                }
                
            }
            // Metodo que consulta el Documento que se envie por POST para descargar
            public function ConsultarDoc()
            {
                // asignamos valores que se van a usar en el metod enviados desde el ajax
                $iddocumento = $this->request->getPostGet('documento_detalles');
                //instanciamos la tabla que vamos a usar de la bd.
                $vehiculos_db = new VehiculosModel();
                //$persona_db->select('personas.*');
                $resultado = $vehiculos_db->where('id',$iddocumento)->findAll();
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
                $vehiculos_db = new VehiculosModel();
                //Buscamos coincidencias en los datos en la tabla.	
                $vehiculos_db->like('placa',$dato_buscar);
                //Traemos todos los datos encontrados y lo guardamos en la variable
                $retornar = $vehiculos_db->find();
                //Realizamos una condicion para validar los elementos encontrados
                if (sizeof($retornar)>0) {
                    unset($retornar['id']);
                    unset($retornar['propietario']);
                    unset($retornar['identificacion']);
                    unset($retornar['tpropiedad']);
                    unset($retornar['vsoat']);
                    unset($retornar['vtmecanica']);
                    unset($retornar['vimpuesto']);
                    unset($retornar['estado']);
                    unset($retornar['seccion']);
                    unset($retornar['clase']);
                    unset($retornar['placa']);
                    unset($retornar['modelo']);
                    unset($retornar['marca']);
                    unset($retornar['color']);
                    unset($retornar['capacidad']);
                    unset($retornar['cilindraje']);
                    unset($retornar['combustible']);
                    unset($retornar['avaluo']);
                    unset($retornar['tcaja']);
                    unset($retornar['nmotor']);
                    unset($retornar['nserie']);
                    unset($retornar['nchasis']);
                    unset($retornar['idconductor']);
                    unset($retornar['stp']);
                    unset($retornar['ssoat']);
                    unset($retornar['srt']);
                    unset($retornar['sff']);
                    unset($retornar['sfl']);
                    unset($retornar['si']);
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
                $vehiculos_db = new VehiculosModel();
                //$persona_db->select('personas.*');
                $resultado = $vehiculos_db->where('id',$iddocumento)->findAll();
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