<?php
namespace App\Controllers;

use App\Services\PairingService;
use App\Helpers\Auth;

class PairingController {
    private $service;

    public function __construct() {
        $this->service = new PairingService();
    }

    // ORANGTUA → kirim request pairing
    public function showRequestForm() {
        Auth::requireRole([2]); // orangtua
        require __DIR__ . "/../Views/pairing/request.php";
    }

    public function submitRequest() {
        Auth::requireRole([2]); // orangtua
        $parent = Auth::user();

        $email = trim($_POST['student_email'] ?? '');
        $res = $this->service->requestPairing($parent['id'], $email);

        echo json_encode($res);
    }

    // MAHASISWA → lihat inbox pending pairing
    public function inbox() {
        Auth::requireRole([1]); // mahasiswa
        $user = Auth::user();

        $pendings = $this->service->listPendingForStudent($user['id']);
        require __DIR__ . "/../Views/pairing/inbox.php";
    }

    // mahasiswa approve
    public function approve() {
            var_dump("APPROVE HIT"); // DEBUG
        Auth::requireRole([1]);
        $user = Auth::user();

        $pairingId = intval($_POST['pairing_id']);
        $res = $this->service->approveRequest($user['id'], $pairingId);

        echo json_encode($res);
    }

    public function reject() {
        Auth::requireRole([1]);
        $user = Auth::user();

        $pairingId = intval($_POST['pairing_id']);
        $res = $this->service->rejectRequest($user['id'], $pairingId);

        echo json_encode($res);
    }
}
