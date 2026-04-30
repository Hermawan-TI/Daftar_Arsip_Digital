<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        $data = [
            'title' => 'Login Admin',
        ];

        return view('admin/login', $data);
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $this->adminModel->verifyPassword($username, $password);

        if ($admin) {
            session()->set([
                'admin_id' => $admin['id'],
                'admin_username' => $admin['username'],
                'admin_nama' => $admin['nama_lengkap'],
                'admin_role' => $admin['role'],
                'admin_logged_in' => true,
            ]);

            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $admin['nama_lengkap']);
        }

        return redirect()->back()->with('error', 'Username atau password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')->with('success', 'Anda telah logout');
    }

    public function gantiPassword()
    {
        $data = [
            'title' => 'Ganti Password',
        ];

        return view('admin/ganti_password', $data);
    }

    public function prosesGantiPassword()
    {
        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasiPassword = $this->request->getPost('konfirmasi_password');

        if ($passwordBaru !== $konfirmasiPassword) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok');
        }

        $admin = $this->adminModel->find(session()->get('admin_id'));

        if (!password_verify($passwordLama, $admin['password'])) {
            return redirect()->back()->with('error', 'Password lama salah');
        }

        $this->adminModel->update($admin['id'], ['password' => $passwordBaru]);

        return redirect()->back()->with('success', 'Password berhasil diubah');
    }
}
