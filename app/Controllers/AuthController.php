<?php

namespace App\Controllers;

use App\Services\AuthService;
use App\Helpers\Session;

class AuthController {
    private $auth;

    public function __construct() {
        $this->auth = new AuthService();
    }

    public function showLogin() {
        require __DIR__ . "/../Views/auth/login.php";
    }

    public function login() {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $role = $this->auth->login($email, $password);

        if (!$role) {
            echo "Login gagal.";
            return;
        }

        if ($role === "mahasiswa") {
            header("Location: " . \base_url("dashboard/mahasiswa"));
            exit;
        }
        if ($role === "orangtua") {
            header("Location: " . \base_url("dashboard/orangtua"));
            exit;
        }
        if ($role === "admin") {
            header("Location: " . \base_url("dashboard/admin"));
            exit;
        }
    }

    public function showRegister() {
        require __DIR__ . "/../Views/auth/register.php";
    }

    public function register() {
        $ok = $this->auth->register($_POST);

        if (!$ok) {
            echo "Registrasi gagal.";
            return;
        }

        header("Location: " . \base_url("auth/login"));
    }

    public function logout() {
        $this->auth->logout();
        header("Location: " . \base_url("auth/login"));
    }
}
