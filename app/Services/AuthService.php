<?php

namespace App\Services;

class AuthService
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function isLoggedIn(): bool
    {
        return $this->session->has('isLoggedIn');
    }

    public function login(string $username, string $password): array
    {
        // HARDCODED USER UNTUK TES SAJA
        if ($username === 'admin' && $password === 'admin123') {
            $this->session->set([
                'isLoggedIn' => true,
                'username'   => 'admin',
                'role'       => 'admin', // Penting untuk logika redirect controller Anda
                'name'       => 'Administrator'
            ]);
            
            return ['success' => true];
        }

        if ($username === 'conductor' && $password === '12345') {
            $this->session->set([
                'isLoggedIn' => true,
                'username'   => 'conductor',
                'role'       => 'conductor',
                'name'       => 'Pak Kondektur'
            ]);
            
            return ['success' => true];
        }

        return ['success' => false, 'message' => 'Username/Password Salah!'];
    }

    public function logout()
    {
        $this->session->destroy();
    }
}