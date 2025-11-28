<?php

namespace App\Models;

use App\Config\DBConnection;

class AuditLogModel {

    private $db;

    public function __construct() {
        $this->db = DBConnection::conn();
    }

    public function record($userId, $action, $metadata = null) {
        $stmt = $this->db->prepare("
            INSERT INTO audit_logs (user_id, action, metadata, created_at)
            VALUES (?, ?, ?, NOW())
        ");

        $stmt->bind_param("iss", $userId, $action, $metadata);
        return $stmt->execute();
    }

    public function getLatest($limit = 10) {
        $sql = "
            SELECT al.*, u.name
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            ORDER BY created_at DESC
            LIMIT $limit
        ";

        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
