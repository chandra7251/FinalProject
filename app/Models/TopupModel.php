<?php

namespace App\Models;

use App\Config\DBConnection;

class TopupModel {

    private $db;

    public function __construct() {
        $this->db = DBConnection::conn();
    }

    public function create($data) {

        $stmt = $this->db->prepare("
            INSERT INTO topup_transactions
            (parent_id, student_id, amount_original, currency_original, amount_converted, rate_used, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "iisdss",
            $data['parent_id'],
            $data['student_id'],
            $data['amount_original'],
            $data['currency_original'],
            $data['amount_converted'],
            $data['rate_used']
        );

        return $stmt->execute();
    }

    public function listByParent($parentId) {
        return $this->db->query("
            SELECT * FROM topup_transactions
            WHERE parent_id = $parentId
            ORDER BY created_at DESC
        ")->fetch_all(MYSQLI_ASSOC);
    }

    public function listByStudent($studentId) {
        return $this->db->query("
            SELECT * FROM topup_transactions
            WHERE student_id = $studentId
            ORDER BY created_at DESC
        ")->fetch_all(MYSQLI_ASSOC);
    }
}
