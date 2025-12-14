<?php

namespace App\Repositories;

use App\Models\ProductModel;

class ProductRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new ProductModel());
    }

    public function getWithCategory(): array
    {
        return $this->model->getWithCategory();
    }

    public function getActiveProducts(): array
    {
        return $this->model->where('status', 'active')->findAll();
    }

    public function updateStock(int $productId, int $quantity): bool
    {
        $product = $this->find($productId);
        if ($product) {
            $newStock = $product['stock_quantity'] + $quantity;
            return $this->update($productId, ['stock_quantity' => max(0, $newStock)]);
        }
        return false;
    }

    public function searchProducts(string $keyword): array
    {
        return $this->model->like('name', $keyword)
                          ->orLike('sku', $keyword)
                          ->orLike('description', $keyword)
                          ->findAll();
    }
}
