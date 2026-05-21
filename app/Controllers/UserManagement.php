<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserManagement extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Check if current user is admin
     */
    private function isAdmin(): bool
    {
        return session()->get('user_role') === 'admin';
    }

    /**
     * Display list of users (admin only)
     */
    public function index(): string
    {
        if (!$this->isAdmin()) {
            return view('errors/html/error_404', [
                'title' => 'Not Found',
                'message' => 'Page not found'
            ]);
        }

        $users = $this->userModel->findAll();

        return view('user_management/index', [
            'title' => 'User Management',
            'users' => $users
        ]);
    }

    /**
     * Show form to create new user
     */
    public function create(): string
    {
        if (!$this->isAdmin()) {
            return view('errors/html/error_404', [
                'title' => 'Not Found',
                'message' => 'Page not found'
            ]);
        }

        return view('user_management/create', [
            'title' => 'Create New User'
        ]);
    }

    /**
     * Store new user
     */
    public function store()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/')->with('error', 'Unauthorized access');
        }

        $rules = [
            'nama'      => 'required|min_length[3]|max_length[150]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required|in_list[admin,user]',
            'aktif'     => 'permit_empty|in_list[0,1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'      => $this->request->getPost('role') ?? 'user',
            'aktif'     => $this->request->getPost('aktif') ?? 1,
        ];

        $this->userModel->insert($data);

        return redirect()->to('/user-management')->with('success', 'User created successfully');
    }

    /**
     * Show form to edit user
     */
    public function edit($id): string
    {
        if (!$this->isAdmin()) {
            return view('errors/html/error_404', [
                'title' => 'Not Found',
                'message' => 'Page not found'
            ]);
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return view('errors/html/error_404', [
                'title' => 'Not Found',
                'message' => 'User not found'
            ]);
        }

        return view('user_management/edit', [
            'title' => 'Edit User',
            'user' => $user
        ]);
    }

    /**
     * Update user
     */
    public function update($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/')->with('error', 'Unauthorized access');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/user-management')->with('error', 'User not found');
        }

        $rules = [
            'nama'      => 'required|min_length[3]|max_length[150]',
            'email'     => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
            'role'      => 'required|in_list[admin,user]',
            'aktif'     => 'permit_empty|in_list[0,1]'
        ];

        // Password is optional for update
        $password = $this->request->getPost('password');
        if ($password) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
            'aktif'     => $this->request->getPost('aktif') ?? 1,
        ];

        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/user-management')->with('success', 'User updated successfully');
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/')->with('error', 'Unauthorized access');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/user-management')->with('error', 'User not found');
        }

        // Prevent admin from deleting themselves
        if ($id == session()->get('user_id')) {
            return redirect()->to('/user-management')->with('error', 'You cannot delete your own account');
        }

        $this->userModel->delete($id);

        return redirect()->to('/user-management')->with('success', 'User deleted successfully');
    }
}