<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;

class Auth extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
    }

    public function login()
    {
        $admins = new AdminUserModel();

        if ($admins->countAllResults() === 0) {
            return redirect()->to(base_url('admin/setup'));
        }

        if (session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin'));
        }

        // CodeIgniter 4.7+: use is('post') instead of comparing getMethod()
        if ($this->request->is('post')) {
            $email = strtolower(trim((string) $this->request->getPost('email')));
            $password = (string) $this->request->getPost('password');

            $admin = $admins
                ->where('email', $email)
                ->where('is_active', 1)
                ->first();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session()->regenerate();

                session()->set([
                    'admin_logged_in' => true,
                    'admin_id'        => (int) $admin['id'],
                    'admin_name'      => $admin['name'],
                    'admin_role'      => $admin['role'],
                ]);

                $admins->update($admin['id'], [
                    'last_login_at' => date('Y-m-d H:i:s'),
                ]);

                return redirect()->to(base_url('admin'));
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        return view('admin/auth/login', [
            'title' => 'Admin Login',
        ]);
    }

    public function setup()
    {
        $admins = new AdminUserModel();

        if ($admins->countAllResults() > 0) {
            return redirect()->to(base_url('admin/login'));
        }

        // CodeIgniter 4.7+: use is('post')
        if ($this->request->is('post')) {
            $rules = [
                'name'             => 'required|min_length[2]|max_length[120]',
                'email'            => 'required|valid_email|max_length[190]',
                'password'         => 'required|min_length[8]',
                'password_confirm' => 'required|matches[password]',
            ];

            if (! $this->validate($rules)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            $data = [
                'name'          => trim((string) $this->request->getPost('name')),
                'email'         => strtolower(trim((string) $this->request->getPost('email'))),
                'password_hash' => password_hash(
                    (string) $this->request->getPost('password'),
                    PASSWORD_DEFAULT
                ),
                'role'          => 'super_admin',
                'is_active'     => 1,
            ];

            $insertId = $admins->insert($data);

            if ($insertId === false) {
                $errors = $admins->errors();

                if (empty($errors)) {
                    $errors = [
                        'database' => 'Admin account could not be saved. Please check the database connection and admin_users table.',
                    ];
                }

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('errors', $errors);
            }

            return redirect()
                ->to(base_url('admin/login'))
                ->with('success', 'Admin account created successfully. Please sign in.');
        }

        return view('admin/auth/setup', [
            'title' => 'Create Admin',
        ]);
    }

    public function logout()
    {
        session()->remove([
            'admin_logged_in',
            'admin_id',
            'admin_name',
            'admin_role',
        ]);

        session()->regenerate();

        return redirect()->to(base_url('admin/login'));
    }
}
