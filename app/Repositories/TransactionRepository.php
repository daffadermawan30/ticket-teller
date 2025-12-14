<?php

namespace App\Repositories;

use App\Models\TransactionModel;
use App\Models\TransactionItemModel;

class TransactionRepository extends BaseRepository
{
    protected TransactionItemModel $itemModel;

    public function __construct()
    {
        parent::__construct(new TransactionModel());
        $this->itemModel = new TransactionItemModel();
    }

    public function createWithItems(array $transactionData, array $items): int|bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $transactionData['transaction_code'] = $this->model->generateTransactionCode($transactionData['transaction_type'] ?? 'TXN');
        $transactionData['transaction_date'] = date('Y-m-d H:i:s');
        $transactionId = $this->model->insert($transactionData);

        if ($transactionId && !empty($items)) {
            foreach ($items as $item) {
                $item['transaction_id'] = $transactionId;
                $item['created_at'] = date('Y-m-d H:i:s');
                $this->itemModel->insert($item);
            }
        }

        $db->transComplete();

        return $db->transStatus() ? $transactionId : false;
    }

    public function getByDateRange(string $startDate, string $endDate): array
    {
        return $this->model->where('transaction_date >=', $startDate . ' 00:00:00')
                          ->where('transaction_date <=', $endDate . ' 23:59:59')
                          ->findAll();
    }

    public function getByType(string $type): array
    {
        return $this->model->where('transaction_type', $type)->findAll();
    }

    public function getWithFilters(array $filters): array
    {
        $builder = $this->model->builder();
        $builder->select('transactions.*, users.full_name as cashier_name');
        $builder->join('users', 'users.id = transactions.user_id', 'left');

        if (!empty($filters['start_date'])) {
            $builder->where('transaction_date >=', $filters['start_date'] . ' 00:00:00');
        }
        if (!empty($filters['end_date'])) {
            $builder->where('transaction_date <=', $filters['end_date'] . ' 23:59:59');
        }
        if (!empty($filters['transaction_type'])) {
            $builder->where('transaction_type', $filters['transaction_type']);
        }
        if (!empty($filters['status'])) {
            $builder->where('transactions.status', $filters['status']);
        }
        if (!empty($filters['customer_name'])) {
            $builder->like('customer_name', $filters['customer_name']);
        }

        $builder->orderBy('transaction_date', 'DESC');
        return $builder->get()->getResultArray();
    }

    public function getItems(int $transactionId): array
    {
        return $this->itemModel->getByTransaction($transactionId);
    }

    public function getDashboardStats(): array
    {
        $today = date('Y-m-d');
        $todayTransactions = $this->model->where('DATE(transaction_date)', $today)->countAllResults();
        $todayRevenue = $this->model->selectSum('total_amount')
                                    ->where('DATE(transaction_date)', $today)
                                    ->where('status', 'completed')
                                    ->first();
        
        $monthStart = date('Y-m-01');
        $monthTransactions = $this->model->where('transaction_date >=', $monthStart)->countAllResults();
        $monthRevenue = $this->model->selectSum('total_amount')
                                    ->where('transaction_date >=', $monthStart)
                                    ->where('status', 'completed')
                                    ->first();

        return [
            'today_transactions' => $todayTransactions,
            'today_revenue' => $todayRevenue['total_amount'] ?? 0,
            'month_transactions' => $monthTransactions,
            'month_revenue' => $monthRevenue['total_amount'] ?? 0,
        ];
    }
}
