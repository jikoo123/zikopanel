<?php
require_once 'cors.php'; // Tambahkan ini di awal file
require_once '../connect.php';

// Get the request method, check for method override
$method = $_SERVER['REQUEST_METHOD'];
$headers = getallheaders();

// Check for method override in header
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}
if (isset($headers['X-HTTP-Method-Override'])) {
    $method = strtoupper($headers['X-HTTP-Method-Override']);
}

// Parse input based on content type
$input = [];
$content_type = $_SERVER['CONTENT_TYPE'] ?? '';

// Parse JSON input
if (strpos($content_type, 'application/json') !== false) {
    $json_data = file_get_contents('php://input');
    if (!empty($json_data)) {
        $input = json_decode($json_data, true);
        
        // Check for JSON decode errors
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid JSON format']);
            exit();
        }
    }
} elseif (strpos($content_type, 'application/x-www-form-urlencoded') !== false) {
    // x-www-form-urlencoded input
    $raw_input = file_get_contents('php://input');
    parse_str($raw_input, $input);
} elseif (strpos($content_type, 'multipart/form-data') !== false) {
    // form-data input
    $input = $_POST;
} else {
    // Try to detect format automatically
    $raw_input = file_get_contents('php://input');
    if (!empty($raw_input)) {
        // Try JSON first
        $json_input = json_decode($raw_input, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $input = $json_input;
        } else {
            // Try to parse as form data
            parse_str($raw_input, $input);
        }
    }
}
// Debug: Log the input for troubleshooting
error_log("Method: " . $method);
error_log("Content-Type: " . $content_type);
error_log("Input: " . print_r($input, true));

// Token reader
function get_token() {
    $headers = getallheaders();
    if (!empty($headers['Authorization'])) {
        return str_replace('Bearer ', '', $headers['Authorization']);
    }
    return $_GET['token'] ?? $_POST['token'] ?? null;
}

// Auth checker
function verify_admin($connect) {
    $token = get_token();
    if (!$token) return [false, 'Unauthorized: Token not provided'];

    $stmt = $connect->prepare("SELECT role FROM tb_user WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) return [false, 'Unauthorized: Invalid token'];
    if ($user['role'] !== 'admin') return [false, 'Forbidden: Only admin allowed'];

    return [true, null];
}

switch($method) {
    case 'POST':
        $login = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        if (!$login || !$password) {
            echo json_encode(['success' => false, 'message' => 'Email/Nama dan password wajib diisi']);
            break;
        }

        try {
            $stmt = $connect->prepare('SELECT * FROM tb_user WHERE email = ? OR nama = ? LIMIT 1');
            $stmt->execute([$login, $login]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password'])) {
                $token = bin2hex(random_bytes(32));
                $update = $connect->prepare('UPDATE tb_user SET token = ? WHERE id = ?');
                $update->execute([$token, $user['id']]);
                echo json_encode([
                    'success' => true,
                    'token' => $token,
                    'role' => $user['role'],
                    'nama' => $user['nama'],
                    'user_id' => $user['id']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Email/Nama atau password salah']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'GET':
        // Verify token (check if user is logged in)
        $token = get_token();
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Token tidak ditemukan']);
            break;
        }
        
        try {
            $stmt = $connect->prepare('SELECT id, nama, email, perusahaan, nohp, alamat, status, role FROM tb_user WHERE token = ? LIMIT 1');
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                echo json_encode([
                    'success' => true,
                    'user' => $user
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Token tidak valid']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'DELETE':
        // Logout (invalidate token)
        $token = get_token();
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Token tidak ditemukan']);
            break;
        }
        
        try {
            $stmt = $connect->prepare('UPDATE tb_user SET token = NULL WHERE token = ?');
            $stmt->execute([$token]);
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Logout berhasil']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Token tidak valid']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'PUT':
    case 'PATCH':
        // Change password
        $token = get_token();
        $old_password = $input['old_password'] ?? '';
        $new_password = $input['new_password'] ?? '';
        
        if (!$token || !$old_password || !$new_password) {
            echo json_encode(['success' => false, 'message' => 'Token, password lama, dan password baru diperlukan']);
            break;
        }
        
        try {
            // Verify old password
            $stmt = $connect->prepare('SELECT id, password FROM tb_user WHERE token = ? LIMIT 1');
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user || !password_verify($old_password, $user['password'])) {
                echo json_encode(['success' => false, 'message' => 'Password lama tidak valid']);
                break;
            }
            
            // Update password
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $connect->prepare('UPDATE tb_user SET password = ? WHERE id = ?');
            $stmt->execute([$hashed, $user['id']]);
            
            echo json_encode(['success' => true, 'message' => 'Password berhasil diubah']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'OPTIONS':
        // Pre-flight request. Reply successfully:
        http_response_code(200);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}