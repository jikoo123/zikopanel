<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set CORS headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, SEARCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Access-Control-Max-Age: 86400'); // 24 hours

// Handle preflight OPTIONS request first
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

// Include database connection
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

debug_log('Content-Type:', $content_type);
debug_log('Parsed Input:', $input);

// Helper function to get token from various sources
function get_token() {
    $headers = getallheaders();
    $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
    
    // If token not in header, try GET or POST parameters
    if (!$token && isset($_GET['token'])) {
        $token = $_GET['token'];
    } elseif (!$token && isset($_POST['token'])) {
        $token = $_POST['token'];
    }
    
    // If still no token, try cookie
    if (!$token && isset($_COOKIE['token'])) {
        $token = $_COOKIE['token'];
    }
    
    return $token;
}

// Helper function to verify admin role
function verify_admin($connect, $token) {
    if (!$token) {
        return false;
    }
    
    $stmt = $connect->prepare("SELECT role FROM tb_user WHERE token = ? LIMIT 1");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return ($user && $user['role'] === 'admin');
}

switch($method) {
    case 'GET':
        try {
            // Get and validate token
            $token = get_token();
            
            // If token not found, reject access
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Verify token and get user ID
            $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Invalid token']);
                break;
            }
            
            $id_user = $user['id'];
            
            // Check if specific ID is requested
            if (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $stmt = $connect->prepare("SELECT * FROM tb_order WHERE id = ? AND id_user = ? LIMIT 1");
                $stmt->execute([$id, $id_user]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($result) {
                    echo json_encode($result);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Record not found']);
                }
            } else {
                // Get all records for this user with specific fields for user role
                $stmt = $connect->prepare("SELECT aplikasi, lisensi, jumlah_user, jumlah_toko, status, expired FROM tb_order WHERE id_user = ? ORDER BY expired DESC");
                $stmt->execute([$id_user]);
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Format data for DataTables
                $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
                $recordsTotal = count($result);
                $recordsFiltered = $recordsTotal;
                
                $response = [
                    'draw' => $draw,
                    'recordsTotal' => $recordsTotal,
                    'recordsFiltered' => $recordsFiltered,
                    'data' => $result
                ];
                
                echo json_encode($response);
            }
        } catch (PDOException $e) {
            debug_log('GET error:', $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        try {
            // Periksa token untuk validasi pengguna
            $headers = getallheaders();
            $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
            
            // Jika token tidak ada, coba ambil dari parameter GET atau POST
            if (!$token && isset($_GET['token'])) {
                $token = $_GET['token'];
            } elseif (!$token && isset($_POST['token'])) {
                $token = $_POST['token'];
            }
            
            // Jika token masih tidak ada, coba ambil dari cookie
            if (!$token && isset($_COOKIE['token'])) {
                $token = $_COOKIE['token'];
            }
            
            // Jika token tidak ditemukan, tolak akses
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Verifikasi token dan dapatkan id_user
            $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Invalid token']);
                break;
            }
            
            $id_user = $user['id'];
            
            // Validate required fields
            $required_fields = ['aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
            $missing_fields = [];
            
            foreach ($required_fields as $field) {
                if (!isset($input[$field]) || $input[$field] === '') {
                    $missing_fields[] = $field;
                }
            }
            
            if (!empty($missing_fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
                break;
            }
            
            // Insert new record with the user's id_user
            $stmt = $connect->prepare("INSERT INTO tb_order (id_user, aplikasi, lisensi, qty, setup_price, annual_price, jumlah_user, jumlah_toko, status, kode, expired) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $id_user,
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
                'message' => 'Order created successfully',
                'id' => $id
            ]);
        } catch (PDOException $e) {
            debug_log('POST error:', $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create order: ' . $e->getMessage()]);
        }
        break;

    case 'PUT':
        try {
            // Get and validate token
            $token = get_token();
            
            // If token not found, reject access
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Verify token and get user ID
            $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Invalid token']);
                break;
            }
            
            $id_user = $user['id'];
            
            // Check if ID is provided
            if (!isset($input['id']) || empty($input['id'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Order ID is required']);
                break;
            }
            
            $id = (int)$input['id'];
            
            // Check if order exists and belongs to user
            $stmt = $connect->prepare("SELECT * FROM tb_order WHERE id = ? AND id_user = ? LIMIT 1");
            $stmt->execute([$id, $id_user]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                http_response_code(404);
                echo json_encode(['error' => 'Order not found or access denied']);
                break;
            }
            
            // Allowed fields for update
            $allowed_fields = ['aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
            $update_fields = [];
            $params = [];
            
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $update_fields[] = "$field = ?"; 
                    $params[] = $input[$field];
                }
            }
            
            if (empty($update_fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'No valid fields to update']);
                break;
            }
            
            // Add ID and user ID to params
            $params[] = $id;
            $params[] = $id_user;
            
            // Update order
            $sql = "UPDATE tb_order SET " . implode(", ", $update_fields) . " WHERE id = ? AND id_user = ?"; 
            $stmt = $connect->prepare($sql);
            $stmt->execute($params);
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['message' => 'Order updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'No changes made to the order']);
            }
        } catch (PDOException $e) {
            debug_log('PUT error:', $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update order: ' . $e->getMessage()]);
        }
        break;
        
    case 'DELETE':
        try {
            // Get and validate token
            $token = get_token();
            
            // If token not found, reject access
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Verify token and get user ID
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
            
            // Get order ID from input or query parameters
            $id = null;
            if (isset($input['id'])) {
                $id = (int)$input['id'];
            } elseif (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
            }
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Order ID is required']);
                break;
            }
            
            // Check if order exists and belongs to user (or user is admin)
            if ($is_admin) {
                $stmt = $connect->prepare("SELECT * FROM tb_order WHERE id = ? LIMIT 1");
                $stmt->execute([$id]);
            } else {
                $stmt = $connect->prepare("SELECT * FROM tb_order WHERE id = ? AND id_user = ? LIMIT 1");
                $stmt->execute([$id, $id_user]);
            }
            
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                http_response_code(404);
                echo json_encode(['error' => 'Order not found or access denied']);
                break;
            }
            
            // Delete order
            if ($is_admin) {
                $stmt = $connect->prepare("DELETE FROM tb_order WHERE id = ?");
                $stmt->execute([$id]);
            } else {
                $stmt = $connect->prepare("DELETE FROM tb_order WHERE id = ? AND id_user = ?");
                $stmt->execute([$id, $id_user]);
            }
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['message' => 'Order deleted successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Failed to delete order']);
            }
        } catch (PDOException $e) {
            debug_log('DELETE error:', $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete order: ' . $e->getMessage()]);
        }
        break;
        
    case 'PATCH':
        try {
            // Get and validate token
            $token = get_token();
            
            // If token not found, reject access
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Verify token and get user ID
            $stmt = $connect->prepare("SELECT id, role FROM tb_user WHERE token = ? LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Invalid token']);
                break;
            }
            
            $id_user = $user['id'];
            
            // Check if ID is provided
            if (!isset($input['id']) || empty($input['id'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Order ID is required']);
                break;
            }
            
            $id = (int)$input['id'];
            
            // Check if order exists and belongs to user
            $stmt = $connect->prepare("SELECT * FROM tb_order WHERE id = ? AND id_user = ? LIMIT 1");
            $stmt->execute([$id, $id_user]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                http_response_code(404);
                echo json_encode(['error' => 'Order not found or access denied']);
                break;
            }
            
            // Allowed fields for update
            $allowed_fields = ['aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
            $update_fields = [];
            $params = [];
            
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $update_fields[] = "$field = ?"; 
                    $params[] = $input[$field];
                }
            }
            
            if (empty($update_fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'No valid fields to update']);
                break;
            }
            
            // Add ID and user ID to params
            $params[] = $id;
            $params[] = $id_user;
            
            // Update order
            $sql = "UPDATE tb_order SET " . implode(", ", $update_fields) . " WHERE id = ? AND id_user = ?"; 
            $stmt = $connect->prepare($sql);
            $stmt->execute($params);
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['message' => 'Order updated successfully']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'No changes made to the order']);
            }
        } catch (PDOException $e) {
            debug_log('PATCH error:', $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update order: ' . $e->getMessage()]);
        }
        break;
        
    case 'SEARCH':
        try {
            // Get and validate token
            $token = get_token();
            
            // If token not found, reject access
            if (!$token) {
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized: Token not provided']);
                break;
            }
            
            // Verify token and get user ID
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
            
            // Search term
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
            
            // Format data for DataTables
            $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
            $recordsTotal = count($result);
            $recordsFiltered = $recordsTotal;
            
            $response = [
                'draw' => $draw,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $result
            ];
            
            echo json_encode($response);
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