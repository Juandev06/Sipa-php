<?php namespace App\Models;

    Use CodeIgniter\Model;

    class ConductoresModel extends Model{

        protected $table      = 'conductores';
        protected $primaryKey = 'idconductores';
    
        protected $returnType     = 'array';
        protected $useSoftDeletes = false;
    
        protected $allowedFields = ['idconductores', 'nombres', 'apellidos', 'imagenlicencia', 'imagencedula','usuario','usuarioedita', 'fcreacion','fmodificacion', 'cedula', 'estado', 'telefonos', 'felicencia', 'fvlicencia'];
    
        protected $useTimestamps = false;
        protected $createdField  = 'created_at';
        protected $updatedField  = 'updated_at';
        //protected $deletedField  = 'deleted_at';
    
        protected $validationRules    = [];
        protected $validationMessages = [];
        protected $skipValidation     = false;
        
    }