<?php
/**
 * Router untuk PHP built-in server
 * Menangani URL rewriting untuk mengakses file PHP di root folder
 */

// Mendapatkan URI yang diminta
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Jika URI dimulai dengan /zikopanel/
if (strpos($uri, '/zikopanel/') === 0) {
    // Hapus /zikopanel/ dari URI
    $path = substr($uri, strlen('/zikopanel/'));
    
    // Jika path kosong, arahkan ke dashboard.php
    if (empty($path)) {
        include 'dashboard.php';
        exit;
    }
    
    // Jika file ada di root, gunakan file tersebut
    if (file_exists($path)) {
        include $path;
        exit;
    }
    
    // File tidak ditemukan di root
    // Tidak perlu mencari di public/pages karena sudah dipindahkan ke root
}

// Tangani permintaan ke file statis di folder public
if (preg_match('/\.(css|js|png|jpg|jpeg|gif|svg)$/', $uri)) {
    // Jika file ada di public, gunakan file tersebut
    $file_path = 'public' . $uri;
    if (file_exists($file_path)) {
        // Set header berdasarkan tipe file
        $ext = pathinfo($file_path, PATHINFO_EXTENSION);
        switch ($ext) {
            case 'css':
                header('Content-Type: text/css');
                break;
            case 'js':
                header('Content-Type: application/javascript');
                break;
            case 'png':
                header('Content-Type: image/png');
                break;
            case 'jpg':
            case 'jpeg':
                header('Content-Type: image/jpeg');
                break;
            case 'gif':
                header('Content-Type: image/gif');
                break;
            case 'svg':
                header('Content-Type: image/svg+xml');
                break;
        }
        readfile($file_path);
        exit;
    }
}

// Jika tidak ada aturan khusus, biarkan PHP built-in server menangani permintaan
return false;
?>