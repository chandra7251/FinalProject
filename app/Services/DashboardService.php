<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\ParentStudentModel;
use App\Models\TransactionModel;
use App\Models\TopupModel;
use App\Models\AuditLogModel;
use App\Config\DBConnection;

class DashboardService {

    private $db;
    private $user;
    private $pair;
    private $txn;
    private $topup;
    private $logs;

    public function __construct() {
        $this->db   = DBConnection::conn();
        $this->user = new UserModel();
        $this->pair = new ParentStudentModel();
        $this->txn  = new TransactionModel();
        $this->topup = new TopupModel();
        $this->logs = new AuditLogModel();
    }

    public function getUser($id) {
        return $this->user->findById($id);
    }

    public function getSummaryMahasiswa($userId) {

        $inc = $this->db->query("
            SELECT SUM(amount) as total 
            FROM transactions 
            WHERE user_id = $userId AND amount > 0
        ")->fetch_assoc()['total'] ?? 0;

        $exp = $this->db->query("
            SELECT SUM(amount) as total 
            FROM transactions 
            WHERE user_id = $userId AND amount < 0
        ")->fetch_assoc()['total'] ?? 0;

        $u = $this->user->findById($userId);

        return [
            "income"  => (float)$inc,
            "expense" => (float)$exp,
            "balance" => (float)$u['balance']
        ];
    }

    public function getChartMahasiswa($userId) {
        $sql = "
            SELECT DATE(created_at) as tgl, SUM(amount) as total
            FROM transactions
            WHERE user_id = $userId
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at) ASC
        ";

        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getTopupHistory($userId) {
        return $this->topup->listByStudent($userId);
    }


    public function getPairedStudent($parentId) {
        return $this->pair->getRelation($parentId);
    }

    public function getSummaryOrangtua($parentId) {
        $rel = $this->pair->getRelation($parentId);
        if (!$rel) {
            return [
                "income" => 0,
                "expense" => 0,
                "balance" => 0
            ];
        }

        $studentId = $rel['student_id'];

        $inc = $this->db->query("
            SELECT SUM(amount) as total 
            FROM transactions 
            WHERE user_id = $studentId AND amount > 0
        ")->fetch_assoc()['total'] ?? 0;

        $exp = $this->db->query("
            SELECT SUM(amount) as total 
            FROM transactions 
            WHERE user_id = $studentId AND amount < 0
        ")->fetch_assoc()['total'] ?? 0;

        $u = $this->user->findById($studentId);

        return [
            "income"  => (float)$inc,
            "expense" => (float)$exp,
            "balance" => (float)$u['balance']
        ];
    }

    public function getChartOrangtua($parentId) {
        $rel = $this->pair->getRelation($parentId);
        if (!$rel) return [];

        $studentId = $rel['student_id'];

        $sql = "
            SELECT DATE(created_at) as tgl, SUM(amount) as total
            FROM transactions
            WHERE user_id = $studentId
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at) ASC
        ";

        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getTransferHistory($parentId) {
        return $this->topup->listByParent($parentId);
    }

    public function countUsers() {
        return $this->db->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'] ?? 0;
    }

    public function countPairing() {
        return $this->db->query("SELECT COUNT(*) AS total FROM parent_student")->fetch_assoc()['total'] ?? 0;
    }

    public function getLatestLogs() {
        return $this->logs->getLatest(10);
    }
}
