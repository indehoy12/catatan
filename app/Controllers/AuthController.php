<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ─── Login ────────────────────────────────────────────────────────────────

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('/'));
        }
        return view('auth/login', ['title' => 'Masuk ke CATAT']);
    }

    public function loginPost()
    {
        $attempts  = session()->get('login_attempts') ?? 0;
        $lockUntil = session()->get('login_lock_until') ?? 0;

        if (time() < $lockUntil) {
            $wait = ceil(($lockUntil - time()) / 60);
            return $this->respond(['success' => false, 'message' => "Terlalu banyak percobaan. Coba lagi dalam {$wait} menit."]);
        }

        $email    = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        if (empty($email) || empty($password)) {
            return $this->respond(['success' => false, 'message' => 'Email dan password wajib diisi.']);
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $attempts++;
            session()->set('login_attempts', $attempts);
            if ($attempts >= 5) {
                session()->set('login_lock_until', time() + 600);
                session()->set('login_attempts', 0);
                return $this->respond(['success' => false, 'message' => 'Terlalu banyak percobaan. Akun dikunci 10 menit.']);
            }
            return $this->respond(['success' => false, 'message' => 'Email atau password salah.']);
        }

        session()->remove('login_attempts');
        session()->remove('login_lock_until');

        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
        ]);

        return $this->respond(['success' => true, 'redirect' => base_url('/')]);
    }

    // ─── Register ─────────────────────────────────────────────────────────────

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('/'));
        }
        return view('auth/register', ['title' => 'Daftar Akun CATAT']);
    }

    public function registerPost()
    {
        $name     = trim($this->request->getPost('name'));
        $email    = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
            return $this->respond(['success' => false, 'message' => 'Semua field wajib diisi.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->respond(['success' => false, 'message' => 'Format email tidak valid.']);
        }
        if (strlen($password) < 6) {
            return $this->respond(['success' => false, 'message' => 'Password minimal 6 karakter.']);
        }
        if ($password !== $confirm) {
            return $this->respond(['success' => false, 'message' => 'Konfirmasi password tidak cocok.']);
        }
        if ($this->userModel->emailExists($email)) {
            return $this->respond(['success' => false, 'message' => 'Email sudah terdaftar.']);
        }

        $this->userModel->insert([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $this->respond([
            'success'  => true,
            'message'  => 'Akun berhasil dibuat! Silakan masuk.',
            'redirect' => base_url('auth/login'),
        ]);
    }

    // ─── Forgot Password ──────────────────────────────────────────────────────

    public function forgot()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('/'));
        }
        return view('auth/forgot', ['title' => 'Lupa Password — CATAT']);
    }

    public function forgotPost()
    {
        $email = trim($this->request->getPost('email'));

        if (empty($email)) {
            return $this->respond(['success' => false, 'message' => 'Email wajib diisi.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->respond(['success' => false, 'message' => 'Format email tidak valid.']);
        }

        $exists = $this->userModel->emailExists($email);

        if (!$exists) {
            return $this->respond([
                'success' => true,
                'message' => 'Jika email tersebut terdaftar, kamu akan diarahkan untuk membuat password baru.',
                'redirect' => base_url('auth/forgot'),
            ]);
        }

        return $this->respond([
            'success'  => true,
            'message'  => 'Jika email tersebut terdaftar, kamu akan diarahkan untuk membuat password baru.',
            'redirect' => base_url('auth/reset?email=' . urlencode($email)),
        ]);
    }

    // ─── Reset Password ───────────────────────────────────────────────────────

    public function reset()
    {
        $email = $this->request->getGet('email');

        if (empty($email) || !$this->userModel->emailExists($email)) {
            return redirect()->to(base_url('auth/forgot'));
        }

        return view('auth/reset', [
            'title' => 'Reset Password — CATAT',
            'email' => $email,
        ]);
    }

    public function resetPost()
    {
        $email    = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        if (empty($email) || empty($password) || empty($confirm)) {
            return $this->respond(['success' => false, 'message' => 'Semua field wajib diisi.']);
        }
        if (strlen($password) < 6) {
            return $this->respond(['success' => false, 'message' => 'Password minimal 6 karakter.']);
        }
        if ($password !== $confirm) {
            return $this->respond(['success' => false, 'message' => 'Konfirmasi password tidak cocok.']);
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            return $this->respond(['success' => false, 'message' => 'Email tidak valid.']);
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $this->respond([
            'success'  => true,
            'message'  => 'Password berhasil diperbarui! Silakan masuk.',
            'redirect' => base_url('auth/login'),
        ]);
    }

    // ─── Logout ───────────────────────────────────────────────────────────────

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }

    // ─── Helper ───────────────────────────────────────────────────────────────

    private function respond(array $data)
    {
        return $this->response
            ->setContentType('application/json')
            ->setBody(json_encode($data));
    }
}
