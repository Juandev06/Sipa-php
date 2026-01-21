<?php namespace App\Models;

use CodeIgniter\Model;

class CconductorModel extends Model
{
    protected $table      = 'cconductor';
    protected $primaryKey = 'idcconductor';

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['idcconductor', 'placa', 'conductor', 'fecha'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
