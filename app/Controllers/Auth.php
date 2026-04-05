<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function index()
    {
        $profileModel = model('App\\Models\\ProfileModel');
        $data = [
            'profile' => $profileModel->first() ?: [
                'company_name' => 'US Creative'
            ]
        ];

        return view('auth/login', $data);
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // HARDCODE credentials - PLAIN TEXT for demo
        if ($username == 'admin' && $password == 'admin123') {
            session()->set([
                'isLoggedIn' => true,
                'username' => $username
            ]);
            return redirect()->to('/admin');
        }

        session()->setFlashdata('error', 'Username atau Password Salah!');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url());
    }
}
