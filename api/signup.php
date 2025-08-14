<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, SEARCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Access-Control-Max-Age: 86400');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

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
        $nama = $input['nama'] ?? '';
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        $perusahaan = $input['perusahaan'] ?? '';
        $nohp = $input['nohp'] ?? '';
        $alamat = $input['alamat'] ?? '';
        $status = 'aktif'; // status default agar tidak null
        $created_at = date('Y-m-d H:i:s');
        $role = 'user'; // role default user
        $token = '';

        if (!$nama || !$email || !$password || !$perusahaan || !$nohp || !$alamat) {
            echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
            break;
        }

        try {
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar']);
                break;
            }
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $connect->prepare('INSERT INTO tb_user (nama, email, password, perusahaan, nohp, alamat, status, role, created_at, token) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $insert->execute([$nama, $email, $hashed, $perusahaan, $nohp, $alamat, $status, $role, $created_at, $token]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'GET':
        // Get user by email
        $email = $input['email'] ?? $_GET['email'] ?? null;
        $user_id = $input['id'] ?? $_GET['id'] ?? null;
        
        if (!$email && !$user_id) {
            echo json_encode(['success' => false, 'message' => 'Email atau ID pengguna diperlukan']);
            break;
        }
        
        try {
            if ($email) {
                $stmt = $connect->prepare('SELECT id, nama, email, perusahaan, nohp, alamat, status, role, created_at FROM tb_user WHERE email = ? LIMIT 1');
                $stmt->execute([$email]);
            } else {
                $stmt = $connect->prepare('SELECT id, nama, email, perusahaan, nohp, alamat, status, role, created_at FROM tb_user WHERE id = ? LIMIT 1');
                $stmt->execute([$user_id]);
            }
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                echo json_encode(['success' => true, 'data' => $user]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Pengguna tidak ditemukan']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'PUT':
    case 'PATCH':
        // Update user
        $user_id = $input['id'] ?? $_GET['id'] ?? null;
        
        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'ID pengguna diperlukan']);
            break;
        }
        
        try {
            // Check if user exists
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE id = ? LIMIT 1');
            $stmt->execute([$user_id]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Pengguna tidak ditemukan']);
                break;
            }
            
            // Build update query
            $updates = [];
            $params = [];
            
            $allowed_fields = ['nama', 'email', 'perusahaan', 'nohp', 'alamat', 'status', 'role'];
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $updates[] = "$field = ?";
                    $params[] = $input[$field];
                }
            }
            
            // Handle password separately (needs hashing)
            if (!empty($input['password'])) {
                $updates[] = "password = ?";
                $params[] = password_hash($input['password'], PASSWORD_DEFAULT);
            }
            
            if (empty($updates)) {
                echo json_encode(['success' => false, 'message' => 'Tidak ada field untuk diupdate']);
                break;
            }
            
            // Add user_id to params
            $params[] = $user_id;
            
            // Execute update
            $sql = 'UPDATE tb_user SET ' . implode(', ', $updates) . ' WHERE id = ?';
            $stmt = $connect->prepare($sql);
            $stmt->execute($params);
            
            echo json_encode(['success' => true, 'message' => 'Pengguna berhasil diupdate']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'DELETE':
        // Delete user
        $user_id = $input['id'] ?? $_GET['id'] ?? null;
        
        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'ID pengguna diperlukan']);
            break;
        }
        
        try {
            // Verify admin
            [$auth, $msg] = verify_admin($connect);
            if (!$auth) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => $msg]);
                break;
            }
            
            // Check if user exists
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE id = ? LIMIT 1');
            $stmt->execute([$user_id]);
            if (!$stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Pengguna tidak ditemukan']);
                break;
            }
            
            // Delete user
            $stmt = $connect->prepare('DELETE FROM tb_user WHERE id = ?');
            $stmt->execute([$user_id]);
            
            echo json_encode(['success' => true, 'message' => 'Pengguna berhasil dihapus']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
        }
        break;
        
    case 'SEARCH':
        // Search users
        $search_term = $input['search'] ?? $_GET['search'] ?? null;
        
        if (!$search_term) {
            echo json_encode(['success' => false, 'message' => 'Parameter pencarian diperlukan']);
            break;
        }
        
        try {
            // Verify admin for search functionality
            [$auth, $msg] = verify_admin($connect);
            if (!$auth) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => $msg]);
                break;
            }
            
            // Search in multiple fields
            $stmt = $connect->prepare(
                'SELECT id, nama, email, perusahaan, nohp, alamat, status, role, created_at 
                FROM tb_user 
                WHERE nama LIKE ? OR email LIKE ? OR perusahaan LIKE ? OR alamat LIKE ? 
                ORDER BY id'
            );
            
            $search_pattern = "%$search_term%";
            $stmt->execute([$search_pattern, $search_pattern, $search_pattern, $search_pattern]);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $users]);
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