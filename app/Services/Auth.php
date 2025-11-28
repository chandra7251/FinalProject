<?php

namespace App\Helpers;

class Auth {

    public static function check() {
        Session::start();
        return Session::get("user") ? true : false;
    }

    public static function user() {
        Session::start();
        return Session::get("user");
    }

    public static function requireLogin() {
        Session::start();

        $base = "/Final_project/public";

        $current = strtok($_SERVER["REQUEST_URI"], '?');
        $path = str_replace($base, "", $current);

        $publicRoutes = ["/auth/login", "/auth/register"];

        if (in_array($path, $publicRoutes)) {
            return;
        }

        if (!self::check()) {
            header("Location: " . $base . "/auth/login");
            exit;
        }
    }

    public static function requireRole($roles = []) {
        Session::start();

        $base = "/Final_project/public";

        $current = strtok($_SERVER["REQUEST_URI"], '?');
        $path = str_replace($base, "", $current);

        $publicRoutes = ["/auth/login", "/auth/register"];

        if (in_array($path, $publicRoutes)) {
            return;
        }

        if (!self::check()) {
            header("Location: " . $base . "/auth/login");
            exit;
        }

        $user = Session::get("user");

        if (!in_array($user['role_id'], $roles)) {
            echo "Akses Ditolak (Role tidak diizinkan)";
            exit;
        }
    }
}
