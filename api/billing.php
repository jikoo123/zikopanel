<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../connect.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id_user'])) {
            getBillingByUser($_GET['id_user']);
        } else {
            getAllBilling();
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function getAllBilling() {
    global $conn;
    
    try {
        $sql = "SELECT o.id, o.nama_produk as product, o.harga as amount, 
                       o.status, o.tanggal as date, u.nama as customer_name
                FROM orders o 
                LEFT JOIN users u ON o.id_user = u.id 
                ORDER BY o.tanggal DESC";
        
        $result = $conn->query($sql);
        $billing = [];
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $billing[] = $row;
            }
        }
        
        echo json_encode($billing);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getBillingByUser($userId) {
    global $conn;
    
    try {
        $sql = "SELECT id, nama_produk as product, harga as amount, 
                       status, tanggal as date
                FROM orders 
                WHERE id_user = ? 
                ORDER BY tanggal DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $billing = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $billing[] = $row;
            }
        }
        
        echo json_encode($billing);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>