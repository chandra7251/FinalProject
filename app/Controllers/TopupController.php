<?php

namespace App\Controllers;

use App\Helpers\Auth;
use App\Config\DBConnection;
use App\Models\TopupModel;
use App\Models\UserModel;

class TopupController {

    private $db;
    private $topup;
    private $user;

    public function __construct() {
        Auth::requireRole([2]); // ORANGTUA only
        $this->db = DBConnection::conn();
        $this->topup = new TopupModel();
        $this->user  = new UserModel();
    }

    public function showForm() {
        require __DIR__ . "/../Views/topup/topup_form.php";
    }

    public function submit() {
        $parentId = Auth::id();

        $amount = floatval($_POST['amount'] ?? 0);
        $curr   = $_POST['currency'] ?? "IDR";

        // ambil student anak
        $rel = $this->db->query("
            SELECT student_id FROM parent_student 
            WHERE parent_id = $parentId AND status='approved' LIMIT 1
        ")->fetch_assoc();

        if (!$rel) {
            echo json_encode(["success"=>false, "error"=>"Belum terhubung dengan mahasiswa"]);
            return;
        }

        $studentId = $rel['student_id'];

        // CONTOH: rate dibuat 1 (IDR only)
        $rate = 1;
        $converted = $amount * $rate;

        // simpan riwayat topup
        $this->topup->create([
            "parent_id"        => $parentId,
            "student_id"       => $studentId,
            "amount_original"  => $amount,
            "currency_original"=> $curr,
            "amount_converted" => $converted,
            "rate_used"        => $rate
        ]);

        // update saldo anak
        $this->db->query("
            UPDATE users SET balance = balance + $converted 
            WHERE id = $studentId
        ");

        echo json_encode(["success"=>true, "message"=>"Topup berhasil"]);
    }
}
