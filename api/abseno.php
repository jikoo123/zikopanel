<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, SEARCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Access-Control-Max-Age: 86400'); // 24 hours

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'newapiapp_db';
$username = 'root';
$password = '';

try {
    $connect = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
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

// Get the HTTP method, check for method override
$method = $_SERVER['REQUEST_METHOD'];
$headers = getallheaders();

// Check for method override in header
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}
if (isset($headers['X-HTTP-Method-Override'])) {
    $method = strtoupper($headers['X-HTTP-Method-Override']);
}

// Get query parameters
$query_params = $_GET;
$search_term = isset($query_params['search']) ? $query_params['search'] : '';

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

switch($method) {
    case 'GET':
        // Validate token
        $token = get_token();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: Token not provided']);
            break;
        }
        
        // Check if token is valid
        $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: Invalid token']);
            break;
        }
        
        // Check if ID is provided in body or query
        $id = null;
        $id_user = null;
        
        if (isset($input['id']) && !empty($input['id'])) {
            $id = (int)$input['id'];
        } elseif (isset($query_params['id']) && !empty($query_params['id'])) {
            $id = (int)$query_params['id'];
        }

        if (isset($input['id_user']) && !empty($input['id_user'])) {
            $id_user = (int)$input['id_user'];
        } elseif (isset($query_params['id_user']) && !empty($query_params['id_user'])) {
            $id_user = (int)$query_params['id_user'];
        }
        
        // If not admin, restrict to user's own records
        $is_admin = ($user['role'] === 'admin');
        
        if ($id) {
            // GET single record by ID
            if ($is_admin) {
                $stmt = $connect->prepare("SELECT a.*, u.perusahaan FROM tb_abseno a INNER JOIN tb_user u ON a.id_user = u.id WHERE a.id = ?");
                $stmt->execute([$id]);
            } else {
                // Regular users can only view their own records
                $stmt = $connect->prepare("SELECT a.*, u.perusahaan FROM tb_abseno a INNER JOIN tb_user u ON a.id_user = u.id WHERE a.id = ? AND a.id_user = ?");
                $stmt->execute([$id, $user['id']]);
            }
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                echo json_encode($result);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Record not found']);
            }
        } else if ($id_user) {
            // GET records for specific user
            if ($is_admin || $id_user == $user['id']) {
                $stmt = $connect->prepare("SELECT a.*, u.perusahaan FROM tb_abseno a INNER JOIN tb_user u ON a.id_user = u.id WHERE u.id = ? ORDER BY a.id DESC");
                $stmt->execute([$id_user]);
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($result);
            } else {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden: You can only view your own records']);
            }
        } else {
            // GET all records (admin) or user's own records (regular user)
            if ($is_admin) {
                $stmt = $connect->prepare("SELECT a.*, u.perusahaan FROM tb_abseno a INNER JOIN tb_user u ON a.id_user = u.id ORDER BY a.id DESC");
                $stmt->execute();
            } else {
                $stmt = $connect->prepare("SELECT a.*, u.perusahaan FROM tb_abseno a INNER JOIN tb_user u ON a.id_user = u.id WHERE a.id_user = ? ORDER BY a.id DESC");
                $stmt->execute([$user['id']]);
            }
            
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($result);
        }
        break;

    case 'POST':
        // Validate token
        $token = get_token();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: Token not provided']);
            break;
        }
        
        // Check if token is valid
        $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: Invalid token']);
            break;
        }
        
        // Validate required fields
        $required_fields = ['id_user', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
        $missing_fields = [];
        
        foreach ($required_fields as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                $missing_fields[] = $field;
            }
        }
        
        if (!empty($missing_fields)) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
            break;
        }
        
        // Set aplikasi to ABSENO if not provided
        if (!isset($input['aplikasi']) || empty($input['aplikasi'])) {
            $input['aplikasi'] = 'ABSENO';
        }
        
        // If not admin, ensure id_user matches the authenticated user's ID
        if ($user['role'] !== 'admin' && $input['id_user'] != $user['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden: You can only create records for your own user ID']);
            break;
        }
        
        // Insert new record
        $stmt = $connect->prepare("INSERT INTO tb_abseno (id_user, aplikasi, lisensi, qty, setup_price, annual_price, jumlah_user, jumlah_toko, status, kode, expired) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        try {
            $stmt->execute([
                $input['id_user'],
                $input['aplikasi'],
                $input['lisensi'],
                $input['qty'],
                $input['setup_price'],
                $input['annual_price'],
                $input['jumlah_user'],
                $input['jumlah_toko'],
                $input['status'],
                $input['kode'],
                $input['expired']
            ]);
            
            $id = $connect->lastInsertId();
            http_response_code(201);
            echo json_encode([
                'message' => 'Record created successfully',
                'id' => $id
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create record: ' . $e->getMessage()]);
        }
        break;

    case 'PUT':
        // Verify admin role
        [$auth, $msg] = verify_admin($connect);
        if (!$auth) {
            http_response_code(403);
            echo json_encode(['error' => $msg]);
            break;
        }
        
        // Validate ID parameter
        if (!isset($input['id']) || empty($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID is required for update']);
            break;
        }
        
        $id = (int)$input['id'];
        
        // Check if record exists
        $check_stmt = $connect->prepare("SELECT id FROM tb_abseno WHERE id = ?");
        $check_stmt->execute([$id]);
        if (!$check_stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Record not found']);
            break;
        }
        
        // Update record
        $update_fields = [];
        $update_values = [];
        
        $allowed_fields = ['id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
        
        foreach ($allowed_fields as $field) {
            if (isset($input[$field])) {
                $update_fields[] = "$field = ?";
                $update_values[] = $input[$field];
            }
        }
        
        if (empty($update_fields)) {
            http_response_code(400);
            echo json_encode(['error' => 'No fields to update']);
            break;
        }
        
        $update_values[] = $id;
        $sql = "UPDATE tb_abseno SET " . implode(', ', $update_fields) . " WHERE id = ?";
        $stmt = $connect->prepare($sql);
        
        try {
            $stmt->execute($update_values);
            echo json_encode(['message' => 'Record updated successfully']);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update record: ' . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        // Verify admin role
        [$auth, $msg] = verify_admin($connect);
        if (!$auth) {
            http_response_code(403);
            echo json_encode(['error' => $msg]);
            break;
        }
        
        // Validate ID parameter
        if (!isset($input['id']) || empty($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID is required for delete']);
            break;
        }
        
        $id = (int)$input['id'];
        
        // Check if record exists
        $check_stmt = $connect->prepare("SELECT id FROM tb_abseno WHERE id = ?");
        $check_stmt->execute([$id]);
        if (!$check_stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Record not found']);
            break;
        }
        
        // Delete record
        $stmt = $connect->prepare("DELETE FROM tb_abseno WHERE id = ?");
        
        try {
            $stmt->execute([$id]);
            echo json_encode(['message' => 'Record deleted successfully']);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete record: ' . $e->getMessage()]);
        }
        break;

    case 'SEARCH':
        // Search records with LIKE operator
        if (empty($search_term)) {
            http_response_code(400);
            echo json_encode(['error' => 'Search term is required']);
            break;
        }
        
        // Get token to check if admin or regular user
        $token = get_token();
        $user_id = null;
        $is_admin = false;
        
        if ($token) {
            $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                $user_id = $user['id'];
                $is_admin = ($user['role'] === 'admin');
            }
        }
        
        // Define search fields
        $search_fields = ['aplikasi', 'lisensi', 'status', 'kode'];
        
        // For admin, also search by user name and email
        if ($is_admin) {
            $search_sql = "SELECT a.* FROM tb_abseno a 
                          INNER JOIN tb_user u ON a.id_user = u.id 
                          WHERE ";
            
            $search_conditions = [];
            $search_values = [];
            
            // Search in abseno table fields
            foreach ($search_fields as $field) {
                $search_conditions[] = "a.$field LIKE ?";
                $search_values[] = "%$search_term%";
            }
            
            // Also search in user table fields
            $search_conditions[] = "u.name LIKE ?";
            $search_values[] = "%$search_term%";
            
            $search_conditions[] = "u.email LIKE ?";
            $search_values[] = "%$search_term%";
            
            $search_sql .= implode(' OR ', $search_conditions) . " ORDER BY a.id DESC";
        } else {
            // Regular user can only search their own records
            if (!$user_id) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized']);
                break;
            }
            
            $search_sql = "SELECT a.* FROM tb_abseno a WHERE a.id_user = ? AND (";
            $search_values = [$user_id];
            
            $search_conditions = [];
            foreach ($search_fields as $field) {
                $search_conditions[] = "$field LIKE ?";
                $search_values[] = "%$search_term%";
            }
            
            $search_sql .= implode(' OR ', $search_conditions) . ") ORDER BY a.id DESC";
        }
        
        $stmt = $connect->prepare($search_sql);
        
        try {
            $stmt->execute($search_values);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($result);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Search failed: ' . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>