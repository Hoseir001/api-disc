<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AuthController extends BaseController
{
    /**
     * Menampilkan halaman login admin.
     */
    public function login()
    {
        // Jika admin sudah login, langsung redirect ke dashboard, jangan tampilkan halaman login lagi.
        if (session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }
        
        return view('admin/login');
    }

    /**
     * Memproses data login dari form.
     */
    public function processLogin()
    {
        $session = session();
        $model = new AdminModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $model->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            $sessionData = [
                'admin_id'       => $admin['id'],
                'admin_name'     => $admin['name'],
                'admin_username' => $admin['username'],
                'is_admin_logged_in' => true,
            ];
            $session->set($sessionData);

            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
    }

    /**
     * Menghancurkan sesi dan logout admin.
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')->with('message', 'Anda telah berhasil logout.');
    }
}