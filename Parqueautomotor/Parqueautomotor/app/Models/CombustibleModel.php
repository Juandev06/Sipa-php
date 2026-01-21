<?php namespace App\Models;

use CodeIgniter\Model;

class CombustibleModel extends Model
{
    protected $table      = 'combustible';
    protected $primaryKey = 'idcombustible';

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['idcombustible', 'placa', 'fecha', 'tcombustible', 'kilometraje','precio','ngalones', 'total','factura', 'fcreacion'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
