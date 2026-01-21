<?php namespace App\Models;

    Use CodeIgniter\Model;

    class VehiculosModel extends Model{

        protected $table      = 'vehiculos';
        protected $primaryKey = 'id';
    
        protected $returnType     = 'array';
        protected $useSoftDeletes = false;
    
        protected $allowedFields = ['id', 'propietario', 'identificacion', 'tpropiedad', 'vsoat', 'vtmecanica', 'vimpuesto', 'estado', 'seccion', 'clase', 'placa', 'modelo','marca','color','capacidad','cilindraje','combustible','avaluo','tcaja','nmotor','nserie','nchasis','stp', 'srt', 'ssoat','si', 'sff', 'sfl','fcreacion', 'fmodificacion', 'idconductor'];
    
        protected $useTimestamps = false;
        protected $createdField  = 'created_at';
        protected $updatedField  = 'updated_at';
        //protected $deletedField  = 'deleted_at';
    
        protected $validationRules    = [];
        protected $validationMessages = [];
        protected $skipValidation     = false;
        
    }