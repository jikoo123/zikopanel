<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS, SEARCH');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Data dummy untuk status aplikasi
$data = [
    'abseno' => [
        'aktif' => rand(50, 100),
        'tidak_aktif' => rand(10, 30),
        'pending' => rand(5, 20)
    ],
    'bima' => [
        'aktif' => rand(60, 120),
        'tidak_aktif' => rand(15, 40),
        'pending' => rand(8, 25)
    ],
    'wacs' => [
        'aktif' => rand(40, 90),
        'tidak_aktif' => rand(10, 35),
        'pending' => rand(5, 15)
    ]
];

echo json_encode($data);