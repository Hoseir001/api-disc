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

    // === DEBUGGING POINT #1: Cek data input ===
    echo "Mencoba login dengan:<br>";
    echo "Username: " . esc($username) . "<br>";
    echo "Password: " . esc($password) . "<br>";
    echo "<hr>";
    // ===========================================

    $admin = $model->where('username', $username)->first();

    if ($admin) {
        // === DEBUGGING POINT #2: Cek data admin dari DB ===
        echo "Admin ditemukan di database:<br>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
        echo "Password Hash dari DB: " . $admin['password'] . "<br>";
        echo "<hr>";
        // ================================================

        // Verifikasi password
        $passwordVerified = password_verify($password, $admin['password']);

        // === DEBUGGING POINT #3: Cek hasil verifikasi password ===
        echo "Hasil verifikasi password (password_verify):<br>";
        var_dump($passwordVerified); // Ini akan mencetak bool(true) atau bool(false)
        echo "<hr>";
        // ========================================================
        
        if ($passwordVerified) {
            echo "Login BERHASIL! Menyiapkan sesi dan redirect...";
            
            $sessionData = [
                'admin_id'       => $admin['id'],
                'admin_name'     => $admin['name'],
                'admin_username' => $admin['username'],
                'is_admin_logged_in' => TRUE
            ];
            $session->set($sessionData);
            
            // Hentikan eksekusi di sini agar kita bisa lihat output debug
            die(); 
            // return redirect()->to('/admin/dashboard'); // Ini kita matikan sementara
        } else {
            echo "Login GAGAL: Password tidak cocok.";
            die();
        }
    } else {
        echo "Login GAGAL: Username tidak ditemukan di database.";
        die();
    }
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