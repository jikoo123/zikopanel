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

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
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

// Debug logging
function debug_log($message, $data = null) {
    $log = date('Y-m-d H:i:s') . ' - ' . $message;
    if ($data !== null) {
        $log .= ' - ' . print_r($data, true);
    }
    error_log($log);
}

/**
 * Fungsi untuk mengirim email notifikasi
 * 
 * @param string $to Alamat email penerima
 * @param string $subject Subjek email
 * @param string $message Isi pesan email
 * @return bool Status pengiriman email
 */
function sendEmail($to, $subject, $message) {
    // Set header email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: BIMA Cloud <noreply@bimacloud.id>" . "\r\n";
    
    // Kirim email
    $sent = mail($to, $subject, $message, $headers);
    
    // Log hasil pengiriman
    debug_log("Email sent to $to with subject '$subject'", ['status' => $sent ? 'success' : 'failed']);
    
    return $sent;
}

/**
 * Fungsi untuk memeriksa langganan yang akan berakhir
 * dan mengirim notifikasi email
 */
function checkExpiringSubscriptions() {
    global $connect;
    
    try {
        // Ambil tanggal hari ini
        $today = date('Y-m-d');
        
        // Hitung tanggal 30 hari dari sekarang
        $thirtyDaysLater = date('Y-m-d', strtotime('+30 days'));
        
        // Query untuk mendapatkan langganan yang akan berakhir dalam 30 hari
        $stmt = $connect->prepare(
            "SELECT o.*, u.email, u.nama 
             FROM tb_order o 
             JOIN tb_user u ON o.id_user = u.id 
             WHERE o.aplikasi = 'BIMA Cloud' 
             AND o.status = 1 
             AND o.expired BETWEEN ? AND ? 
             ORDER BY o.expired ASC"
        );
        
        $stmt->execute([$today, $thirtyDaysLater]);
        $expiringSubscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $emailsSent = 0;
        $emailsFailed = 0;
        
        // Kirim email notifikasi untuk setiap langganan
        foreach ($expiringSubscriptions as $subscription) {
            // Hitung sisa hari
            $expiredDate = new DateTime($subscription['expired']);
            $currentDate = new DateTime($today);
            $interval = $currentDate->diff($expiredDate);
            $daysRemaining = $interval->days;
            
            // Siapkan subjek dan pesan email
            $subject = "Pemberitahuan: Langganan BIMA Cloud Anda akan berakhir dalam $daysRemaining hari";
            
            // Buat template email HTML
            $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #0d6efd; color: white; padding: 10px 20px; text-align: center; }
                    .content { padding: 20px; background-color: #f9f9f9; }
                    .footer { font-size: 12px; text-align: center; margin-top: 20px; color: #666; }
                    .button { display: inline-block; background-color: #0d6efd; color: white; padding: 10px 20px; 
                              text-decoration: none; border-radius: 5px; margin-top: 20px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>BIMA Cloud</h2>
                    </div>
                    <div class='content'>
                        <p>Halo {$subscription['nama']},</p>
                        <p>Kami ingin memberitahukan bahwa langganan BIMA Cloud Anda akan berakhir dalam <strong>$daysRemaining hari</strong> pada tanggal <strong>{$subscription['expired']}</strong>.</p>
                        <p>Detail langganan Anda:</p>
                        <ul>
                            <li>Paket: {$subscription['lisensi']}</li>
                            <li>Jumlah User: {$subscription['jumlah_user']}</li>
                            <li>Jumlah Toko: {$subscription['jumlah_toko']}</li>
                            <li>Biaya Perpanjangan: Rp " . number_format($subscription['annual_price'], 0, ',', '.') . "</li>
                        </ul>
                        <p>Untuk menjaga kelangsungan layanan, silakan perpanjang langganan Anda melalui halaman Billing Info di panel BIMA Cloud Anda.</p>
                        <a href='https://bimacloud.id/login' class='button'>Login ke BIMA Cloud</a>
                        <p>Jika Anda memiliki pertanyaan, silakan hubungi tim dukungan kami.</p>
                        <p>Terima kasih atas kepercayaan Anda menggunakan BIMA Cloud.</p>
                    </div>
                    <div class='footer'>
                        <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
                        <p>&copy; " . date('Y') . " BIMA Cloud. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Kirim email
            $emailSent = sendEmail($subscription['email'], $subject, $message);
            
            if ($emailSent) {
                $emailsSent++;
            } else {
                $emailsFailed++;
            }
        }
        
        // Return hasil
        return [
            'success' => true,
            'total_subscriptions' => count($expiringSubscriptions),
            'emails_sent' => $emailsSent,
            'emails_failed' => $emailsFailed
        ];
        
    } catch (PDOException $e) {
        debug_log('Error checking expiring subscriptions:', $e->getMessage());
        return [
            'success' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ];
    } catch (Exception $e) {
        debug_log('General error:', $e->getMessage());
        return [
            'success' => false,
            'error' => 'Error: ' . $e->getMessage()
        ];
    }
}

// Handle request
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Cek parameter token untuk keamanan
        $token = isset($_GET['token']) ? $_GET['token'] : null;
        
        // Verifikasi token (bisa diganti dengan metode autentikasi yang lebih aman)
        if ($token !== 'bima_cloud_notification_token') {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            break;
        }
        
        // Jalankan pengecekan langganan dan kirim notifikasi
        $result = checkExpiringSubscriptions();
        echo json_encode($result);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>