<?php namespace App\Controllers;
    use App\Models\LoginModel;
    use App\Models\MantenimientosModel;
    use App\Models\conductoresModel;
    

    class RMantenimientos extends BaseController{
        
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
            $mantenimientosdb = new MantenimientosModel();
            $mantenimientos = $mantenimientosdb->findAll();
            //Mostramos la vista menu.php y dentro de ella lo que ahi en la carpeta Admin/Usuario.php
            return view('menu',$datos).view('Administrador/rmantenimientos.php',["mantenimientos"=>$mantenimientos,]);
        }
    }