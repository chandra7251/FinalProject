<?php

namespace App\Models;

use App\Config\DBConnection;

class TransactionModel {

    private $db;

    public function __construct() {
        $this->db = DBConnection::conn();
    }

    public function listByUser($userId) {
        return $this->db->query("
            SELECT * FROM transactions 
            WHERE user_id = $userId
            ORDER BY created_at DESC
        ")->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {

        $stmt = $this->db->prepare("
            INSERT INTO transactions 
            (user_id, category_id, amount, currency, converted_amount, rate_used, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "iidssd",
            $data['user_id'],
            $data['category_id'],
            $data['amount'],
            $data['currency'],
            $data['converted_amount'],
            $data['rate_used']
        );

        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM transactions WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
