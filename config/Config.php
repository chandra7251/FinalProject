<?php
namespace App\Config;

class DBConnection {
    private static $conn = null;
    private static $CONFIG = [
        "db_host" => "127.0.0.1",
        "db_user" => "root",
        "db_pass" => "",
        "db_name" => "final_project",
        "db_port" => 3306,
        "base_url" => "http://localhost:8080/Final_project/public/"

    ];

    public static function conn() {
        if (!self::$conn) {
            $c = self::$CONFIG;
            self::$conn = new \mysqli(
                $c['db_host'],
                $c['db_user'],
                $c['db_pass'],
                $c['db_name'],
                $c['db_port']
            );
            if (self::$conn->connect_errno) {
                die("DB Error: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }

    public static function getBaseUrl() {
        return self::$CONFIG['base_url'];
    }
}

// helper global function
function base_url($path = "") {
    return rtrim(DBConnection::getBaseUrl(), "/") . "/" . ltrim($path, "/");
}
