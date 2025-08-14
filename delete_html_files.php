<?php
// Script untuk menghapus semua file HTML dari proyek

// Fungsi untuk menghapus file HTML dalam folder
function deleteHtmlFiles($dir) {
    $deletedFiles = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'html') {
            $filePath = $file->getPathname();
            if (unlink($filePath)) {
                $deletedFiles[] = $filePath;
                echo "Berhasil menghapus file: $filePath\n";
            } else {
                echo "Gagal menghapus file: $filePath\n";
            }
        }
    }
    
    return $deletedFiles;
}

// Folder yang akan diproses
$folder = __DIR__ . '/public';

if (!is_dir($folder)) {
    echo "Folder tidak ditemukan: $folder\n";
    exit;
}

echo "Memproses folder: $folder\n";
$deletedFiles = deleteHtmlFiles($folder);

echo "Total file HTML yang dihapus: " . count($deletedFiles) . "\n";
echo "Selesai menghapus semua file HTML.\n";
?>