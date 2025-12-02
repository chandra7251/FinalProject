<?php
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\PairingController;
use App\Controllers\TopupController;

$routes = [

    "GET /" => [AuthController::class, "showLogin"],


    "GET /auth/login"    => [AuthController::class, "showLogin"],
    "POST /auth/login"   => [AuthController::class, "login"],
    "GET /auth/register" => [AuthController::class, "showRegister"],
    "POST /auth/register"=> [AuthController::class, "register"],
    "GET /auth/logout"   => [AuthController::class, "logout"],

    "GET /dashboard/mahasiswa" => [DashboardController::class, "mahasiswa"],
    "GET /dashboard/orangtua"  => [DashboardController::class, "orangtua"],
    "GET /dashboard/admin"     => [DashboardController::class, "admin"],

    "GET /pairing/request"  => [PairingController::class, "showRequestForm"],
    "POST /pairing/request" => [PairingController::class, "submitRequest"],
    "GET /pairing/inbox"    => [PairingController::class, "inbox"],
    "POST /pairing/approve" => [PairingController::class, "approve"],
    "POST /pairing/reject"  => [PairingController::class, "reject"],

    
    
    "GET /topup"        => [TopupController::class, "showForm"],
    "POST /topup/submit" => [TopupController::class, "submit"],
];
