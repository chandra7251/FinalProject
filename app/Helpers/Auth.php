<?php

namespace App\Helpers;

use App\Models\UserModel;

class Auth {

    private static $cachedUser = null;

    public static function requireRole(array $roles) {
        $role = self::role();
        $id   = self::id();

        if (!$id || !$role || !in_array((int)$role, $roles, true)) {
            header("Location: " . base_url("auth/login"));
            exit;
        }
    }

    public static function requireLogin() {
        if (!self::id()) {
            header("Location: " . base_url("auth/login"));
            exit;
        }
    }

    public static function user() {
        if (self::$cachedUser) {
            return self::$cachedUser;
        }

        $id = self::id();
        if (!$id) return null;

        $m = new UserModel();
        self::$cachedUser = $m->findById($id);

        return self::$cachedUser;
    }

    public static function id() {
        return Session::get("user_id");
    }

    public static function role() {
        return Session::get("role");
    }
}
