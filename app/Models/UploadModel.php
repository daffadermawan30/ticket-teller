<?php

namespace App\Models;

use CodeIgniter\Model;

class UploadModel extends Model
{
    protected $table            = 'uploads';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'file_name', 'original_name', 'file_path', 'file_type',
        'file_size', 'related_type', 'related_id', 'uploaded_by', 'created_at'
    ];

    protected $useTimestamps = false;

    public function getByRelated(string $type, int $id)
    {
        return $this->where('related_type', $type)
                    ->where('related_id', $id)
                    ->findAll();
    }
}
