<?php

namespace App\Controllers;

use App\Helpers\Session;
use App\Services\DashboardService;

class DashboardController {
    private $service;

    public function __construct() {
        $this->service = new DashboardService();
    }

    public function mahasiswa() {
        $this->protectRole(1);

        $userId = Session::get("user_id");

        $data = [
            "user"         => $this->service->getUser($userId),
            "summary"      => $this->service->getSummaryMahasiswa($userId),
            "chartData"    => $this->service->getChartMahasiswa($userId),
            "historyTopup" => $this->service->getTopupHistory($userId),
        ];

        require __DIR__ . "/../Views/dashboard/student.php";
    }

    public function orangtua() {
        $this->protectRole(2);

        $parentId = Session::get("user_id");

        $data = [
            "parent"    => $this->service->getUser($parentId),
            "student"   => $this->service->getPairedStudent($parentId),
            "summary"   => $this->service->getSummaryOrangtua($parentId),
            "chartData" => $this->service->getChartOrangtua($parentId),
            "history"   => $this->service->getTransferHistory($parentId),
        ];

        require __DIR__ . "/../Views/dashboard/parent.php";
    }

    public function admin() {
        $this->protectRole(3);

        $data = [
            "totalUsers"   => $this->service->countUsers(),
            "totalPairing" => $this->service->countPairing(),
            "auditLogs"    => $this->service->getLatestLogs(),
        ];

        require __DIR__ . "/../Views/dashboard/admin.php";
    }

    private function protectRole($roleRequired) {
        if (!Session::get("user_id")) {
            header("Location: " . \base_url("auth/login"));
            exit;
        }

        if (Session::get("role") != $roleRequired) {
            echo "Akses ditolak.";
            exit;
        }
    }
}
