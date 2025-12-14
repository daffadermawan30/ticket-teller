<?php

namespace App\Repositories;

use App\Models\UserModel;

class UserRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new UserModel());
    }

    public function findByUsername(string $username): ?array
    {
        return $this->model->where('username', $username)->first();
    }

    public function findByEmail(string $email): ?array
    {
        return $this->model->where('email', $email)->first();
    }

    public function getActiveUsers(): array
    {
        return $this->model->where('status', 'active')->findAll();
    }
}
