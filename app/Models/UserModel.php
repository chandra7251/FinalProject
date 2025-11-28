<?php

namespace App\Models;

use App\Config\DBConnection;

class UserModel {

    private $db;

    public function __construct() {
        $this->db = DBConnection::conn();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password_hash, role_id, currency_pref)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssis",
            $data['name'],
            $data['email'],
            $data['password_hash'],
            $data['role_id'],
            $data['currency_pref']
        );

        return $stmt->execute();
    }
}
