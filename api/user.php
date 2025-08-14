<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS, SEARCH');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Access-Control-Max-Age: 86400');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../connect.php'; // pastikan file ini menginisialisasi $connect

// Get HTTP method with support for method override
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}
if (isset(getallheaders()['X-HTTP-Method-Override'])) {
    $method = strtoupper(getallheaders()['X-HTTP-Method-Override']);
}

// Parse query parameters
$query_params = [];
if (isset($_SERVER['QUERY_STRING'])) {
    parse_str($_SERVER['QUERY_STRING'], $query_params);
}

// Check if we're requesting all users or a specific user by ID
$all_users = isset($query_params['all']) && $query_params['all'] === 'true';
$user_id = isset($query_params['id']) ? (int)$query_params['id'] : null;

// Get request body for all methods - Support multiple input formats
$input = [];
$content_type = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

// Handle different content types
if (strpos($content_type, 'application/json') !== false) {
    // JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON format']);
        exit();
    }
}
elseif (strpos($content_type, 'application/x-www-form-urlencoded') !== false) {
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

// Update user_id if it's in the input
if (isset($input['id'])) {
    $user_id = (int)$input['id'];
}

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

// Debug: Log the input for troubleshooting
error_log("Method: " . $method);
error_log("Content-Type: " . $content_type);
error_log("Input: " . print_r($input, true));

switch($method) {
    case 'POST':
        // Check if this is a token verification request
        if (isset($input['token']) && !isset($input['nama']) && !isset($input['email'])) {
            $token = $input['token'];
            try {
                $stmt = $connect->prepare('SELECT nama, role FROM tb_user WHERE token = ? LIMIT 1');
                $stmt->execute([$token]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($user) {
                    echo json_encode(['success' => true, 'nama' => $user['nama'], 'role' => $user['role']]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Token tidak valid']);
                }
                break;
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server']);
                break;
            }
        }
        
        try {
            // Validate required fields
            $required_fields = ['nama', 'email', 'password', 'perusahaan', 'nohp', 'alamat'];
            $missing_fields = [];
            
            foreach ($required_fields as $field) {
                if (empty($input[$field])) {
                    $missing_fields[] = $field;
                }
            }
            
            if (!empty($missing_fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
                break;
            }
            
            // Check if email already exists
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE email = ? LIMIT 1');
            $stmt->execute([$input['email']]);
            if ($stmt->fetch()) {
                http_response_code(409);
                echo json_encode(['error' => 'Email already exists']);
                break;
            }
            
            // Create new user
            $stmt = $connect->prepare('INSERT INTO tb_user (nama, email, password, perusahaan, nohp, alamat, status, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $hashed_password = password_hash($input['password'], PASSWORD_DEFAULT);
            $status = $input['status'] ?? 'aktif';
            $role = $input['role'] ?? 'user';
            
            $stmt->execute([
                $input['nama'],
                $input['email'],
                $hashed_password,
                $input['perusahaan'],
                $input['nohp'],
                $input['alamat'],
                $status,
                $role
            ]);
            
            $user_id = $connect->lastInsertId();
            
            http_response_code(201);
            echo json_encode(['message' => 'User created successfully', 'id' => $user_id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
        break;
        
    case 'PUT':
        try {
            // Require user ID
            if (!$user_id) {
                http_response_code(400);
                echo json_encode(['error' => 'User ID is required']);
                break;
            }
            
            // Check if user exists
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE id = ? LIMIT 1');
            $stmt->execute([$user_id]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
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
                http_response_code(400);
                echo json_encode(['error' => 'No fields to update']);
                break;
            }
            
            // Add user_id to params
            $params[] = $user_id;
            
            // Execute update
            $sql = 'UPDATE tb_user SET ' . implode(', ', $updates) . ' WHERE id = ?';
            $stmt = $connect->prepare($sql);
            $stmt->execute($params);
            
            echo json_encode(['message' => 'User updated successfully']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
        break;
        
    case 'DELETE':
        try {
            // Require user ID
            if (!$user_id) {
                http_response_code(400);
                echo json_encode(['error' => 'User ID is required']);
                break;
            }
            
            // Verify admin
            [$auth, $msg] = verify_admin($connect);
            if (!$auth) {
                http_response_code(403);
                echo json_encode(['error' => $msg]);
                break;
            }
            
            // Check if user exists
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE id = ? LIMIT 1');
            $stmt->execute([$user_id]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                break;
            }
            
            // Delete user
            $stmt = $connect->prepare('DELETE FROM tb_user WHERE id = ?');
            $stmt->execute([$user_id]);
            
            echo json_encode(['message' => 'User deleted successfully']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
        break;
        
    case 'PATCH':
        try {
            // Require user ID
            if (!$user_id) {
                http_response_code(400);
                echo json_encode(['error' => 'User ID is required']);
                break;
            }
            
            // Check if user exists
            $stmt = $connect->prepare('SELECT id FROM tb_user WHERE id = ? LIMIT 1');
            $stmt->execute([$user_id]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                break;
            }
            
            // Build update query (similar to PUT but for partial updates)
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
                http_response_code(400);
                echo json_encode(['error' => 'No fields to update']);
                break;
            }
            
            // Add user_id to params
            $params[] = $user_id;
            
            // Execute update
            $sql = 'UPDATE tb_user SET ' . implode(', ', $updates) . ' WHERE id = ?';
            $stmt = $connect->prepare($sql);
            $stmt->execute($params);
            
            echo json_encode(['message' => 'User updated successfully']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
        break;
        
    case 'SEARCH':
        try {
            // Verify admin for search functionality
            [$auth, $msg] = verify_admin($connect);
            if (!$auth) {
                http_response_code(403);
                echo json_encode(['error' => $msg]);
                break;
            }
            
            // Get search parameters
            $search_term = $input['search'] ?? '';
            if (empty($search_term)) {
                http_response_code(400);
                echo json_encode(['error' => 'Search term is required']);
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
            
            echo json_encode($users);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
        break;
        
    case 'OPTIONS':
        // Pre-flight request. Reply successfully:
        http_response_code(200);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
        
    case 'GET':
        try {
            if ($all_users) {
                // Verify admin for all users
                [$auth, $msg] = verify_admin($connect);
                if (!$auth) {
                    http_response_code(403);
                    echo json_encode(['error' => $msg]);
                    break;
                }
                
                // Get all users (admin only)
                $stmt = $connect->prepare('SELECT id, nama, email, perusahaan, nohp, alamat, status, role, created_at FROM tb_user ORDER BY id');
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($users);
            } else if ($user_id) {
                // Get specific user by ID
                $stmt = $connect->prepare('SELECT id, nama, email, perusahaan, nohp, alamat, status, role, created_at FROM tb_user WHERE id = ? LIMIT 1');
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    // Mengembalikan dalam format array untuk konsistensi dengan all=true
                    echo json_encode([$user]);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'User not found']);
                }
            } else {
                // Get current user based on token
                $token = get_token();
                if (!$token) {
                    http_response_code(401);
                    echo json_encode(['error' => 'Unauthorized: Token not provided']);
                    break;
                }
                
                $stmt = $connect->prepare('SELECT id, nama, email, perusahaan, nohp, alamat, status, role, created_at FROM tb_user WHERE token = ? LIMIT 1');
                $stmt->execute([$token]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    echo json_encode($user);
                } else {
                    http_response_code(401);
                    echo json_encode(['error' => 'Unauthorized: Invalid token']);
                }
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
        }
        break;
}
?>