<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, SEARCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Access-Control-Max-Age: 86400');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Debug logging
function debug_log($message, $data = null) {
    $log = date('Y-m-d H:i:s') . ' - ' . $message;
    if ($data !== null) {
        $log .= ' - ' . print_r($data, true);
    }
    error_log($log);
}

require_once '../connect.php';

// Handle override method
$method = $_SERVER['REQUEST_METHOD'];
$headers = getallheaders();

// Check for method override in header
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}
if (isset($headers['X-HTTP-Method-Override'])) {
    $method = strtoupper($headers['X-HTTP-Method-Override']);
}

// Log request details
debug_log('Original Request Method: ' . $_SERVER['REQUEST_METHOD']);
debug_log('Effective Method: ' . $method);
debug_log('Request Headers:', $headers);
debug_log('Raw input:', file_get_contents('php://input'));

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
} else if ($method !== 'GET' && $method !== 'OPTIONS') {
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

debug_log('Parsed Input:', $input);

// Get bearer token from Authorization header
function getBearerToken() {
    $headers = apache_request_headers();
    if (isset($headers['Authorization'])) {
        return str_replace('Bearer ', '', $headers['Authorization']);
    }
    return null;
}

// Validate token
function isValidToken($token) {
    global $connect;
    if (!$token) {
        return false;
    }
    
    $stmt = $connect->prepare("SELECT id FROM tb_user WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $user ? true : false;
}

// Auth checker for admin
function verify_admin($connect) {
    $token = getBearerToken();
    if (!$token) return [false, 'Unauthorized: Token not provided'];

    $stmt = $connect->prepare("SELECT role FROM tb_user WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) return [false, 'Unauthorized: Invalid token'];
    if ($user['role'] !== 'admin') return [false, 'Forbidden: Only admin allowed'];

    return [true, null];
}

// Router
switch ($method) {
    case 'GET':
        try {
            if (isset($_GET['id'])) {
                $stmt = $connect->prepare("SELECT o.*, u.perusahaan FROM tb_order o LEFT JOIN tb_user u ON o.id_user = u.id WHERE o.id = ? LIMIT 1");
                $stmt->execute([(int)$_GET['id']]);
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: ['error' => 'Record not found']);
            } elseif (isset($_GET['id_user'])) {
                $stmt = $connect->prepare("SELECT o.*, u.perusahaan FROM tb_order o LEFT JOIN tb_user u ON o.id_user = u.id WHERE o.id_user = ? ORDER BY o.expired DESC");
                $stmt->execute([(int)$_GET['id_user']]);
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            } else {
                $stmt = $connect->query("SELECT o.*, u.perusahaan FROM tb_order o LEFT JOIN tb_user u ON o.id_user = u.id ORDER BY o.id DESC");
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    case 'POST':
        // Validate token for POST requests
        $token = getBearerToken();
        if (!isValidToken($token)) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }
        
        // Check if user is admin
        [$auth, $msg] = verify_admin($connect);
        if (!$auth) {
            http_response_code(403);
            echo json_encode(['error' => $msg]);
            break;
        }

        $fields = ['id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
        foreach ($fields as $f) {
            if (empty($input[$f])) {
                http_response_code(400);
                echo json_encode(['error' => "Missing field: $f"]);
                return;
            }
        }

        $stmt = $connect->prepare("INSERT INTO tb_order (" . implode(',', $fields) . ") VALUES (" . rtrim(str_repeat('?,', count($fields)), ',') . ")");
        $stmt->execute(array_map(fn($f) => $input[$f], $fields));

        echo json_encode(['message' => 'Record created', 'id' => $connect->lastInsertId()]);
        break;

    case 'PUT':
        // Validate token for PUT requests
        $token = getBearerToken();
        if (!isValidToken($token)) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }
        
        // Check if user is admin
        [$auth, $msg] = verify_admin($connect);
        if (!$auth) {
            http_response_code(403);
            echo json_encode(['error' => $msg]);
            break;
        }

        if (empty($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID is required']);
            break;
        }

        $id = (int)$input['id'];
        unset($input['id']);

        $fields = [];
        $values = [];
        foreach ($input as $k => $v) {
            $fields[] = "$k = ?";
            $values[] = $v;
        }
        $values[] = $id;

        $stmt = $connect->prepare("UPDATE tb_order SET " . implode(',', $fields) . " WHERE id = ?");
        $stmt->execute($values);

        echo json_encode(['message' => 'Record updated']);
        break;

    case 'DELETE':
        // Validate token for DELETE requests
        $token = getBearerToken();
        if (!isValidToken($token)) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }
        
        // Check if user is admin
        [$auth, $msg] = verify_admin($connect);
        if (!$auth) {
            http_response_code(403);
            echo json_encode(['error' => $msg]);
            break;
        }

        if (empty($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID is required']);
            break;
        }

        $stmt = $connect->prepare("DELETE FROM tb_order WHERE id = ?");
        $stmt->execute([(int)$input['id']]);

        echo json_encode(['message' => 'Record deleted']);
        break;

    case 'PATCH':
        // Validate token for PATCH requests
        $token = getBearerToken();
        if (!isValidToken($token)) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }
        
        // Check if user is admin
        [$auth, $msg] = verify_admin($connect);
        if (!$auth) {
            http_response_code(403);
            echo json_encode(['error' => $msg]);
            break;
        }

        if (empty($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID is required']);
            break;
        }

        $id = (int)$input['id'];
        unset($input['id']);

        $fields = [];
        $values = [];
        foreach ($input as $k => $v) {
            $fields[] = "$k = ?";
            $values[] = $v;
        }
        $values[] = $id;

        $stmt = $connect->prepare("UPDATE tb_order SET " . implode(',', $fields) . " WHERE id = ?");
        $stmt->execute($values);

        echo json_encode(['message' => 'Record updated']);
        break;
        
    case 'SEARCH':
        try {
            // Get token and verify admin for full search capability
            $token = getBearerToken();
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Validate token
            if (!isValidToken($token)) {
                http_response_code(401);
                echo json_encode(['message' => 'Unauthorized']);
                exit();
            }
            
            $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Invalid token']);
                break;
            }
            
            $id_user = $user['id'];
            $is_admin = ($user['role'] === 'admin');
            
            // Get search term
            $search_term = isset($input['search']) ? $input['search'] : '';
            if (empty($search_term) && isset($_GET['search'])) {
                $search_term = $_GET['search'];
            }
            
            if (empty($search_term)) {
                http_response_code(400);
                echo json_encode(['error' => 'Search term is required']);
                break;
            }
            
            // Prepare search query
            $search_param = "%$search_term%";
            
            // Different query for admin and regular users
            if ($is_admin) {
                // Admin can search all orders
                $sql = "SELECT o.*, u.nama as user_name, u.email as user_email 
                        FROM tb_order o 
                        JOIN tb_user u ON o.id_user = u.id 
                        WHERE o.aplikasi LIKE ? 
                        OR o.lisensi LIKE ? 
                        OR o.status LIKE ? 
                        OR o.kode LIKE ? 
                        OR u.nama LIKE ? 
                        OR u.email LIKE ? 
                        ORDER BY o.expired DESC";
                $stmt = $connect->prepare($sql);
                $stmt->execute([$search_param, $search_param, $search_param, $search_param, $search_param, $search_param]);
            } else {
                // Regular users can only search their own orders
                $sql = "SELECT * FROM tb_order 
                        WHERE id_user = ? 
                        AND (aplikasi LIKE ? 
                        OR lisensi LIKE ? 
                        OR status LIKE ? 
                        OR kode LIKE ?) 
                        ORDER BY expired DESC";
                $stmt = $connect->prepare($sql);
                $stmt->execute([$id_user, $search_param, $search_param, $search_param, $search_param]);
            }
            
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($result);
        } catch (PDOException $e) {
            debug_log('SEARCH error:', $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
