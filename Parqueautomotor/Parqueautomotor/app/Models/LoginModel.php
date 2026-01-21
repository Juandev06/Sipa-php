<?php namespace App\Models;

    Use CodeIgniter\Model;

    class LoginModel extends Model{

        protected $table      = 'usuarios';
        protected $primaryKey = 'id_usuario';
    
        protected $returnType     = 'array';
        protected $useSoftDeletes = false;
    
        protected $allowedFields = ['id_usuario', 'nombres', 'apellidos', 'cedula', 'telefonos', 'email', 'departamento', 'cargo', 'estado', 'password', 'tipo','permisos', 'imagen'];
    
        protected $useTimestamps = false;
        protected $createdField  = 'created_at';
        protected $updatedField  = 'updated_at';
        //protected $deletedField  = 'deleted_at';
    
        protected $validationRules    = [];
        protected $validationMessages = [];
        protected $skipValidation     = false;
        
    }