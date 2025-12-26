<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

/**
 * CORS & JSON Header
 */
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    /**
     * =========================
     * LOAD CONFIG & CORE
     * =========================
     */
    require_once '../app/config/Config.php';
    require_once '../app/config/Database.php';

    require_once '../app/core/Model.php';
    require_once '../app/core/Controller.php';
    require_once '../app/core/App.php';

    /**
     * =========================
     * LOAD PERPUS (BUKU)
     * =========================
     */
    require_once '../app/models/Buku.php';
    require_once '../app/services/BukuService.php';
    require_once '../app/controllers/BukuController.php';

    /**
     * =========================
     * START APP
     * =========================
     */
    new App();

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal Server Error',
        'error'   => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine()
    ], JSON_PRETTY_PRINT);
}
