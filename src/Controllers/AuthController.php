<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirectBasedOnRole($_SESSION['role']);
        }
        // Show login view
        $this->view('login');
    }

    public function processLogin() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->login($username, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            
            $this->redirectBasedOnRole($user['role']);
        } else {
            $this->view('login', ['error' => 'Invalid credentials']);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }

    private function redirectBasedOnRole($role) {
        if ($role === 'admin') {
            $this->redirect('/admin/dashboard');
        } elseif ($role === 'pastor') {
            $this->redirect('/pastor/dashboard');
        } elseif ($role === 'preacher') {
            $this->redirect('/preacher/dashboard');
        } else {
            session_destroy();
            $this->redirect('/login');
        }
    }
}
