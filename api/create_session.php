<?php
require_once 'cors.php';
require_once '../connect.php';

session_start();

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Parse input
$input = [];
$content_type = $_SERVER['CONTENT_TYPE'] ?? '';

if (strpos($content_type, 'application/json') !== false) {
    $json_data = file_get_contents('php://input');
    if (!empty($json_data)) {
        $input = json_decode($json_data, true);
    }
} else {
    $input = $_POST;
}

if ($method === 'POST') {
    $token = $input['token'] ?? '';
    
    if (!$token) {
        echo json_encode(['success' => false, 'message' => 'Token tidak ditemukan']);
        exit();
    }
    
    try {
        // Verify token and get user data
        $stmt = $connect->prepare('SELECT id, nama, email, role FROM tb_user WHERE token = ? LIMIT 1');
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Create PHP session
            $_SESSION['token'] = $token;
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            
            echo json_encode([
                'success' => true,
                'message' => 'Session berhasil dibuat',
                'user' => [
                    'id' => $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Token tidak valid']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
}
?>