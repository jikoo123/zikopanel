<?php
/**
 * Script untuk mengubah referensi path dalam file PHP yang dipindahkan dari public/pages ke root
 */

// Daftar file PHP di root yang perlu diperbarui
$files = glob('*.php');

echo "Memulai pembaruan referensi path dalam file PHP...\n";
$count = 0;

foreach ($files as $file) {
    // Baca konten file
    $content = file_get_contents($file);
    
    if ($content === false) {
        echo "Gagal membaca file: {$file}\n";
        continue;
    }
    
    // Simpan konten asli untuk perbandingan
    $originalContent = $content;
    
    // Ubah referensi CSS dan JS
    $content = str_replace('public/css/', 'public/css/', $content);
    $content = str_replace('public/js/', 'public/js/', $content);
    $content = str_replace('public/img/', 'public/img/', $content);
    $content = str_replace('public/components/', 'public/components/', $content);
    $content = str_replace('public/tables/', 'public/tables/', $content);
    $content = str_replace('public/test/', 'public/test/', $content);
    
    // Ubah referensi API
    $content = str_replace('api/', 'api/', $content);
    
    // Jika ada perubahan, tulis kembali file
    if ($content !== $originalContent) {
        if (file_put_contents($file, $content) !== false) {
            echo "Berhasil memperbarui referensi path dalam file: {$file}\n";
            $count++;
        } else {
            echo "Gagal menulis ke file: {$file}\n";
        }
    } else {
        echo "Tidak ada perubahan diperlukan untuk file: {$file}\n";
    }
}

echo "\nTotal file yang diperbarui: {$count}\n";
echo "Selesai memperbarui referensi path.\n";
?>