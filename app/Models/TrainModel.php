<?php

namespace App\Models;

use CodeIgniter\Model;

class TrainModel extends Model
{
    protected $table            = 'trains';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'train_name', 'train_number', 'capacity', 
        'description', 'status', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
