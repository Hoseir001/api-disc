<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;

class AuthController extends ResourceController
{
    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function register()
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT)
        ];

        if ($this->model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Registrasi Berhasil']);
        } else {
            return $this->fail('Gagal melakukan registrasi.', 400);
        }
    }

    public function login()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $user = $this->model->where('email', $this->request->getVar('email'))->first();

        if (is_null($user)) {
            return $this->failNotFound('Email tidak ditemukan.');
        }

        if (!password_verify($this->request->getVar('password'), $user['password'])) {
            return $this->fail('Password salah.', 401);
        }

        $response = [
            'status' => 200,
            'message' => 'Login Berhasil',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ];

        return $this->respond($response);
    }
}