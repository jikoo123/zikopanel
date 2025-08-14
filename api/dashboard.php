<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Koneksi ke database
try {
    $connect = new PDO("mysql:host=localhost;dbname=newapiapp_db", 'root', '');
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fungsi untuk mendapatkan data bulanan dari tabel
    function getMonthlyData($connect, $table, $status_condition = "status = 'Aktif'") {
        $data = [];
        $labels = [];
        
        // Mendapatkan 6 bulan terakhir
        $current_month = date('n'); // 1-12
        $current_year = date('Y');
        
        for ($i = 5; $i >= 0; $i--) {
            $month = $current_month - $i;
            $year = $current_year;
            
            if ($month <= 0) {
                $month += 12;
                $year -= 1;
            }
            
            $month_start = sprintf("%04d-%02d-01", $year, $month);
            $month_end = date('Y-m-t', strtotime($month_start));
            
            // Query untuk menghitung jumlah pesanan aktif per bulan
            $sql = "SELECT COUNT(DISTINCT id_user) as total FROM $table 
                    WHERE $status_condition 
                    AND created_at BETWEEN '$month_start' AND '$month_end 23:59:59'";
            
            $stmt = $connect->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Tambahkan data ke array
            $data[] = (int)$result['total'];
            
            // Format nama bulan dalam bahasa Indonesia
            $month_names = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $labels[] = $month_names[$month - 1];
        }
        
        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
    
    // Hitung pengguna aktif untuk ABSENO (status = 'Aktif')
    $stmt = $connect->prepare("SELECT COUNT(DISTINCT id_user) as total FROM tb_abseno WHERE status = 'Aktif'");
    $stmt->execute();
    $absenoActiveUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Hitung pengguna aktif untuk BIMA (status = 'Aktif')
    $stmt = $connect->prepare("SELECT COUNT(DISTINCT id_user) as total FROM tb_order WHERE status = 'Aktif'");
    $stmt->execute();
    $bimaActiveUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Hitung pengguna aktif untuk WACS (status = 'Aktif')
    $stmt = $connect->prepare("SELECT COUNT(DISTINCT id_user) as total FROM tb_wacs WHERE status = 'Aktif'");
    $stmt->execute();
    $wacsActiveUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Hitung total pengguna aktif (gabungan dari semua aplikasi)
    $totalActiveUsers = $absenoActiveUsers + $bimaActiveUsers + $wacsActiveUsers;
    
    // Dapatkan data bulanan untuk setiap aplikasi
    $absenoMonthlyData = getMonthlyData($connect, 'tb_abseno');
    $bimaMonthlyData = getMonthlyData($connect, 'tb_order');
    $wacsMonthlyData = getMonthlyData($connect, 'tb_wacs');
    
    // Hitung pertumbuhan mingguan dan bulanan berdasarkan data aktual
    // Pertumbuhan mingguan (7 hari terakhir vs 7 hari sebelumnya)
    function calculateGrowth($connect, $table, $days) {
        $today = date('Y-m-d');
        $period_end = $today;
        $period_start = date('Y-m-d', strtotime("-$days days"));
        $previous_period_end = date('Y-m-d', strtotime("-$days days"));
        $previous_period_start = date('Y-m-d', strtotime("-" . ($days * 2) . " days"));
        
        // Jumlah pesanan dalam periode saat ini
        $stmt = $connect->prepare("SELECT COUNT(DISTINCT id_user) as total FROM $table 
                                WHERE status = 'Aktif' 
                                AND created_at BETWEEN '$period_start' AND '$period_end 23:59:59'");
        $stmt->execute();
        $current = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Jumlah pesanan dalam periode sebelumnya
        $stmt = $connect->prepare("SELECT COUNT(DISTINCT id_user) as total FROM $table 
                                WHERE status = 'Aktif' 
                                AND created_at BETWEEN '$previous_period_start' AND '$previous_period_end 23:59:59'");
        $stmt->execute();
        $previous = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Hitung pertumbuhan dalam persentase
        if ($previous > 0) {
            return round((($current - $previous) / $previous) * 100);
        } else if ($current > 0) {
            return 100; // Jika sebelumnya 0 dan sekarang ada, pertumbuhan 100%
        } else {
            return 0; // Jika keduanya 0, tidak ada pertumbuhan
        }
    }
    
    // Hitung pertumbuhan untuk setiap aplikasi
    $absenoWeeklyGrowth = calculateGrowth($connect, 'tb_abseno', 7);
    $absenoMonthlyGrowth = calculateGrowth($connect, 'tb_abseno', 30);
    $bimaWeeklyGrowth = calculateGrowth($connect, 'tb_order', 7);
    $bimaMonthlyGrowth = calculateGrowth($connect, 'tb_order', 30);
    $wacsWeeklyGrowth = calculateGrowth($connect, 'tb_wacs', 7);
    $wacsMonthlyGrowth = calculateGrowth($connect, 'tb_wacs', 30);
    
    // Buat data untuk respons
    $dashboardData = [
        "totalActiveUsers" => $totalActiveUsers,
        "apps" => [
            [
                "name" => "ABSENO",
                "activeUsers" => $absenoActiveUsers,
                "icon" => "../images/ABSENO.png",
                "weeklyGrowth" => $absenoWeeklyGrowth,
                "monthlyGrowth" => $absenoMonthlyGrowth,
                "monthlyData" => $absenoMonthlyData
            ],
            [
                "name" => "BIMA",
                "activeUsers" => $bimaActiveUsers,
                "icon" => "../images/BIMA.png",
                "weeklyGrowth" => $bimaWeeklyGrowth,
                "monthlyGrowth" => $bimaMonthlyGrowth,
                "monthlyData" => $bimaMonthlyData
            ],
            [
                "name" => "WACS",
                "activeUsers" => $wacsActiveUsers,
                "icon" => "../images/WACS.png",
                "weeklyGrowth" => $wacsWeeklyGrowth,
                "monthlyGrowth" => $wacsMonthlyGrowth,
                "monthlyData" => $wacsMonthlyData
            ]
        ],
        "userDistribution" => [
            "labels" => ["ABSENO", "BIMA", "WACS"],
            "data" => [$absenoActiveUsers, $bimaActiveUsers, $wacsActiveUsers],
            "colors" => ["rgba(106, 17, 203, 0.7)", "rgba(37, 117, 252, 0.7)", "rgba(25, 135, 84, 0.7)"]
        ]
    ];
    
    echo json_encode($dashboardData);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>