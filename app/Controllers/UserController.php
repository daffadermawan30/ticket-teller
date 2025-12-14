<?php

namespace App\Controllers;

use App\Repositories\UserRepository;

class UserController extends BaseController
{
    protected UserRepository $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
    }

    public function index()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'title' => 'Users',
            'user' => $this->getCurrentUser(),
            'users' => $this->userRepo->findAll(),
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $data = [
            'title' => 'Add User',
            'user' => $this->getCurrentUser(),
        ];

        return view('users/create', $data);
    }

    public function store()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'status' => 'active',
        ];

        if ($this->userRepo->create($userData)) {
            return redirect()->to('/users')->with('success', 'User created successfully');
        }

        return redirect()->back()->with('error', 'Failed to create user');
    }

    public function edit($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $user = $this->userRepo->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }

        $data = [
            'title' => 'Edit User',
            'user' => $this->getCurrentUser(),
            'editUser' => $user,
        ];

        return view('users/edit', $data);
    }

    public function update($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->userRepo->update($id, $userData)) {
            return redirect()->to('/users')->with('success', 'User updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update user');
    }

    public function delete($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }

        if ($id == $this->session->get('user_id')) {
            return redirect()->back()->with('error', 'Cannot delete your own account');
        }

        if ($this->userRepo->delete($id)) {
            return redirect()->to('/users')->with('success', 'User deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete user');
    }
}
