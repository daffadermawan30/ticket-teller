<?php

namespace App\Services;

use App\Repositories\TransactionRepository;
use App\Repositories\ProductRepository;

class TransactionService
{
    protected TransactionRepository $transactionRepo;
    protected ProductRepository $productRepo;

    public function __construct()
    {
        $this->transactionRepo = new TransactionRepository();
        $this->productRepo = new ProductRepository();
    }

    public function createSale(array $data, array $items): array
    {
        $subtotal = 0;
        $processedItems = [];

        foreach ($items as $item) {
            $product = $this->productRepo->find($item['product_id']);
            if (!$product) {
                return ['success' => false, 'message' => 'Product not found: ' . $item['product_id']];
            }

            if ($product['stock_quantity'] < $item['quantity']) {
                return ['success' => false, 'message' => 'Insufficient stock for: ' . $product['name']];
            }

            $itemSubtotal = $product['price'] * $item['quantity'];
            $subtotal += $itemSubtotal;

            $processedItems[] = [
                'product_id' => $product['id'],
                'item_name' => $product['name'],
                'item_description' => $product['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $product['price'],
                'subtotal' => $itemSubtotal,
            ];
        }

        $taxRate = 0.11;
        $taxAmount = $subtotal * $taxRate;
        $discountAmount = $data['discount_amount'] ?? 0;
        $totalAmount = $subtotal + $taxAmount - $discountAmount;

        $transactionData = [
            'transaction_type' => 'sale',
            'user_id' => $data['user_id'],
            'customer_name' => $data['customer_name'] ?? null,
            'customer_email' => $data['customer_email'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'payment_method' => $data['payment_method'] ?? 'cash',
            'status' => 'completed',
            'notes' => $data['notes'] ?? null,
        ];

        $transactionId = $this->transactionRepo->createWithItems($transactionData, $processedItems);

        if ($transactionId) {
            foreach ($items as $item) {
                $this->productRepo->updateStock($item['product_id'], -$item['quantity']);
            }

            return ['success' => true, 'message' => 'Sale completed', 'transaction_id' => $transactionId];
        }

        return ['success' => false, 'message' => 'Failed to create transaction'];
    }

    public function createRefund(int $originalTransactionId, array $data): array
    {
        $original = $this->transactionRepo->find($originalTransactionId);
        if (!$original) {
            return ['success' => false, 'message' => 'Original transaction not found'];
        }

        $refundData = [
            'transaction_type' => 'refund',
            'user_id' => $data['user_id'],
            'customer_name' => $original['customer_name'],
            'subtotal' => -$data['refund_amount'],
            'total_amount' => -$data['refund_amount'],
            'payment_method' => $original['payment_method'],
            'status' => 'completed',
            'notes' => 'Refund for transaction: ' . $original['transaction_code'] . '. Reason: ' . ($data['reason'] ?? 'N/A'),
        ];

        $transactionId = $this->transactionRepo->create($refundData);

        if ($transactionId) {
            return ['success' => true, 'message' => 'Refund processed', 'transaction_id' => $transactionId];
        }

        return ['success' => false, 'message' => 'Failed to process refund'];
    }

    public function createInventoryAdjustment(array $data): array
    {
        $product = $this->productRepo->find($data['product_id']);
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        $transactionData = [
            'transaction_type' => 'inventory_adjustment',
            'user_id' => $data['user_id'],
            'subtotal' => 0,
            'total_amount' => 0,
            'status' => 'completed',
            'notes' => sprintf(
                'Inventory adjustment for %s. Quantity: %s%d. Reason: %s',
                $product['name'],
                $data['quantity'] > 0 ? '+' : '',
                $data['quantity'],
                $data['reason'] ?? 'N/A'
            ),
        ];

        $items = [[
            'product_id' => $product['id'],
            'item_name' => $product['name'],
            'quantity' => $data['quantity'],
            'unit_price' => 0,
            'subtotal' => 0,
        ]];

        $transactionId = $this->transactionRepo->createWithItems($transactionData, $items);

        if ($transactionId) {
            $this->productRepo->updateStock($data['product_id'], $data['quantity']);
            return ['success' => true, 'message' => 'Inventory adjusted', 'transaction_id' => $transactionId];
        }

        return ['success' => false, 'message' => 'Failed to adjust inventory'];
    }

    public function getTransactions(array $filters = []): array
    {
        return $this->transactionRepo->getWithFilters($filters);
    }

    public function getTransaction(int $id): ?array
    {
        $transaction = $this->transactionRepo->find($id);
        if ($transaction) {
            $transaction['items'] = $this->transactionRepo->getItems($id);
        }
        return $transaction;
    }

    public function getDashboardStats(): array
    {
        return $this->transactionRepo->getDashboardStats();
    }
}
