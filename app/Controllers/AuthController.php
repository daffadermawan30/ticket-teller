<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController extends BaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login()
    {
        if ($this->authService->isLoggedIn()) {
            // PERBAIKAN 1: Hapus slash di depan dashboard
            return redirect()->to('dashboard');
        }

        return view('auth/login');
    }

    public function doLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Please fill in all fields');
        }

        $result = $this->authService->login($username, $password);

        if ($result['success']) {
            // LOGIKA BARU: Redirect sesuai Role
            $session = session();
            $role = $session->get('role');

            if ($role === 'conductor') {
                return redirect()->to('gate')->with('success', 'Ready for boarding!');
            }
            
            // Admin & Ticketing ke Dashboard
            return redirect()->to('dashboard')->with('success', 'Welcome back!');
        }

        return redirect()->back()->with('error', $result['message']);
    }

    public function logout()
    {
        $this->authService->logout();
        // PERBAIKAN 3: Hapus slash di depan login
        return redirect()->to('login')->with('success', 'You have been logged out');
    }
}