<?php
// Script untuk mengubah semua referensi ke file HTML dan folder newapi dalam semua file PHP

// Fungsi untuk mengubah referensi dalam file
function updateReferences($filePath) {
    if (!file_exists($filePath)) {
        echo "File tidak ditemukan: $filePath\n";
        return false;
    }
    
    // Baca konten file
    $content = file_get_contents($filePath);
    
    // Ubah referensi ke file HTML
    $content = preg_replace('/\.html(["\'])/', '.php$1', $content);
    
    // Ubah referensi ke folder newapi
    $content = str_replace('../../newapi/', 'api/', $content);
    $content = str_replace('../newapi/', '../api/', $content);
    $content = str_replace('./newapi/', './api/', $content);
    $content = str_replace('/newapi/', '/api/', $content);
    
    // Tulis kembali konten yang sudah diubah
    file_put_contents($filePath, $content);
    
    echo "Berhasil mengubah referensi dalam file: $filePath\n";
    return true;
}

// Fungsi untuk mencari semua file PHP dalam folder
function findPhpFiles($dir) {
    $phpFiles = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $phpFiles[] = $file->getPathname();
        }
    }
    
    return $phpFiles;
}

// Folder yang akan diproses
$folders = [
    __DIR__ . '/public/components',
    __DIR__ . '/public/tables',
    __DIR__ . '/public/test'
];

// Proses semua file PHP dalam folder
foreach ($folders as $folder) {
    if (!is_dir($folder)) {
        echo "Folder tidak ditemukan: $folder\n";
        continue;
    }
    
    echo "Memproses folder: $folder\n";
    $phpFiles = findPhpFiles($folder);
    
    foreach ($phpFiles as $phpFile) {
        updateReferences($phpFile);
    }
}

echo "Selesai mengubah semua referensi.\n";
?>