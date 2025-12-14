<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'transaction_code', 'transaction_type', 'user_id',
        'customer_name', 'customer_email', 'customer_phone',
        'subtotal', 'tax_amount', 'discount_amount', 'total_amount',
        'payment_method', 'payment_proof_path', 'status', 'notes',
        'transaction_date', 'created_at', 'updated_at', 'payment_proof_path' // <--- WAJIB ADA INI
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateTransactionCode(string $type = 'TXN'): string
    {
        $prefix = strtoupper(substr($type, 0, 3));
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return "{$prefix}-{$date}-{$random}";
    }

    public function getWithUser()
    {
        return $this->select('transactions.*, users.username, users.full_name as cashier_name')
                    ->join('users', 'users.id = transactions.user_id', 'left')
                    ->findAll();
    }

    public function getByDateRange(string $startDate, string $endDate)
    {
        return $this->where('transaction_date >=', $startDate)
                    ->where('transaction_date <=', $endDate)
                    ->findAll();
    }

    public function getByType(string $type)
    {
        return $this->where('transaction_type', $type)->findAll();
    }
}
