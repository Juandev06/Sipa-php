<?php namespace App\Controllers;

    use App\Models\LoginModel;

    class Login extends BaseController{
        public function Login()
        {
            return view('Login/login');
        }
        public function Ingreso()
        {
            //tomamos datos enviador por el ajax 
            $cedula = $this->request->getPostGet('dato1');
            $password= $this->request->getPostGet('dato2');
            
            //instanciamos el modelo de la tabla a consultar
            $Login = new LoginModel();
            $LoginUsuario= $Login->where(['cedula'=> $cedula])->find();
            //guardamos la consulta en el arreglo Login Usuario
            if (sizeof($LoginUsuario)>0 && password_verify($password,$LoginUsuario[0]['password'])) {
                //validamos que el arreglo no este vacio para poder proceder
                $LoginUsuario = $LoginUsuario[0];
                //Como traemos todos los datos de nuestra tabla eliminamos completamente el password
                //par evitar infracciones de seguridad
                //creamos la session
                $session=session();
                $this->session->set($LoginUsuario);// creamos la sesion
				
                $datos['estado'] = "OK##DATA";
                $datos['datos'] = $LoginUsuario;
                return json_encode($datos);// enviamos la respuesta json para nuestro ajax
                
            }else{
                $datos['estado'] = "ERROR##INVALIDDATA";
                return json_encode($datos);
            }
        }
        public function cerrarSesion(){
           $session = session();
           // destruye todo lo que hay en nuestra session
           $session->destroy();
           return view('Login/Login');
        }

    }