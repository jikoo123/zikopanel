<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['token']) || !isset($_SESSION['role'])) {
    // Jika session tidak ada, redirect ke halaman yang akan membuat session dari localStorage
    echo '<script>
    // Coba buat session dari localStorage
    const token = localStorage.getItem("token");
    if (token) {
        fetch("/zikopanel/api/create_session.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ token: token })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Session berhasil dibuat, reload halaman
                window.location.reload();
            } else {
                // Token tidak valid, redirect ke login
                window.location.href = "/zikopanel/login.php";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            window.location.href = "/zikopanel/login.php";
        });
    } else {
        // Tidak ada token, redirect ke login
        window.location.href = "/zikopanel/login.php";
    }
    </script>';
    exit();
}

// Cek apakah user memiliki role admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: /zikopanel/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Abseno</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../include/css/layout.css">
<link rel="stylesheet" href="../../include/css/style.css">
  <link rel="stylesheet" href="../../include/css/floating-whatsapp.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      color: #333;
      line-height: 1.6;
      overflow-x: hidden;
    }
    
    .main-content {
      padding-top: 90px; /* Space for fixed topbar */
      min-height: 100vh;
    }
    
    .dashboard-container {
      padding: 2rem;
      max-width: 1400px;
      margin: 0 auto;
    }
    
    /* Hide admin-only columns for user role */
    .admin-only {
      display: table-cell;
    }
    
    /* Mobile Card Styling */
    .mobile-card {
      display: none;
      margin-bottom: 15px;
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
      padding: 15px;
      background-color: #fff;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
      overflow: hidden;
    }
    
    .mobile-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    }
    
    .mobile-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    /* Ripple effect */
    .mobile-card {
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }
    
    .ripple {
      position: absolute;
      border-radius: 50%;
      background-color: rgba(106, 17, 203, 0.2);
      transform: scale(0);
      animation: ripple 0.6s linear;
      pointer-events: none;
      z-index: 0;
    }
    
    @keyframes ripple {
      to {
        transform: scale(2);
        opacity: 0;
      }
    }
    
    .mobile-card .card-header {
      font-weight: 700;
      border-bottom: 1px solid #f0f2f5;
      padding-bottom: 12px;
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #6a11cb;
    }
    
    .mobile-card .card-content {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    
    .mobile-card .card-content .item {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px solid #f8f9fa;
      transition: all 0.3s ease;
    }
    
    .mobile-card .card-content .item:hover {
      background-color: rgba(106, 17, 203, 0.05);
      border-radius: 8px;
      padding-left: 8px;
      padding-right: 8px;
    }
    
    .mobile-card .card-content .item:last-child {
      border-bottom: none;
    }
    
    .mobile-card .card-content .item .label {
      font-weight: 600;
      color: #495057;
      transition: color 0.3s ease;
    }
    
    .mobile-card .card-content .item:hover .label {
      color: #6a11cb;
    }
    
    .mobile-card .card-content .item .value {
      font-weight: 500;
      color: #212529;
    }
    
    .mobile-card .card-footer {
      margin-top: 15px;
      padding-top: 12px;
      border-top: 1px solid #f0f2f5;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }
    
    .mobile-card .card-icon {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 80px;
      color: rgba(106, 17, 203, 0.03);
      z-index: 0;
      transform: rotate(10deg);
      opacity: 0.5;
      transition: all 0.3s ease;
    }
    
    .mobile-card:hover .card-icon {
      transform: rotate(15deg) scale(1.1);
      opacity: 0.7;
    }
    
    .mobile-list-container {
      display: none;
      width: 100%;
    }
    
    /* Responsive table styles for mobile */
    @media screen and (max-width: 767px) {
      /* Hide the regular table on mobile */
      .table-responsive {
        display: none !important;
      }
      
      /* Show mobile cards instead */
      .mobile-card {
        display: block !important;
        width: 100%;
      }
      
      /* Style for mobile list view */
      .mobile-list-container {
        display: flex !important;
        flex-direction: column;
        gap: 15px;
        margin-top: 15px;
        width: 100%;
      }
      
      .card {
        padding: 15px !important;
        overflow-x: hidden;
        width: 100%;
        display: block;
      }
      
      .card-body {
        padding: 10px;
        width: 100%;
        display: block;
      }
      
      /* Pagination controls for mobile */
      .dataTables_paginate {
        display: flex;
        justify-content: center;
        margin-top: 20px;
      }
      
      /* Search box for mobile */
      .dataTables_filter {
        width: 100%;
        margin-bottom: 15px;
      }
      
      .dataTables_wrapper .dataTables_length select {
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
        background-color: #f8f9fa;
        font-size: 0.9rem;
        font-weight: 500;
        color: #333;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        transition: all 0.3s;
      }
      
      .dataTables_wrapper .dataTables_length select:focus {
        outline: none;
        border-color: #6a11cb;
        box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.1);
      }
      

      
      .dataTables_wrapper .dataTables_paginate {
        text-align: center;
        margin-top: 20px;
      }
      
      .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 8px 14px;
        margin: 0 3px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
        background-color: #f8f9fa;
        color: #333 !important;
        font-weight: 500;
        transition: all 0.3s;
      }
      
      .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: linear-gradient(135deg, rgba(106, 17, 203, 0.1) 0%, rgba(37, 117, 252, 0.1) 100%);
        border-color: rgba(106, 17, 203, 0.2);
      }
      
      .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white !important;
        border: none;
        box-shadow: 0 4px 10px rgba(37, 117, 252, 0.3);
      }
      
      .dataTables_wrapper .dataTables_info {
        text-align: center;
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 15px;
        font-weight: 500;
      }
      
      /* Penyesuaian untuk card di mobile */
      .card-body {
        padding: 10px;
        width: 100%;
        display: block;
      }
    }
    
    /* Modern Card Styling */
    .card {
      border-radius: 24px;
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
      border: none;
      transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s;
      overflow: hidden;
      background: #ffffff;
      position: relative;
      width: 100%;
    }
    
    /* Tambahan untuk tabel responsif */
    .table-responsive {
      width: 100%;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      padding-bottom: 15px; /* Tambahkan padding untuk scrollbar */
      margin-bottom: 15px;
      max-width: 100%;
      display: block;
      border-radius: 10px;
      box-shadow: inset 0 0 5px rgba(0,0,0,0.05);
    }
    
    /* Pastikan tabel menggunakan lebar penuh */
    table.dataTable {
      width: 100% !important;
      margin-left: 0 !important;
      margin-right: 0 !important;
      table-layout: auto; /* Ubah ke auto untuk penyesuaian otomatis lebar kolom */
      min-width: 1400px; /* Pastikan tabel memiliki lebar minimum yang cukup untuk semua kolom */
      border-collapse: separate;
      border-spacing: 0;
    }
    
    /* Pastikan header dan konten tabel sejajar */
    table.dataTable thead th,
    table.dataTable tbody td {
      box-sizing: border-box;
      text-align: center;
      position: relative;
    }
    
    /* Tambahkan garis vertikal untuk membantu penjajaran */
    table.dataTable thead th:not(:last-child):after {
      content: '';
      position: absolute;
      right: 0;
      top: 25%;
      height: 50%;
      width: 1px;
      background-color: rgba(255,255,255,0.3);
    }
    
    table.dataTable tbody td:not(:last-child):after {
      content: '';
      position: absolute;
      right: 0;
      top: 25%;
      height: 50%;
      width: 1px;
      background-color: rgba(0,0,0,0.05);
    }
    
    /* Atur lebar minimum untuk container tabel */
    .dataTables_wrapper {
      min-width: 100%;
      overflow-x: auto;
      padding-bottom: 5px;
      max-width: 100%;
    }
    
    /* Pastikan semua kolom terlihat dengan baik */
    @media screen and (min-width: 768px) {
      .dataTables_wrapper .dataTables_scroll {
        clear: both;
      }
      
      .dataTables_scrollBody {
        overflow-x: auto;
        overflow-y: auto;
      }
      
      /* Pastikan kolom status dan kode terlihat dengan baik */
      table.dataTable thead th:nth-child(10), /* Status */
      table.dataTable tbody td:nth-child(10) {
        min-width: 180px !important;
        max-width: none !important;
        overflow: visible !important;
      }
      
      table.dataTable thead th:nth-child(11), /* Kode */
      table.dataTable tbody td:nth-child(11) {
        min-width: 300px !important;
        max-width: none !important;
        overflow: visible !important;
      }
      
      table.dataTable thead th:nth-child(12), /* Expired */
      table.dataTable tbody td:nth-child(12) {
        min-width: 200px !important;
        max-width: none !important;
        overflow: visible !important;
      }
      
      /* Pastikan kolom aplikasi, jumlah user, jumlah toko terlihat dengan baik */
      table.dataTable thead th:nth-child(3), /* Aplikasi */
      table.dataTable tbody td:nth-child(3) {
        min-width: 150px !important;
        overflow: visible !important;
      }
      
      table.dataTable thead th:nth-child(8), /* Jumlah User */
      table.dataTable tbody td:nth-child(8) {
        min-width: 120px !important;
        overflow: visible !important;
      }
      
      table.dataTable thead th:nth-child(9), /* Jumlah Toko */
      table.dataTable tbody td:nth-child(9) {
        min-width: 120px !important;
        overflow: visible !important;
      }
    }
    
    .card:before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 6px;
      background: linear-gradient(90deg, #6a11cb, #2575fc);
      transform-origin: left;
      transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .card:hover:before {
      transform: scaleX(1.03);
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
    }
    
    .card .p-4 {
      padding: 2.2rem !important;
    }
    
    /* Table Header Styling */
    table.dataTable thead th {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      color: white;
      padding: 15px 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.85rem;
      border: none;
      position: relative;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.18);
      transition: all 0.3s ease;
      z-index: 1;
      white-space: nowrap;
      text-align: center;
      vertical-align: middle;
      width: auto !important;
    }
    
    table.dataTable thead th::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: rgba(255,255,255,0.3);
      transform: scaleX(0.7);
      transform-origin: center;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    table.dataTable thead th:hover::after {
      transform: scaleX(1);
      background: rgba(255,255,255,0.6);
    }
    
    table.dataTable thead th:hover {
      box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }
    
    table.dataTable thead th:hover {
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }
    
    table.dataTable thead th:after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(rgba(255,255,255,0.2), rgba(255,255,255,0));
      opacity: 0.3;
      transition: opacity 0.3s ease;
    }
    
    table.dataTable thead th:hover:after {
      opacity: 0.5;
    }
    
    /* Table Row Styling */
    table.dataTable tbody tr {
      transition: all 0.3s ease;
      border-radius: 8px;
      background-color: #ffffff;
    }
    
    table.dataTable tbody tr:hover {
      background-color: rgba(106, 17, 203, 0.05);
      transform: scale(1.01);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      z-index: 1;
      position: relative;
    }
    
    table.dataTable tbody td {
      padding: 15px 10px;
      vertical-align: middle;
      border-bottom: 1px solid #f0f2f5;
      font-size: 0.9rem;
      font-weight: 400;
      color: #495057;
      text-align: center;
      animation: fadeInCell 0.5s ease-out;
      width: auto !important;
    }
    
    @keyframes fadeInCell {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Khusus untuk kolom kode yang panjang */
    table.dataTable tbody td:nth-child(11) { /* Kolom Kode */
      white-space: normal; /* Biarkan teks panjang bisa wrap */
      word-break: break-all; /* Memungkinkan pemisahan kata di mana saja */
      min-width: 300px;
      max-width: 350px;
      overflow: visible !important; /* Pastikan konten tidak terpotong */
    }
    
    /* Khusus untuk kolom expired */
    table.dataTable tbody td:nth-child(12) { /* Kolom Expired */
      white-space: nowrap; /* Pastikan tanggal tidak terpotong */
      min-width: 200px;
      overflow: visible !important; /* Pastikan konten tidak terpotong */
    }
    
    /* Khusus untuk kolom status */
    table.dataTable tbody td:nth-child(10) { /* Kolom Status */
      white-space: nowrap; /* Pastikan status tidak terpotong */
      min-width: 180px;
      overflow: visible !important; /* Pastikan konten tidak terpotong */
    }
    
    /* Zebra striping for better readability */
    table.dataTable tbody tr:nth-of-type(odd) {
      background-color: rgba(0,0,0,0.02);
    }
    
    /* Highlight effect on row hover */
    table.dataTable tbody tr:hover td {
      background-color: rgba(106, 17, 203, 0.03);
    }
    
    /* Cell hover effect */
    table.dataTable tbody td:hover {
      background-color: rgba(106, 17, 203, 0.05);
    }
    
    /* Add subtle animation to table cells */
    @keyframes fadeInCell {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    table.dataTable tbody td {
      animation: fadeInCell 0.3s ease forwards;
      animation-delay: calc(var(--row-index, 0) * 0.05s);
      opacity: 0;
    }
    
    /* Add subtle border to cells for better separation */
    table.dataTable tbody td {
      border-bottom: 1px solid rgba(0,0,0,0.03);
    }
    
    /* Improve text readability */
    table.dataTable {
      font-size: 0.95rem;
      color: #333;
    }
    
    /* Status Badge Styling */
    .status-badge {
      padding: 6px 12px;
      border-radius: 50px;
      font-weight: 600;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      display: inline-block;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .status-badge:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }
    
    .status-active {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
    }
    
    .status-inactive {
      background: linear-gradient(135deg, #dc3545 0%, #ff4b2b 100%);
      color: white;
    }
    
    .status-pending {
      background: linear-gradient(135deg, #ffc107 0%, #F09819 100%);
      color: white;
    }
    
    .expired-danger {
      background: linear-gradient(135deg, #dc3545 0%, #ff4b2b 100%);
      color: white;
    }
    
    .expired-warning {
      background: linear-gradient(135deg, #ffc107 0%, #F09819 100%);
      color: white;
    }
    
    .expired-success {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
    }
    
    .app-badge {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      color: white;
      padding: 6px 12px;
      border-radius: 50px;
      font-weight: 600;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    /* Button Styling */
    .btn {
      border-radius: 50px;
      padding: 8px 20px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.8rem;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    
    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.1);
      z-index: -1;
      transform: translateY(100%);
      transition: transform 0.3s ease;
    }
    
    .btn:hover::before {
      transform: translateY(0);
    }
    
    .btn i {
      transition: transform 0.3s ease;
      display: inline-block;
      margin-right: 5px;
    }
    
    .btn:hover i {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    
    .btn:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(37, 117, 252, 0.2);
    }
    
    .btn-primary:hover {
      background: linear-gradient(135deg, #5b0fb0 0%, #1e68e0 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(37, 117, 252, 0.3);
    }
    
    .btn-danger {
      background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(255, 65, 108, 0.2);
    }
    
    .btn-danger:hover {
      background: linear-gradient(135deg, #e53a61 0%, #e54325 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(255, 65, 108, 0.3);
    }
    
    /* Action Buttons */
    .action-btn {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin: 0 3px;
      transition: all 0.2s;
    }
    
    .action-btn:hover {
      transform: translateY(-2px);
    }
    
    .action-btn i {
      font-size: 14px;
    }
    
    /* DataTable Controls Styling */
    .dataTables_wrapper .dataTables_length select {
      border-radius: 50px;
      padding: 8px 35px 8px 20px;
      border: 1px solid rgba(106, 17, 203, 0.2);
      background-color: #f8f9fa;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236a11cb' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: calc(100% - 12px) center;
      background-size: 12px;
    }
    
    .dataTables_wrapper .dataTables_length select:focus {
      border-color: #6a11cb;
      box-shadow: 0 4px 15px rgba(106, 17, 203, 0.15);
      outline: none;
    }
    
    .dataTables_wrapper .dataTables_length select:hover {
      background-color: #f0f0f0;
    }
    
    .dataTables_wrapper .dataTables_filter input {
      border-radius: 50px;
      border: 1px solid rgba(106, 17, 203, 0.2);
      padding: 10px 20px 10px 45px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='%236a11cb' class='bi bi-search' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'%3E%3C/path%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: 15px center;
      background-size: 18px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      width: 250px;
      font-weight: 500;
    }
    
    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #6a11cb;
      box-shadow: 0 4px 15px rgba(106, 17, 203, 0.15);
      outline: none;
      width: 280px;
    }
    
    .dataTables_wrapper .dataTables_filter input::placeholder {
      color: #aaa;
      font-style: italic;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 50px;
      padding: 8px 16px;
      margin: 0 4px;
      border: none !important;
      background: #f0f2f5;
      color: #444 !important;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .dataTables_wrapper .dataTables_info {
      font-weight: 500;
      color: #6c757d;
      padding-top: 15px;
      font-size: 0.9rem;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%) !important;
      color: white !important;
      box-shadow: 0 4px 10px rgba(37, 117, 252, 0.2);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #e0e4e9 !important;
      color: #000 !important;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
      background: linear-gradient(135deg, #5b0fb0 0%, #1e68e0 100%) !important;
      color: white !important;
    }
    
    /* Page Title */
    h1.fw-bold {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      color: transparent;
      font-weight: 700;
      letter-spacing: -0.5px;
      margin-bottom: 0;
    }
    
    /* Responsive table styles for mobile */

      
      /* Search box for mobile */
      .dataTables_filter {
        width: 100%;
        margin-bottom: 15px;
      }
      

      
      .dataTables_wrapper .dataTables_length, 
      .dataTables_wrapper .dataTables_filter {
        float: none;
        text-align: left;
        margin-bottom: 20px;
      }
      
      h1.fw-bold {
        font-size: 1.75rem;
      }
    }
  </style>
</head>
<body>
  <?php include '../../include/layout/navbar.php'; ?>
  <?php include '../../include/layout/topbar.php'; ?>
  
  <div class="main-content">
    <div class="dashboard-container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Data Abseno</h1>
      </div>
        <div id="admin-actions" class="mb-4">
          <button id="addBtn" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Tambah Data</button>
        </div>
        <div class="card p-4">
          <div class="card-body">
            <div class="table-responsive">
              <table id="absenoTable" class="display w-100">
                <thead>
                  <tr id="adminColumns">
                    <th class="admin-only">ID</th>
                    <th class="admin-only">ID User</th>
                    <th>Aplikasi</th>
                    <th class="admin-only">Perusahaan</th>
                    <th class="admin-only">Lisensi</th>
                    <th class="admin-only">Qty</th>
                    <th class="admin-only">Setup Price</th>
                    <th class="admin-only">Annual Price</th>
                    <th>Jumlah User</th>
                    <th>Jumlah Toko</th>
                    <th>Status</th>
                    <th class="admin-only">Kode</th>
                    <th>Expired</th>
                    <th id="actionHeader" class="hidden admin-only">Aksi</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
            <!-- Container untuk tampilan mobile list -->
            <div class="mobile-list-container"></div>
          </div>
        </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
  <script src="../../include/js/layout.js"></script>
  <script>

    // Layout.js akan menangani topbar logic dan logout function

    // Utility functions untuk menghindari duplikasi code
    function getAuthToken() {
      const token = localStorage.getItem('token');
      if (!token) {
        alert('Anda harus login terlebih dahulu');
        window.location.href = '/zikopanel/login.php';
        return null;
      }
      return token;
    }
    
    function handleAuthError() {
      alert('Sesi Anda telah berakhir. Silakan login kembali.');
      localStorage.removeItem('token');
      localStorage.removeItem('role');
      localStorage.removeItem('nama');
      localStorage.removeItem('user_id');
      window.location.href = '/zikopanel/login.php';
    }
    
    function getAuthHeaders() {
      const token = getAuthToken();
      if (!token) return null;
      return {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer ' + token
      };
    }

    // DataTable logic
    const userRole = localStorage.getItem('role') || 'user';
    const userId = localStorage.getItem('user_id');
    const addBtn = document.getElementById('addBtn'); // Tombol tambah data
    
    // Animasi untuk judul halaman
    document.querySelector('h1.fw-bold').classList.add('animate__animated', 'animate__fadeInDown');
    
    // Tambahkan style untuk judul halaman
    if (!document.getElementById('title-style')) {
      const titleStyle = document.createElement('style');
      titleStyle.id = 'title-style';
      titleStyle.textContent = `
        h1.fw-bold {
          position: relative;
          display: inline-block;
          padding-bottom: 10px;
          margin-bottom: 20px;
          color: #333;
        }
        
        h1.fw-bold:after {
          content: '';
          position: absolute;
          bottom: 0;
          left: 0;
          width: 50px;
          height: 4px;
          background: linear-gradient(90deg, #6a11cb, #2575fc);
          border-radius: 2px;
          transition: width 0.3s ease;
        }
        
        h1.fw-bold:hover:after {
          width: 100%;
        }
      `;
      document.head.appendChild(titleStyle);
    }
    
    if (userRole === 'admin') {
      // Jika role adalah admin, tampilkan tombol tambah data dengan animasi
      addBtn.style.display = 'inline-block';
      addBtn.classList.add('animate__animated', 'animate__bounceIn');
      
      // Tambahkan style untuk tombol tambah data
      if (!document.getElementById('add-button-style')) {
        const addButtonStyle = document.createElement('style');
        addButtonStyle.id = 'add-button-style';
        addButtonStyle.textContent = `
          #addBtn {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(37, 117, 252, 0.2);
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.8rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            z-index: 1;
          }
          
          #addBtn:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
            z-index: -1;
          }
          
          #addBtn:hover:before {
            width: 100%;
          }
          
          #addBtn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 117, 252, 0.3);
          }
          
          #addBtn i {
            margin-right: 8px;
            transition: transform 0.3s;
          }
          
          #addBtn:hover i {
            transform: rotate(90deg);
          }
        `;
        document.head.appendChild(addButtonStyle);
      }
    } else {
      // Jika role adalah user, sembunyikan tombol tambah data
      addBtn.style.display = 'none';
    }
    
    // Animasi untuk card
    document.querySelector('.card').classList.add('animate__animated', 'animate__fadeIn');

    // Check if there's edit data in localStorage
    const editData = localStorage.getItem('edit_data');
    const editId = localStorage.getItem('edit_id');
    if (editData && editId) {
      try {
        const data = JSON.parse(editData);
        // Populate edit modal with data
        $('#editId').val(data.id);
        $('#editIdUser').val(data.id_user);
        $('#editAplikasi').val(data.aplikasi);
        $('#editLisensi').val(data.lisensi);
        $('#editQty').val(data.qty);
        $('#editSetupPrice').val(data.setup_price);
        $('#editAnnualPrice').val(data.annual_price);
        $('#editJumlahUser').val(data.jumlah_user);
        $('#editJumlahToko').val(data.jumlah_toko);
        $('#editStatus').val(data.status);
        $('#editKode').val(data.kode);
        
        // Format tanggal untuk input date
        if (data.expired) {
          const expiredDate = new Date(data.expired);
          const year = expiredDate.getFullYear();
          let month = expiredDate.getMonth() + 1;
          let day = expiredDate.getDate();
          
          // Pad with leading zero if needed
          month = month < 10 ? '0' + month : month;
          day = day < 10 ? '0' + day : day;
          
          $('#editExpired').val(`${year}-${month}-${day}`);
        }
        
        // Show modal after a short delay to ensure the page is fully loaded
        setTimeout(() => {
          $('#editOrderModal').modal('show');
          // Clear localStorage after showing the modal
          localStorage.removeItem('edit_data');
          localStorage.removeItem('edit_id');
        }, 500);
      } catch (error) {
        console.error('Error parsing edit data:', error);
        localStorage.removeItem('edit_data');
        localStorage.removeItem('edit_id');
      }
    }

    let table;
    function fetchData() {
      const apiUrl = userRole === 'admin' 
        ? '/zikopanel/api/abseno.php'
          : `/zikopanel/api/abseno.php?id_user=${userId}`;
      
      // Tambahkan indikator loading yang lebih menarik
      const tableContainer = document.querySelector('.card');
      if (!document.getElementById('loading-indicator')) {
        // Tambahkan style untuk loading jika belum ada
        if (!document.getElementById('loading-style')) {
          const loadingStyle = document.createElement('style');
          loadingStyle.id = 'loading-style';
          loadingStyle.textContent = `
            .loading-container {
              display: flex;
              flex-direction: column;
              align-items: center;
              justify-content: center;
              padding: 30px;
              background: rgba(255,255,255,0.8);
              border-radius: 15px;
              box-shadow: 0 10px 30px rgba(0,0,0,0.05);
              backdrop-filter: blur(5px);
              animation: fadeIn 0.5s ease;
            }
            
            @keyframes fadeIn {
              from { opacity: 0; }
              to { opacity: 1; }
            }
            
            .loading-spinner {
              width: 50px;
              height: 50px;
              border: 3px solid rgba(106, 17, 203, 0.1);
              border-radius: 50%;
              border-top-color: #6a11cb;
              border-left-color: #2575fc;
              animation: spin 1s linear infinite;
            }
            
            @keyframes spin {
              to { transform: rotate(360deg); }
            }
            
            .loading-text {
              margin-top: 15px;
              font-weight: 600;
              color: #333;
              font-size: 1rem;
              background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
              -webkit-background-clip: text;
              -webkit-text-fill-color: transparent;
              color: transparent;
              animation: pulse 1.5s ease-in-out infinite;
            }
            
            @keyframes pulse {
              0% { opacity: 0.6; }
              50% { opacity: 1; }
              100% { opacity: 0.6; }
            }
          `;
          document.head.appendChild(loadingStyle);
        }
        
        const loadingIndicator = document.createElement('div');
        loadingIndicator.id = 'loading-indicator';
        loadingIndicator.className = 'loading-container my-4';
        loadingIndicator.innerHTML = `
          <div class="loading-spinner"></div>
          <p class="loading-text">Memuat data...</p>
        `;
        tableContainer.prepend(loadingIndicator);
      }
      
      // Kosongkan container list mobile yang sudah ada
        $('.mobile-list-container').empty();
      
      // Dapatkan token dari localStorage
      const token = getAuthToken();
      if (!token) return;
      
      $.ajax({
        url: apiUrl,
        type: 'GET',
        headers: getAuthHeaders(),
        success: function(data) {
          // Hapus indikator loading
          const loadingIndicator = document.getElementById('loading-indicator');
          if (loadingIndicator) loadingIndicator.remove();
          
          table.clear();
          
          // Atur ulang lebar tabel setelah data dimuat
          setTimeout(function() {
            adjustTableWidth();
          }, 100);
          
          // Panggil adjustTableWidth lagi setelah semua data ditambahkan ke tabel
          setTimeout(function() {
            adjustTableWidth();
          }, 500);
          
          // Jika data adalah array, gunakan langsung, jika tidak, periksa apakah ada properti 'data'
          const dataArray = Array.isArray(data) ? data : (data.data || []);
          
          dataArray.forEach((row, index) => {
            let aksi = '';
            if(userRole === 'admin') {
              aksi = `
                <div class="d-flex justify-content-center gap-3">
                  <button class='action-btn btn-warning editBtn' data-id='${row.id}' title="Edit">
                    <i class='bi bi-pencil-fill'></i>
                  </button>
                  <button class='action-btn btn-danger deleteBtn' data-id='${row.id}' title="Hapus">
                    <i class='bi bi-trash-fill'></i>
                  </button>
                </div>
              `;
              
              // Tambahkan style untuk tombol aksi jika belum ada
              if (!document.getElementById('action-btn-style')) {
                const actionBtnStyle = document.createElement('style');
                actionBtnStyle.id = 'action-btn-style';
                actionBtnStyle.textContent = `
                  .action-btn {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    border: none;
                    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
                    position: relative;
                    overflow: hidden;
                    z-index: 1;
                  }
                  
                  .action-btn:before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(255,255,255,0.2);
                    transform: scale(0);
                    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                    border-radius: 50%;
                    z-index: -1;
                  }
                  
                  .action-btn:hover:before {
                    transform: scale(1.5);
                  }
                  
                  .action-btn:hover {
                    transform: translateY(-5px) scale(1.1);
                    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                  }
                  
                  .action-btn.btn-warning {
                    background: linear-gradient(135deg, #ff9500, #ff5722);
                    color: white;
                    border: 2px solid rgba(255,255,255,0.3);
                  }
                  
                  .action-btn.btn-danger {
                    background: linear-gradient(135deg, #ff3547, #ff2424);
                    color: white;
                    border: 2px solid rgba(255,255,255,0.3);
                  }
                  
                  .action-btn i {
                    font-size: 16px;
                    transition: all 0.4s;
                  }
                  
                  .action-btn:hover i {
                    transform: scale(1.2);
                  }
                `;
                document.head.appendChild(actionBtnStyle);
              }
            }
            
            // Format status dengan badge kustom
            let statusBadge = '';
            if (row.status) {
              if (row.status.toLowerCase() === 'aktif') {
                statusBadge = `<span class='status-badge status-active'>${row.status}</span>`;
              } else if (row.status.toLowerCase() === 'tidak aktif') {
                statusBadge = `<span class='status-badge status-inactive'>${row.status}</span>`;
              } else {
                statusBadge = `<span class='status-badge status-pending'>${row.status}</span>`;
              }
            }
            
            // Format expired dengan badge kustom berdasarkan sisa hari
            let expiredBadge = '';
            let expiredTooltip = '';
            if (row.expired) {
              const today = new Date();
              const expiredDate = new Date(row.expired);
              const diffTime = expiredDate - today;
              const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
              
              if (diffDays <= 0) {
                expiredBadge = `<span class='status-badge status-inactive' data-bs-toggle="tooltip" title="Lisensi telah kedaluwarsa">${row.expired}</span>`;
                expiredTooltip = 'Lisensi telah kedaluwarsa';
              } else if (diffDays <= 30) {
                expiredBadge = `<span class='status-badge status-pending' data-bs-toggle="tooltip" title="Lisensi akan kedaluwarsa dalam ${diffDays} hari">${row.expired}</span>`;
                expiredTooltip = `Lisensi akan kedaluwarsa dalam ${diffDays} hari`;
              } else {
                expiredBadge = `<span class='status-badge status-active' data-bs-toggle="tooltip" title="Lisensi masih berlaku untuk ${diffDays} hari">${row.expired}</span>`;
                expiredTooltip = `Lisensi masih berlaku untuk ${diffDays} hari`;
              }
            }
            
            // Format aplikasi dengan badge kustom
            const appBadge = `<span class='status-badge' style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color: white;">${row.aplikasi || ''}</span>`;
            
            // Format harga dengan format mata uang
            const formatCurrency = (value) => {
              if (!value) return '';
              return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
            };
            
            // Tambahkan delay animasi berdasarkan indeks
            const animationDelay = index * 50; // 50ms delay per row
            
            if (userRole === 'admin') {
              // Tampilkan semua kolom untuk admin
              const rowNode = table.row.add([
                row.id,
                row.id_user,
                row.perusahaan || '',
                appBadge,
                row.lisensi || '',
                row.qty || '',
                formatCurrency(row.setup_price) || '',
                formatCurrency(row.annual_price) || '',
                `<span class="fw-bold">${row.jumlah_user || '0'}</span>`,
                `<span class="fw-bold">${row.jumlah_toko || '0'}</span>`,
                statusBadge,
                row.kode || '',
                expiredBadge,
                aksi
              ]).draw(false).node();
              
              // Tambahkan animasi ke baris
              $(rowNode).css('opacity', '0');
              setTimeout(() => {
                $(rowNode).addClass('animate__animated animate__fadeInUp')
                  .css('opacity', '1');
              }, animationDelay);
              
              // Buat mobile card untuk admin
            const mobileAppBadge = `<span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || ''}</span>`;
            const mobileCard = `
              <div class="mobile-card animate__animated animate__fadeIn" style="animation-delay: ${animationDelay}ms" data-id="${row.id}">
                <div class="card-header">
                  <span>${mobileAppBadge}</span>
                  <span>${statusBadge}</span>
                </div>
                <div class="card-content">
                  <div class="item">
                    <span class="label">Perusahaan:</span>
                    <span class="value">${row.perusahaan || '-'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Lisensi:</span>
                    <span class="value">${row.lisensi || '-'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Jumlah User:</span>
                    <span class="value">${row.jumlah_user || '0'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Jumlah Toko:</span>
                    <span class="value">${row.jumlah_toko || '0'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Setup Price:</span>
                    <span class="value">${formatCurrency(row.setup_price) || '-'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Annual Price:</span>
                    <span class="value">${formatCurrency(row.annual_price) || '-'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Kode:</span>
                    <span class="value">${row.kode || '-'}</span>
                  </div>
                  <div class="item">
                    <span class="label">Expired:</span>
                    <span class="value">${expiredBadge}</span>
                  </div>
                </div>
                <div class="card-footer">
                  <button class="btn btn-sm btn-warning edit-btn" data-id="${row.id}"><i class="bi bi-pencil"></i> Edit</button>
                  <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}"><i class="bi bi-trash"></i> Hapus</button>
                </div>
                <div class="card-icon">
                  <i class="bi bi-app"></i>
                </div>
              </div>
            `;
            $('.mobile-list-container').append(mobileCard);
            } else {
              // Buat badge aplikasi
              const appBadge = `<span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || ''}</span>`;
              
              // Tampilkan hanya kolom tertentu untuk user
              // Buat array data dengan null untuk kolom admin-only
              const rowData = [
                null, // ID (admin-only)
                null, // ID User (admin-only)
                null, // Perusahaan (admin-only)
                appBadge, // Aplikasi
                null, // Lisensi (tidak ditampilkan untuk user)
                null, // Qty (admin-only)
                null, // Setup Price (admin-only)
                null, // Annual Price (admin-only)
                `<span class="fw-bold">${row.jumlah_user || '0'}</span>`, // Jumlah User
                `<span class="fw-bold">${row.jumlah_toko || '0'}</span>`, // Jumlah Toko
                statusBadge, // Status
                null, // Kode (admin-only)
                expiredBadge, // Expired
                null // Aksi (admin-only)
              ];
              
              const rowNode = table.row.add(rowData).draw(false).node();
              
              // Tambahkan animasi ke baris
              $(rowNode).css('opacity', '0');
              setTimeout(() => {
                $(rowNode).addClass('animate__animated animate__fadeInUp')
                  .css('opacity', '1');
              }, animationDelay);
              
              // Buat mobile card untuk user
                const mobileCard = `
                  <div class="mobile-card animate__animated animate__fadeIn" style="animation-delay: ${animationDelay}ms" data-id="${row.id}">
                    <div class="card-header">
                      <span>${appBadge}</span>
                      <span>${statusBadge}</span>
                    </div>
                    <div class="card-content">
                      <div class="item">
                        <span class="label">Jumlah User:</span>
                        <span class="value">${row.jumlah_user || '0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Jumlah Toko:</span>
                        <span class="value">${row.jumlah_toko || '0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Expired:</span>
                        <span class="value">${expiredBadge}</span>
                      </div>
                    </div>
                    <div class="card-icon">
                      <i class="bi bi-app"></i>
                    </div>
                  </div>
                `;
                
  
                $('.mobile-list-container').append(mobileCard);
            }
          });
          
          // Inisialisasi tooltips
          const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
          tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
          });
        },
        error: function(jqXHR, textStatus, errorThrown) {
          // Hapus indikator loading
          const loadingIndicator = document.getElementById('loading-indicator');
          if (loadingIndicator) loadingIndicator.remove();
          
          // Tampilkan pesan error yang lebih baik
          const errorMsg = `
            <div class="alert alert-danger animate__animated animate__shakeX" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <strong>Error:</strong> Gagal memuat data. ${textStatus}
              <button type="button" class="btn-close float-end" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          `;
          tableContainer.prepend($(errorMsg));
          
          // Jika error 401 Unauthorized, redirect ke login
          if (jqXHR.status === 401) {
            handleAuthError();
          }
        }
      });
    }
    $(document).ready(function() {
      try {
        // Fungsi untuk mengatur ulang lebar tabel saat ukuran window berubah
        function adjustTableWidth() {
          if (table) {
            table.columns.adjust().draw();
            // Pastikan scrolling horizontal aktif
            $('.dataTables_scrollBody').css('overflow-x', 'auto');
            // Pastikan kolom status, kode, dan expired terlihat dengan benar
            $('.dataTables_scrollBody table.dataTable tbody td:nth-child(10), .dataTables_scrollBody table.dataTable tbody td:nth-child(11), .dataTables_scrollBody table.dataTable tbody td:nth-child(12)').css('overflow', 'visible');
            // Pastikan semua kolom terlihat dengan benar
            setTimeout(function() {
              table.columns.adjust().draw();
            }, 200);
          }
        }
        
        // Tambahkan event listener untuk resize window
        $(window).on('resize', function() {
          adjustTableWidth();
        });
        
        // Panggil fungsi setelah tabel diinisialisasi
        setTimeout(function() {
          adjustTableWidth();
        }, 500);
        
        // Inisialisasi DataTable dengan kolom yang berbeda berdasarkan role
        if (userRole === 'admin') {
          table = $('#absenoTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            autoWidth: false,
            scrollX: true,
            scrollCollapse: true,
            responsive: true,
            columnDefs: [
              { responsivePriority: 1, targets: [3, 4, 10] }, // Aplikasi, Lisensi, Status are most important
              { responsivePriority: 2, targets: [11] }, // Kode
              { responsivePriority: 3, targets: [8, 9] }, // Jumlah User, Jumlah Toko
              { responsivePriority: 4, targets: [12] }, // Expired
              { responsivePriority: 5, targets: [6, 7] }, // Setup Price, Annual Price
              { responsivePriority: 6, targets: [0, 1, 2, 5] }, // ID, ID User, Perusahaan, Qty (least important)
              // Atur lebar minimum untuk setiap kolom
              { width: '50px', targets: 0 }, // ID
              { width: '50px', targets: 1 }, // ID User
              { width: '150px', targets: 2 }, // Perusahaan
              { width: '100px', targets: 3 }, // Aplikasi
              { width: '100px', targets: 4 }, // Lisensi
              { width: '50px', targets: 5 }, // Qty
              { width: '120px', targets: 6 }, // Setup Price
              { width: '120px', targets: 7 }, // Annual Price
              { width: '100px', targets: 8 }, // Jumlah User
              { width: '100px', targets: 9 }, // Jumlah Toko
              { width: '200px', targets: 10 }, // Status
              { width: '350px', targets: 11 }, // Kode
              { width: '220px', targets: 12 }, // Expired
              { width: '150px', targets: 13 } // Aksi
            ]
          });
        } else {
          // DataTable untuk user dengan kolom terbatas
          table = $('#absenoTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            autoWidth: false,
            scrollX: true,
            scrollCollapse: true,
            responsive: true,
            columnDefs: [
              { targets: '.admin-only', visible: false }, // Sembunyikan kolom admin-only
              { responsivePriority: 1, targets: [3] }, // Aplikasi paling penting
              { responsivePriority: 2, targets: [8, 9] }, // Jumlah User, Jumlah Toko
              { responsivePriority: 3, targets: [10] }, // Status
              { responsivePriority: 4, targets: [12] }, // Expired
              { visible: false, targets: [1, 2, 4, 5, 6] } // Sembunyikan ID User, Perusahaan, Lisensi, QTY, dan Setup Price
            ]
          });
          
          // Sembunyikan kolom yang tidak diperlukan untuk user
          $('.admin-only').hide();
        }
        
        // Fungsi untuk menampilkan loading pada tombol
        function setLoading(button, isLoading) {
          if (isLoading) {
            button.prop('disabled', true);
            button.html(`<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${button.text()}`);
          } else {
            button.prop('disabled', false);
            const buttonText = button.text().replace(/^\s*Loading\s*/, '');
            button.html(buttonText);
          }
        }
        
        // Event handler untuk tombol Add Data
        $('#addBtn').on('click', function() {
          // Reset form
          $('#addOrderForm')[0].reset();
          // Set default value for aplikasi
          $('#addAplikasi').val('ABSENO');
          // Jika dropdown user kosong, muat ulang data user
          if ($('#addIdUser option').length <= 1) {
            fetchUsers();
          }
          // Tampilkan modal
          $('#addOrderModal').modal('show');
        });
        
        // Event handler untuk tombol Save pada modal Add
        $('#saveAddBtn').on('click', function() {
          const button = $(this);
          
          // Check HTML5 form validation
          const form = document.getElementById('addOrderForm');
          if (!form.checkValidity()) {
            form.reportValidity();
            return;
          }
          
          const data = {
            id_user: parseInt($('#addIdUser').val()) || 0,
            perusahaan: $('#addPerusahaan').val().trim(),
            aplikasi: $('#addAplikasi').val().trim(),
            lisensi: $('#addLisensi').val().trim(),
            qty: parseInt($('#addQty').val()) || 0,
            setup_price: parseInt($('#addSetupPrice').val()) || 0,
            annual_price: parseInt($('#addAnnualPrice').val()) || 0,
            jumlah_user: parseInt($('#addJumlahUser').val()) || 0,
            jumlah_toko: parseInt($('#addJumlahToko').val()) || 0,
            status: $('#addStatus').val().trim(),
            kode: $('#addKode').val().trim(),
            expired: $('#addExpired').val().trim()
          };
          
          // Validate required fields
          const requiredFields = ['id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
          const missingFields = [];
          
          requiredFields.forEach(field => {
            if (!data[field] && data[field] !== 0) {
              missingFields.push(field);
            }
          });
          
          if (missingFields.length > 0) {
            alert('Mohon lengkapi field berikut: ' + missingFields.join(', '));
            return;
          }
          
          // Validate numeric fields
          if (data.id_user < 1) {
            alert('ID User harus lebih besar dari 0');
            return;
          }
          if (data.qty < 1) {
            alert('Qty harus lebih besar dari 0');
            return;
          }
          if (data.setup_price < 0) {
            alert('Setup Price tidak boleh negatif');
            return;
          }
          if (data.annual_price < 0) {
            alert('Annual Price tidak boleh negatif');
            return;
          }
          if (data.jumlah_user < 1) {
            alert('Jumlah User harus lebih besar dari 0');
            return;
          }
          if (data.jumlah_toko < 1) {
            alert('Jumlah Toko harus lebih besar dari 0');
            return;
          }
          
          setLoading(button, true);
          
          // Dapatkan token dari localStorage
      const token = getAuthToken();
      if (!token) return;
          
          $.ajax({
            url: '/zikopanel/api/abseno.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: getAuthHeaders(),
            success: function(response) {
              $('#addOrderModal').modal('hide');
              $('#addOrderForm')[0].reset();
              alert('Data berhasil ditambahkan');
              fetchData();
              // Pastikan tabel dirender dengan benar setelah data baru ditambahkan
              setTimeout(function() {
                adjustTableWidth();
              }, 1000);
            },
            error: function(xhr, status, error) {
              console.error('Error:', error);
              console.error('Status:', xhr.status);
              console.error('Response:', xhr.responseText);
              alert('Gagal menambahkan data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
            },
            complete: function() {
              setLoading(button, false);
            }
          });
        });
        
        // Event handler untuk tombol Edit
        $(document).on('click', '.editBtn, .edit-btn', function() {
          const button = $(this);
          const id = parseInt(button.data('id'));
          
          setLoading(button, true);
          
          // Dapatkan token dari localStorage
      const token = getAuthToken();
      if (!token) return;
          
          // Fetch data untuk edit
          $.ajax({
            url: '/zikopanel/api/abseno.php',
            type: 'GET',
            data: { id: id },
            headers: getAuthHeaders(),
            success: function(data) {
              // Populate form fields
              $('#editId').val(data.id);
              $('#editIdUser').val(data.id_user);
              $('#editPerusahaan').val(data.perusahaan || '-');
              $('#editAplikasi').val(data.aplikasi);
              $('#editLisensi').val(data.lisensi);
              $('#editQty').val(data.qty);
              $('#editSetupPrice').val(data.setup_price);
              $('#editAnnualPrice').val(data.annual_price);
              $('#editJumlahUser').val(data.jumlah_user);
              $('#editJumlahToko').val(data.jumlah_toko);
              $('#editStatus').val(data.status);
              $('#editKode').val(data.kode);
              
              // Format tanggal untuk input date
              if (data.expired) {
                const expiredDate = new Date(data.expired);
                const year = expiredDate.getFullYear();
                let month = expiredDate.getMonth() + 1;
                let day = expiredDate.getDate();
                
                // Pad with leading zero if needed
                month = month < 10 ? '0' + month : month;
                day = day < 10 ? '0' + day : day;
                
                $('#editExpired').val(`${year}-${month}-${day}`);
              }
              
              // Show modal
              $('#editOrderModal').modal('show');
            },
            error: function(xhr, status, error) {
              console.error('Error:', error);
              console.error('Status:', xhr.status);
              console.error('Response:', xhr.responseText);
              alert('Gagal mengambil data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
            },
            complete: function() {
              setLoading(button, false);
            }
          });
        });
        
        // Event handler untuk tombol Save pada modal Edit
        $('#saveEditBtn').on('click', function() {
          const button = $(this);
          
          // Check HTML5 form validation
          const form = document.getElementById('editOrderForm');
          if (!form.checkValidity()) {
            form.reportValidity();
            return;
          }
          
          const id = $('#editId').val();
          const data = {
            id: parseInt(id),
            id_user: parseInt($('#editIdUser').val()) || 0,
            aplikasi: $('#editAplikasi').val().trim(),
            lisensi: $('#editLisensi').val().trim(),
            qty: parseInt($('#editQty').val()) || 0,
            setup_price: parseInt($('#editSetupPrice').val()) || 0,
            annual_price: parseInt($('#editAnnualPrice').val()) || 0,
            jumlah_user: parseInt($('#editJumlahUser').val()) || 0,
            jumlah_toko: parseInt($('#editJumlahToko').val()) || 0,
            status: $('#editStatus').val().trim(),
            kode: $('#editKode').val().trim(),
            expired: $('#editExpired').val().trim()
          };
          
          // Validate required fields
          const requiredFields = ['id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
          const missingFields = [];
          
          requiredFields.forEach(field => {
            if (!data[field] && data[field] !== 0) {
              missingFields.push(field);
            }
          });
          
          if (missingFields.length > 0) {
            alert('Mohon lengkapi field berikut: ' + missingFields.join(', '));
            return;
          }
          
          // Validate numeric fields
          if (data.id_user < 1) {
            alert('ID User harus lebih besar dari 0');
            return;
          }
          if (data.qty < 1) {
            alert('Qty harus lebih besar dari 0');
            return;
          }
          if (data.setup_price < 0) {
            alert('Setup Price tidak boleh negatif');
            return;
          }
          if (data.annual_price < 0) {
            alert('Annual Price tidak boleh negatif');
            return;
          }
          if (data.jumlah_user < 1) {
            alert('Jumlah User harus lebih besar dari 0');
            return;
          }
          if (data.jumlah_toko < 1) {
            alert('Jumlah Toko harus lebih besar dari 0');
            return;
          }
          
          setLoading(button, true);
          
          // Dapatkan token dari localStorage
      const token = getAuthToken();
      if (!token) return;
          
          $.ajax({
            url: '/zikopanel/api/abseno.php',
            type: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify(data),
            headers: getAuthHeaders(),
            success: function(response) {
              $('#editOrderModal').modal('hide');
              alert('Data berhasil diupdate');
              fetchData();
              // Pastikan tabel dirender dengan benar setelah data diupdate
              setTimeout(function() {
                adjustTableWidth();
              }, 1000);
            },
            error: function(xhr, status, error) {
              console.error('Error:', error);
              console.error('Status:', xhr.status);
              console.error('Response:', xhr.responseText);
              alert('Gagal mengupdate data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
            },
            complete: function() {
              setLoading(button, false);
            }
          });
        });
        
        // Event handler untuk tombol Delete
        $(document).on('click', '.deleteBtn, .delete-btn', function() {
          const button = $(this);
          const id = parseInt(button.data('id'));
          
          if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            setLoading(button, true);
            
            // Dapatkan token dari localStorage
      const token = getAuthToken();
      if (!token) return;
            
            $.ajax({
              url: '/zikopanel/api/abseno.php',
              type: 'DELETE',
              contentType: 'application/json',
              data: JSON.stringify({ id: id }),
              headers: getAuthHeaders(),
              success: function(response) {
                alert('Data berhasil dihapus');
                fetchData();
                // Pastikan tabel dirender dengan benar setelah data dihapus
                setTimeout(function() {
                  adjustTableWidth();
                }, 1000);
              },
              error: function(xhr, status, error) {
                console.error('Error:', error);
                console.error('Status:', xhr.status);
                console.error('Response:', xhr.responseText);
                alert('Gagal menghapus data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
              },
              complete: function() {
                setLoading(button, false);
              }
            });
          }
        });
        
        // Fungsi untuk mengambil data user dan mengisi dropdown
      function fetchUsers() {
        $.ajax({
          url: '/zikopanel/api/user.php?all=true',
          type: 'GET',
          headers: getAuthHeaders(),
          success: function(data) {
            // Kosongkan dropdown kecuali opsi default
            $('#addIdUser').html('<option value="">Pilih User</option>');
            $('#editIdUser').html('<option value="">Pilih User</option>');
            
            // Isi dropdown dengan data user
            $.each(data, function(index, user) {
              $('#addIdUser').append(`<option value="${user.id}" data-perusahaan="${user.perusahaan || '-'}">${user.id} - ${user.nama}</option>`);
              $('#editIdUser').append(`<option value="${user.id}" data-perusahaan="${user.perusahaan || '-'}">${user.id} - ${user.nama}</option>`);
            });
          },
          error: function(xhr, status, error) {
            console.error('Error fetching users:', error);
            if (xhr.status === 401) {
              handleAuthError();
            } else {
              alert('Gagal memuat data user: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
            }
          }
        });
      }
      
      // Event handler untuk dropdown id_user
      $(document).on('change', '#addIdUser, #editIdUser', function() {
        const selectedOption = $(this).find('option:selected');
        const perusahaan = selectedOption.data('perusahaan') || '-';
        
        // Set nilai perusahaan
        if ($(this).attr('id') === 'addIdUser') {
          $('#addPerusahaan').val(perusahaan);
        } else {
          $('#editPerusahaan').val(perusahaan);
        }
      });
      
      // Pastikan dropdown terisi dengan benar saat modal dibuka

      
      $(document).on('click', '.edit-btn', function() {
        // Jika dropdown user kosong, muat ulang data user
        if ($('#editIdUser option').length <= 1) {
          fetchUsers();
        }
      });
      
      // Panggil fungsi untuk mengambil data user
      fetchUsers();
      
      fetchData();
      setInterval(fetchData, 30000); // Refresh data setiap 30 detik
      } catch (e) {
        alert('Error initializing DataTable: ' + e.message);
      }
    });
  </script>
  
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="bi bi-whatsapp"></i>
  </a>
  
  <!-- Add Modal -->
  <div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addOrderModalLabel">Tambah Data Abseno</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addOrderForm">
            <div class="mb-3">
              <label for="addIdUser" class="form-label">ID User <span class="text-danger">*</span></label>
              <select class="form-select" id="addIdUser" required>
                <option value="">Pilih User</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="addPerusahaan" class="form-label">Perusahaan</label>
              <input type="text" class="form-control" id="addPerusahaan" readonly>
            </div>
            <div class="mb-3">
              <label for="addAplikasi" class="form-label">Aplikasi <span class="text-danger">*</span></label>
              <select class="form-select" id="addAplikasi" required>
                <option value="">Pilih Aplikasi</option>
                <option value="ABSENO">ABSENO</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="addLisensi" class="form-label">Lisensi <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="addLisensi" required maxlength="255">
            </div>
            <div class="mb-3">
              <label for="addQty" class="form-label">Qty <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="addQty" required min="1">
            </div>
            <div class="mb-3">
              <label for="addSetupPrice" class="form-label">Setup Price <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="addSetupPrice" required min="0">
            </div>
            <div class="mb-3">
              <label for="addAnnualPrice" class="form-label">Annual Price <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="addAnnualPrice" required min="0">
            </div>
            <div class="mb-3">
              <label for="addJumlahUser" class="form-label">Jumlah User <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="addJumlahUser" required min="1">
            </div>
            <div class="mb-3">
              <label for="addJumlahToko" class="form-label">Jumlah Toko <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="addJumlahToko" required min="1">
            </div>
            <div class="mb-3">
              <label for="addStatus" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select" id="addStatus" required>
                <option value="">Pilih Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
                <option value="Pending">Pending</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="addKode" class="form-label">Kode <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="addKode" required maxlength="255">
            </div>
            <div class="mb-3">
              <label for="addExpired" class="form-label">Expired <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="addExpired" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="saveAddBtn">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editOrderModalLabel">Edit Data Abseno</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editOrderForm">
            <input type="hidden" id="editId">
            <div class="mb-3">
              <label for="editIdUser" class="form-label">ID User <span class="text-danger">*</span></label>
              <select class="form-select" id="editIdUser" required>
                <option value="">Pilih User</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="editPerusahaan" class="form-label">Perusahaan</label>
              <input type="text" class="form-control" id="editPerusahaan" readonly>
            </div>
            <div class="mb-3">
              <label for="editAplikasi" class="form-label">Aplikasi <span class="text-danger">*</span></label>
              <select class="form-select" id="editAplikasi" required>
                <option value="">Pilih Aplikasi</option>
                <option value="ABSENO">ABSENO</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="editLisensi" class="form-label">Lisensi <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="editLisensi" required maxlength="255">
            </div>
            <div class="mb-3">
              <label for="editQty" class="form-label">Qty <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="editQty" required min="1">
            </div>
            <div class="mb-3">
              <label for="editSetupPrice" class="form-label">Setup Price <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="editSetupPrice" required min="0">
            </div>
            <div class="mb-3">
              <label for="editAnnualPrice" class="form-label">Annual Price <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="editAnnualPrice" required min="0">
            </div>
            <div class="mb-3">
              <label for="editJumlahUser" class="form-label">Jumlah User <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="editJumlahUser" required min="1">
            </div>
            <div class="mb-3">
              <label for="editJumlahToko" class="form-label">Jumlah Toko <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="editJumlahToko" required min="1">
            </div>
            <div class="mb-3">
              <label for="editStatus" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select" id="editStatus" required>
                <option value="">Pilih Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
                <option value="Pending">Pending</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="editKode" class="form-label">Kode <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="editKode" required maxlength="255">
            </div>
            <div class="mb-3">
              <label for="editExpired" class="form-label">Expired <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="editExpired" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="saveEditBtn">Simpan</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
