<?php namespace App\Models;

    use CodeIgniter\Model;

    class MantenimientosModel extends Model
    {
        protected $table      = 'mantenimientos';
        protected $primaryKey = 'idmantenimientos';

        protected $returnType     = 'array';
        protected $useSoftDeletes = false;

        protected $allowedFields = ['idmantenimientos','facturam', 'cantidad', 'placa', 'tipo',  'fecha', 'revisado', 'detalle','iva', 'vunitario','vtotal', 'totalfactura'];

        protected $useTimestamps = false;
        protected $createdField  = 'created_at';
        protected $updatedField  = 'updated_at';
        //protected $deletedField  = 'deleted_at';

        protected $validationRules    = [];
        protected $validationMessages = [];
        protected $skipValidation     = false;
    }