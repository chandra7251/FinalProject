<?php

namespace App\Services;

use App\Models\UserModel;
use App\Helpers\Session;

class AuthService {
    private $user;

    // 1 = Mahasiswa, 2 = Orangtua, 3 = Admin
    private $allowedRoles = [1, 2, 3];

    public function __construct() {
        $this->user = new UserModel();
    }

    public function login($email, $password) {
        $u = $this->user->findByEmail($email);
        if (!$u) return false;

        if (!in_array((int)$u['role_id'], $this->allowedRoles, true)) {
            return false;
        }

        if (!password_verify($password, $u['password_hash'])) {
            return false;
        }

        Session::set("user_id", $u['id']);
        Session::set("role", (int)$u['role_id']);

        switch ((int)$u['role_id']) {
            case 1: return "mahasiswa";
            case 2: return "orangtua";
            case 3: return "admin";
        }

        return false;
    }

    public function register($data) {
        if (!in_array((int)$data['role_id'], $this->allowedRoles, true)) {
            return false;
        }

        // FIX TYPO FATAL: $$data → $data
        $data['password_hash'] = password_hash(trim($data['password']), PASSWORD_DEFAULT);
        unset($data['password']);

        // default currency
        if (!isset($data['currency_pref'])) {
            $data['currency_pref'] = "IDR";
        }

        return $this->user->create($data);
    }

    public function logout() {
        Session::destroy();
    }
}
