<?php

namespace App\Repositories;

use CodeIgniter\Model;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id);
    }

    public function findAll(): array
    {
        return $this->model->findAll();
    }

    public function create(array $data): int|string|bool
    {
        return $this->model->insert($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->model->delete($id);
    }

    public function paginate(int $perPage = 10, string $group = 'default'): array
    {
        return $this->model->paginate($perPage, $group);
    }

    public function getPager()
    {
        return $this->model->pager;
    }

    public function search(string $field, string $keyword): array
    {
        return $this->model->like($field, $keyword)->findAll();
    }
}
