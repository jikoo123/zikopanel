<?php
/**
 * Status Mapper - Fungsi untuk memetakan nilai status antara database dan frontend
 * 
 * File ini berisi fungsi-fungsi untuk memetakan nilai status dari database ke frontend
 * dan sebaliknya. Ini memastikan konsistensi tampilan status di frontend meskipun
 * nilai di database mungkin berbeda.
 */

/**
 * Memetakan nilai status dari database ke nilai yang ditampilkan di frontend
 * 
 * @param string $dbStatus Nilai status dari database
 * @return string Nilai status untuk ditampilkan di frontend
 */
function mapDatabaseStatusToFrontend($dbStatus) {
    if (empty($dbStatus)) {
        return 'Pending';
    }
    
    $dbStatus = strtolower($dbStatus);
    
    switch ($dbStatus) {
        case 'approved':
        case 'completed':
        case 'aktif':
            return 'Aktif';
            
        case 'rejected':
        case 'tidak aktif':
            return 'Tidak Aktif';
            
        case 'pending':
            return 'Pending';
            
        default:
            return 'Pending'; // Default ke Pending jika tidak dikenali
    }
}

/**
 * Memetakan nilai status dari frontend ke nilai yang disimpan di database
 * 
 * @param string $frontendStatus Nilai status dari frontend
 * @return string Nilai status untuk disimpan di database
 */
function mapFrontendStatusToDatabase($frontendStatus) {
    if (empty($frontendStatus)) {
        return 'pending';
    }
    
    $frontendStatus = strtolower($frontendStatus);
    
    switch ($frontendStatus) {
        case 'aktif':
            return 'approved';
            
        case 'tidak aktif':
            return 'rejected';
            
        case 'pending':
            return 'pending';
            
        default:
            return 'pending'; // Default ke pending jika tidak dikenali
    }
}
?>