<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportLogModel extends Model
{
    protected $table            = 'report_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'report_type', 'filters', 'generated_by', 'file_path', 'generated_at'
    ];

    protected $useTimestamps = false;
}
