<?php
namespace App\Services;

use App\Models\ParentStudentModel;
use App\Models\AuditLogModel;
use App\Models\UserModel;
use App\Config\DBConnection;

class PairingService {
    private $db;
    private $model;
    private $audit;
    private $user;

    public function __construct() {
        $this->db    = DBConnection::conn();
        $this->model = new ParentStudentModel();
        $this->audit = new AuditLogModel();
        $this->user  = new UserModel();
    }

    // ORANGTUA mengajukan pairing
    public function requestPairing($parentId, $studentEmail) {

        // cek email student ada?
        $student = $this->user->findByEmail($studentEmail);

        if (!$student) {
            return ['success' => false, 'error' => 'Email mahasiswa tidak ditemukan'];
        }

        if ((int)$student['role_id'] !== 1) {
            return ['success' => false, 'error' => 'Email ini bukan mahasiswa'];
        }

        // FIX PENTING: createRequest pakai email, bukan ID
        $id = $this->model->createRequest($parentId, $studentEmail);

        if (!$id) {
            return ['success' => false, 'error' => 'Gagal: sudah melakukan request sebelumnya'];
        }

        // log aktivitas
        $this->audit->record($parentId, 'request_pairing', json_encode([
            'student_id' => $student['id']
        ]));

        return ['success' => true, 'pairing_id' => $id];
    }

    // MAHASISWA melihat pending
    public function listPendingForStudent($studentId) {
        return $this->model->listPendingForStudent($studentId);
    }

    // MAHASISWA approve pairing
    public function approveRequest($studentId, $pairingId) {
        $pair = $this->model->getById($pairingId);

        if (!$pair) return ['success'=>false, 'error'=>'Request tidak ditemukan'];
        if ((int)$pair['student_id'] !== (int)$studentId)
            return ['success'=>false, 'error'=>'Tidak berhak approve'];

        $this->model->approve($pairingId);

        $this->audit->record($studentId, 'approve_pairing', json_encode(['pair_id'=>$pairingId]));

        return ['success'=>true];
    }

    // MAHASISWA reject pairing
    public function rejectRequest($studentId, $pairingId) {

        $pair = $this->model->getById($pairingId);
        if (!$pair) return ['success'=>false, 'error'=>'Request tidak ditemukan'];
        if ((int)$pair['student_id'] !== (int)$studentId)
            return ['success'=>false, 'error'=>'Tidak berhak reject'];

        $this->model->reject($pairingId);

        $this->audit->record($studentId, 'reject_pairing', json_encode(['pair_id'=>$pairingId]));

        return ['success'=>true];
    }
}
