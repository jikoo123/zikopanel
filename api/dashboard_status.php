<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Include status mapper functions
require_once 'status_mapper.php';

// Database connection
$host = 'localhost';
$dbname = 'newapiapp_db';
$username = 'root';
$password = '';

try {
    $connect = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get status counts for ABSENO
    $stmt = $connect->query("SELECT status, COUNT(*) as count FROM tb_abseno GROUP BY status");
    $abseno_status_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Map status values and format for frontend for ABSENO
    $mapped_abseno_status = [];
    foreach ($abseno_status_counts as $status_count) {
        $frontend_status = mapDatabaseStatusToFrontend($status_count['status']);
        if (!isset($mapped_abseno_status[$frontend_status])) {
            $mapped_abseno_status[$frontend_status] = 0;
        }
        $mapped_abseno_status[$frontend_status] += $status_count['count'];
    }
    
    // Get status counts for BIMA (tb_order)
    $stmt = $connect->query("SELECT status, COUNT(*) as count FROM tb_order GROUP BY status");
    $order_status_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Map status values and format for frontend for BIMA
    $mapped_order_status = [];
    foreach ($order_status_counts as $status_count) {
        $frontend_status = mapDatabaseStatusToFrontend($status_count['status']);
        if (!isset($mapped_order_status[$frontend_status])) {
            $mapped_order_status[$frontend_status] = 0;
        }
        $mapped_order_status[$frontend_status] += $status_count['count'];
    }
    
    // Get status counts for WACS
    $stmt = $connect->query("SELECT status, COUNT(*) as count FROM tb_wacs GROUP BY status");
    $wacs_status_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Map status values and format for frontend for WACS
    $mapped_wacs_status = [];
    foreach ($wacs_status_counts as $status_count) {
        $frontend_status = mapDatabaseStatusToFrontend($status_count['status']);
        if (!isset($mapped_wacs_status[$frontend_status])) {
            $mapped_wacs_status[$frontend_status] = 0;
        }
        $mapped_wacs_status[$frontend_status] += $status_count['count'];
    }
    
    // Format the result
    $result = [
        'abseno_status' => [
            'aktif' => $mapped_abseno_status['Aktif'] ?? 0,
            'tidak_aktif' => $mapped_abseno_status['Tidak Aktif'] ?? 0,
            'pending' => $mapped_abseno_status['Pending'] ?? 0
        ],
        'order_status' => [
            'aktif' => $mapped_order_status['Aktif'] ?? 0,
            'tidak_aktif' => $mapped_order_status['Tidak Aktif'] ?? 0,
            'pending' => $mapped_order_status['Pending'] ?? 0
        ],
        'wacs_status' => [
            'aktif' => $mapped_wacs_status['Aktif'] ?? 0,
            'tidak_aktif' => $mapped_wacs_status['Tidak Aktif'] ?? 0,
            'pending' => $mapped_wacs_status['Pending'] ?? 0
        ],
        'total_status' => [
            'aktif' => ($mapped_abseno_status['Aktif'] ?? 0) + ($mapped_order_status['Aktif'] ?? 0) + ($mapped_wacs_status['Aktif'] ?? 0),
            'tidak_aktif' => ($mapped_abseno_status['Tidak Aktif'] ?? 0) + ($mapped_order_status['Tidak Aktif'] ?? 0) + ($mapped_wacs_status['Tidak Aktif'] ?? 0),
            'pending' => ($mapped_abseno_status['Pending'] ?? 0) + ($mapped_order_status['Pending'] ?? 0) + ($mapped_wacs_status['Pending'] ?? 0)
        ]
    ];
    
    echo json_encode($result);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>