<?php

namespace App\Models;

use App\Config\DBConnection;

class ParentStudentModel {

    private $db;

    public function __construct() {
        $this->db = DBConnection::conn();
    }

    public function createRequest($parentId, $studentEmail) {

        // cari student berdasarkan email
        $stmt = $this->db->prepare("
            SELECT id FROM users 
            WHERE email = ? AND role_id = 1 
            LIMIT 1
        ");
        $stmt->bind_param("s", $studentEmail);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();

        if (!$student) return false;
        $studentId = $student['id'];

        // cek existing pending saja
        $stmt = $this->db->prepare("
            SELECT id FROM parent_student 
            WHERE parent_id = ? AND student_id = ? AND status = 'pending'
            LIMIT 1
        ");
        $stmt->bind_param("ii", $parentId, $studentId);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            return false;
        }

        // insert pending pairing
        $stmt = $this->db->prepare("
            INSERT INTO parent_student (parent_id, student_id, status, created_at)
            VALUES (?, ?, 'pending', NOW())
        ");
        $stmt->bind_param("ii", $parentId, $studentId);
        $stmt->execute();

        return $this->db->insert_id;
    }



    public function listPendingForStudent($studentId) {
        $stmt = $this->db->prepare("
            SELECT ps.*, p.name AS parent_name, p.email AS parent_email
            FROM parent_student ps
            JOIN users p ON ps.parent_id = p.id
            WHERE ps.student_id = ? AND ps.status = 'pending'
            ORDER BY ps.created_at DESC
        ");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM parent_student WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function approve($id) {
        $stmt = $this->db->prepare("
            UPDATE parent_student 
            SET status = 'approved', updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function reject($id) {
        $stmt = $this->db->prepare("
            UPDATE parent_student 
            SET status = 'rejected', updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getRelation($parentId) {
        $stmt = $this->db->prepare("
            SELECT ps.*, u.name AS student_name, u.email AS student_email
            FROM parent_student ps
            JOIN users u ON u.id = ps.student_id
            WHERE ps.parent_id = ? AND ps.status = 'approved'
            LIMIT 1
        ");
        $stmt->bind_param("i", $parentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
