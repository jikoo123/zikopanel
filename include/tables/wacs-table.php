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
  <title>Data WACS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../include/css/layout.css">
<link rel="stylesheet" href="../../include/css/style.css">
  <link rel="stylesheet" href="../../include/css/floating-whatsapp.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Global styles */
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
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
    
    /* Card styling */
    .card {
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      border: none;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }
    
    /* Table header styling */
    table.dataTable thead th {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white;
      padding: 15px 10px;
      font-weight: 600;
      letter-spacing: 0.5px;
      border: none;
      text-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
      position: relative;
      overflow: hidden;
    }
    
    table.dataTable thead th::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
      pointer-events: none;
    }
    
    /* Table row styling */
    table.dataTable tbody tr {
      background-color: #ffffff;
      transition: background-color 0.2s;
    }
    
    table.dataTable tbody tr:hover {
      background-color: #f0f7ff;
    }
    
    table.dataTable tbody td {
      padding: 12px 10px;
      vertical-align: middle;
      border-bottom: 1px solid #f0f0f0;
    }
    
    /* Status badges */
    .status-active {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(67, 206, 162, 0.3);
    }
    
    .status-inactive {
      background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
      color: white;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(255, 65, 108, 0.3);
    }
    
    .status-pending {
      background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
      color: #333;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(247, 151, 30, 0.3);
    }
    
    /* Expired badges */
    .expired-danger {
      background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
      color: white;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(255, 65, 108, 0.3);
    }
    
    .expired-warning {
      background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
      color: #333;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(247, 151, 30, 0.3);
    }
    
    .expired-success {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(67, 206, 162, 0.3);
    }
    
    /* App badge */
    .app-badge {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 500;
      box-shadow: 0 4px 10px rgba(67, 206, 162, 0.3);
    }
    
    /* Button styling */
    .btn {
      border-radius: 10px;
      padding: 10px 18px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.3s;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(67, 206, 162, 0.4);
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    
    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, rgba(255,255,255,0.2), rgba(255,255,255,0));
      transition: all 0.6s;
      z-index: -1;
    }
    
    .btn-primary:hover::before {
      left: 100%;
    }
    
    .btn-primary:hover {
      background: linear-gradient(135deg, #185a9d 0%, #43cea2 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(67, 206, 162, 0.6);
    }
    
    .btn-secondary {
      background: linear-gradient(135deg, #8e9eab 0%, #eef2f3 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(142, 158, 171, 0.4);
      color: #333;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    
    .btn-secondary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, rgba(255,255,255,0.2), rgba(255,255,255,0));
      transition: all 0.6s;
      z-index: -1;
    }
    
    .btn-secondary:hover::before {
      left: 100%;
    }
    
    .btn-secondary:hover {
      background: linear-gradient(135deg, #eef2f3 0%, #8e9eab 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(142, 158, 171, 0.6);
    }
    
    .btn-danger {
      background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(255, 65, 108, 0.4);
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    
    .btn-danger::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, rgba(255,255,255,0.2), rgba(255,255,255,0));
      transition: all 0.6s;
      z-index: -1;
    }
    
    .btn-danger:hover::before {
      left: 100%;
    }
    
    .btn-danger:hover {
      background: linear-gradient(135deg, #ff4b2b 0%, #ff416c 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 65, 108, 0.6);
    }
    
    /* Action buttons */
    .btn-action {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: none;
      color: white;
      transition: all 0.3s;
      cursor: pointer;
    }
    
    .edit-action {
      background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
      box-shadow: 0 4px 10px rgba(247, 151, 30, 0.3);
    }
    
    .edit-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(247, 151, 30, 0.5);
    }
    
    .delete-action {
      background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
      box-shadow: 0 4px 10px rgba(255, 65, 108, 0.3);
    }
    
    .delete-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(255, 65, 108, 0.5);
    }
    
    /* DataTable controls */
    .dataTables_length select {
      border-radius: 8px;
      padding: 6px 30px 6px 10px;
      border: 1px solid #e0e0e0;
      background-color: #f8f9fa;
      font-weight: 500;
    }
    
    .dataTables_filter {
      position: relative;
    }
    
    .search-icon {
      position: absolute;
      left: 10px;
      top: 10px;
      color: #adb5bd;
    }
    
    .dataTables_filter input {
        border-radius: 8px;
        padding: 8px 15px 8px 35px;
        border: 1px solid #e0e0e0;
        background-color: #f8f9fa;
        width: 250px;
        font-weight: 500;
        outline: none;
      }
      
      .dataTables_filter input:focus {
        border-color: #43cea2;
        box-shadow: 0 0 0 0.2rem rgba(67, 206, 162, 0.25);
      }
    
    .dataTables_paginate .paginate_button {
      border-radius: 8px;
      padding: 5px 12px;
      margin: 0 3px;
      border: 1px solid #e0e0e0;
      background-color: #f8f9fa;
      color: #495057 !important;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .dataTables_paginate .paginate_button.current {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white !important;
      border: none;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(67, 206, 162, 0.3);
    }
    
    .dataTables_paginate .paginate_button:hover {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white !important;
      border: none;
    }
    
    /* Page title */
    h1.fw-bold {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      color: transparent;
    }
    
    /* Hide admin-only columns for user role */
    .admin-only {
      display: table-cell;
    }
    
    /* Mobile card styling */
    .mobile-card {
      display: none;
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
      padding: 24px;
      margin-bottom: 30px;
      transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
      position: relative;
      overflow: hidden;
      border-left: 6px solid #43cea2;
      width: 100%;
      backdrop-filter: blur(10px);
      background-color: rgba(255, 255, 255, 0.9);
    }
    
    .mobile-card:hover {
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
      transform: translateY(-8px) scale(1.02);
    }
    
    .mobile-card:before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 150px;
      height: 150px;
      background: linear-gradient(135deg, rgba(67, 206, 162, 0.08) 0%, rgba(24, 90, 157, 0.08) 100%);
      border-radius: 0 0 0 100%;
      z-index: 0;
      transition: all 0.4s ease;
    }
    
    .mobile-card:hover:before {
      width: 180px;
      height: 180px;
      opacity: 0.8;
    }
    
    .mobile-card .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding: 0 0 15px 0;
      background-color: transparent;
      border-bottom: 2px solid rgba(67, 206, 162, 0.1);
      position: relative;
      z-index: 1;
      font-weight: 700;
      color: #43cea2;
    }
    
    .mobile-card .card-content {
      margin-bottom: 20px;
      position: relative;
      z-index: 1;
      padding: 0 5px;
      display: flex;
      flex-direction: column;
    }
    
    .mobile-card .item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
      padding-bottom: 12px;
      border-bottom: 1px dashed rgba(67, 206, 162, 0.08);
      transition: all 0.3s ease;
    }
    
    .mobile-card .item:hover {
      background-color: rgba(67, 206, 162, 0.02);
      padding-left: 5px;
      padding-right: 5px;
      border-radius: 8px;
    }
    
    .mobile-card .item:last-child {
      border-bottom: none;
      margin-bottom: 0;
    }
    
    .mobile-card .label {
      font-weight: 500;
      color: #43cea2;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }
    
    .mobile-card .item:hover .label {
      transform: translateX(3px);
    }
    
    .mobile-card .value {
      font-weight: 600;
      text-align: right;
      color: #333;
      transition: all 0.3s ease;
    }
    
    .mobile-card .item:hover .value {
      transform: translateX(-3px);
    }
    
    .mobile-card .card-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      padding: 12px 0 0 0;
      background-color: transparent;
      border-top: 1px solid rgba(0,0,0,0.05);
      position: relative;
      z-index: 1;
      margin-top: 15px;
    }
    
    .mobile-card .card-icon {
      position: absolute;
      bottom: 15px;
      right: 15px;
      font-size: 3rem;
      opacity: 0.05;
      color: #43cea2;
      transition: all 0.3s ease;
      transform: rotate(-15deg);
    }
    
    .mobile-card:hover .card-icon {
      opacity: 0.1;
      transform: rotate(0deg) scale(1.1);
    }
    
    .mobile-card:hover {
      border-left-width: 8px;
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
      background-color: rgba(67, 206, 162, 0.2);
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
    
    /* Mobile list container */
    .mobile-list-container {
      display: none;
      flex-direction: column;
      gap: 20px;
      margin-top: 20px;
      width: 100%;
      padding: 0 15px;
      animation: fadeIn 0.5s ease-in-out;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Modal styling */
    .modal-content {
      border-radius: 15px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      animation: modalFadeIn 0.3s ease-out;
    }
    
    @keyframes modalFadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .modal-header {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
      color: white;
      border-bottom: none;
      padding: 15px 20px;
    }
    
    .modal-footer {
      border-top: 1px solid rgba(0,0,0,0.05);
      padding: 15px 20px;
    }
    
    .modal-body {
      padding: 20px;
    }
    
    .modal-body .form-label {
      font-weight: 600;
      color: #495057;
      margin-bottom: 8px;
    }
    
    .btn-close-white {
      filter: brightness(0) invert(1);
    }
    
    /* SweetAlert customization */
    .swal2-popup {
      border-radius: 15px;
      padding: 20px;
    }
    
    .swal2-title {
      font-weight: 600;
      color: #333;
    }
    
    .swal2-confirm {
      background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%) !important;
      border-radius: 10px !important;
      box-shadow: 0 4px 15px rgba(67, 206, 162, 0.4) !important;
    }
    
    .swal2-cancel {
      background: linear-gradient(135deg, #8e9eab 0%, #eef2f3 100%) !important;
      color: #333 !important;
      border-radius: 10px !important;
      box-shadow: 0 4px 15px rgba(142, 158, 171, 0.4) !important;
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
        gap: 20px;
        margin-top: 20px;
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
      
      .dtr-details {
        border-radius: 10px;
        margin-top: 10px;
      }
      
      /* Form styling */
      .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        background-color: #f8f9fa;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
      }
      
      .form-control:focus, .form-select:focus {
        border-color: #43cea2;
        box-shadow: 0 0 0 0.25rem rgba(67, 206, 162, 0.25);
        background-color: #fff;
      }
      
      .dtr-details li {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
      }
      
      .dtr-details li:last-child {
        border-bottom: none;
      }
      
      .dtr-title {
        font-weight: 600;
        color: #495057;
      }
      
      .dtr-data {
        text-align: right;
        font-weight: 500;
        color: #212529;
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
        <h1 class="fw-bold">Data WACS</h1>
      </div>
        <div id="admin-actions" class="mb-4">
          <button id="addBtn" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Tambah Data</button>
        </div>
        <div class="card p-4">
          <div class="card-body">
            <div class="table-responsive">
              <table id="wacsTable" class="display w-100">
                <thead>
                  <tr id="adminColumns">
                    <th class="admin-only">ID</th>
                    <th class="admin-only">ID User</th>
                    <th class="admin-only">Perusahaan</th>
                    <th>Aplikasi</th>
                    <th>Lisensi</th>
                    <th class="admin-only">Qty</th>
                    <th class="admin-only">Setup Price</th>
                    <th class="admin-only">Annual Price</th>
                    <th>Jumlah User</th>
                    <th>Jumlah Koneksi WA</th>
                    <th>Status</th>
                    <th class="admin-only">Kode</th>
                    <th>Expired</th>
                    <th id="actionHeader" class="hidden admin-only">Aksi</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
            <div id="mobile-list-container" class="mobile-list-container">
              <!-- Mobile cards akan diisi melalui JavaScript -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../include/js/layout.js"></script>
  <script>

    // Layout.js akan menangani logout function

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
    const userRole = localStorage.getItem('role') || 'user'; // Mendapatkan role user dari localStorage
    
    // Animasi untuk judul halaman
    document.querySelector('h1.fw-bold').classList.add('animate__animated', 'animate__fadeInDown');

    // Menyembunyikan tombol 'Tambah Data' jika role adalah 'user'
    if (userRole === 'user') {
      document.getElementById('addBtn').style.display = 'none'; // Menyembunyikan tombol tambah data
    } else {
      document.getElementById('addBtn').style.display = 'inline-block'; // Menampilkan tombol tambah data untuk admin
      // Animasi untuk tombol tambah data
      document.getElementById('addBtn').classList.add('animate__animated', 'animate__bounceIn');
    }

    // Menampilkan atau menyembunyikan aksi berdasarkan role
    if(userRole === 'admin') {
      document.getElementById('actionHeader').classList.remove('hidden'); // Menampilkan header aksi hanya untuk admin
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
        $('#editJumlahKoneksiwa').val(data.jumlah_koneksiwa);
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
        ? '/zikopanel/api/wacs.php'
        : `/zikopanel/api/wacs.php?id_user=${localStorage.getItem('user_id')}`;

      // Hapus container list mobile jika sudah ada
      $('#mobile-list-container').empty();
      
      // Tambahkan CSS dinamis untuk loading indicator
      const loadingStyle = document.createElement('style');
      loadingStyle.id = 'loading-style';
      loadingStyle.innerHTML = `
        .loading-container {
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          padding: 30px;
          background: linear-gradient(135deg, rgba(67, 206, 162, 0.05) 0%, rgba(24, 90, 157, 0.05) 100%);
          border-radius: 20px;
          box-shadow: 0 10px 30px rgba(0,0,0,0.08);
          margin: 20px 0;
        }
        .loading-spinner {
          width: 50px;
          height: 50px;
          border: 3px solid rgba(67, 206, 162, 0.2);
          border-radius: 50%;
          border-top-color: #43cea2;
          animation: spin 1s ease-in-out infinite;
          margin-bottom: 15px;
        }
        .loading-text {
          color: #43cea2;
          font-weight: 600;
          font-size: 16px;
          letter-spacing: 0.5px;
        }
        @keyframes spin {
          to { transform: rotate(360deg); }
        }
      `;
      document.head.appendChild(loadingStyle);
      
      // Tambahkan loading indicator ke container
      $('#mobile-list-container').html(`
        <div class="loading-container animate__animated animate__fadeIn">
          <div class="loading-spinner"></div>
          <div class="loading-text">Memuat data WACS...</div>
        </div>
      `);
      
      // Tampilkan loading indicator dengan SweetAlert2
      Swal.fire({
        title: 'Memuat Data',
        text: 'Mohon tunggu sebentar...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
      
      console.log('Fetching data from ' + apiUrl);
      $.getJSON(apiUrl)
        .done(function(data) {
          console.log('API response:', data);
          table.clear();
          
          // Jika data adalah array, gunakan langsung, jika tidak, periksa apakah ada properti 'data'
          const dataArray = Array.isArray(data) ? data : (data.data || []);
          
          // Tutup loading indicator
          Swal.close();
          
          // Hapus loading style
          $('#loading-style').remove();
          
          // Kosongkan container mobile cards
          $('#mobile-list-container').empty();
          
          // Atur lebar tabel agar responsif
          $('.table-responsive').css('width', '100%');
          $('#wacsTable').css('width', '100%');
          
          dataArray.forEach((row, index) => {
            // Format harga dengan format mata uang
            const formatCurrency = (value) => {
              if (!value) return '';
              return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
              }).format(value);
            };
            let aksi = '';
            if(userRole === 'admin') {
              aksi = `<div class="d-flex justify-content-center gap-2">
                <button class='btn-action edit-action' data-id='${row.id}' data-bs-toggle="tooltip" title="Edit Data">
                  <i class='bi bi-pencil-fill'></i>
                </button>
                <button class='btn-action delete-action' data-id='${row.id}' data-bs-toggle="tooltip" title="Hapus Data">
                  <i class='bi bi-trash-fill'></i>
                </button>
              </div>`;
            }
            
            // Format status dengan badge warna
            let statusBadge = '';
            if (row.status) {
              if (row.status.toLowerCase() === 'aktif') {
                statusBadge = `<span class='badge status-active' data-bs-toggle="tooltip" title="Lisensi Aktif">${row.status}</span>`;
              } else if (row.status.toLowerCase() === 'tidak aktif') {
                statusBadge = `<span class='badge status-inactive' data-bs-toggle="tooltip" title="Lisensi Tidak Aktif">${row.status}</span>`;
              } else {
                statusBadge = `<span class='badge status-pending' data-bs-toggle="tooltip" title="Status Pending">${row.status}</span>`;
              }
            }
            
            // Format expired dengan badge warna berdasarkan sisa hari
            let expiredBadge = '';
            if (row.expired) {
              const today = new Date();
              const expiredDate = new Date(row.expired);
              const diffTime = expiredDate - today;
              const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
              
              let tooltipText = '';
              if (diffDays <= 0) {
                tooltipText = 'Lisensi telah kedaluwarsa';
                expiredBadge = `<span class='badge expired-danger' data-bs-toggle="tooltip" title="${tooltipText}">${row.expired}</span>`;
              } else if (diffDays <= 30) {
                tooltipText = `Lisensi akan kedaluwarsa dalam ${diffDays} hari`;
                expiredBadge = `<span class='badge expired-warning' data-bs-toggle="tooltip" title="${tooltipText}">${row.expired}</span>`;
              } else {
                tooltipText = `Lisensi akan kedaluwarsa dalam ${diffDays} hari`;
                expiredBadge = `<span class='badge expired-success' data-bs-toggle="tooltip" title="${tooltipText}">${row.expired}</span>`;
              }
            }
            
            // Delay untuk animasi bertahap
            setTimeout(() => {
              if (userRole === 'admin') {
                // Tampilkan semua kolom untuk admin
                table.row.add([
                  row.id,
                  row.id_user,
                  row.perusahaan || '-',
                  `<span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || ''}</span>`,
                  row.lisensi || '',
                  row.qty || '',
                  formatCurrency(row.setup_price) || '',
                  formatCurrency(row.annual_price) || '',
                  row.jumlah_user || '',
                  row.jumlah_koneksiwa || '',
                  statusBadge,
                  row.kode || '',
                  expiredBadge,
                  aksi
                ]);
                
                // Buat mobile card untuk admin dengan desain yang lebih menarik
                let appIcon = 'bi-app';
                if (row.aplikasi) {
                  if (row.aplikasi.toLowerCase().includes('wacs')) appIcon = 'bi-whatsapp';
                  else if (row.aplikasi.toLowerCase().includes('abseno')) appIcon = 'bi-calendar-check';
                  else if (row.aplikasi.toLowerCase().includes('pos')) appIcon = 'bi-shop';
                  else if (row.aplikasi.toLowerCase().includes('erp')) appIcon = 'bi-building';
                  else if (row.aplikasi.toLowerCase().includes('crm')) appIcon = 'bi-people';
                  else appIcon = 'bi-app';
                }
                
                let mobileCard = `
                  <div class="mobile-card animate__animated animate__fadeIn" data-id="${row.id}" style="animation-delay: ${index * 0.1}s">
                    <div class="card-header">
                      <span><span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || 'WACS'}</span></span>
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
                        <span class="label">Jumlah Koneksi WA:</span>
                        <span class="value">${row.jumlah_koneksiwa || '0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Setup Price:</span>
                        <span class="value">${formatCurrency(row.setup_price) || 'Rp 0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Annual Price:</span>
                        <span class="value">${formatCurrency(row.annual_price) || 'Rp 0'}</span>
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
                      <i class="bi ${appIcon}"></i>
                    </div>
                  </div>
                `;
                $('#mobile-list-container').append(mobileCard);
              } else {
                // Tampilkan hanya kolom tertentu untuk user
                // Pastikan jumlah kolom sesuai dengan definisi kolom yang terlihat untuk user
                table.row.add([
                  `<span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || ''}</span>`,
                  row.lisensi || '',
                  row.jumlah_user || '',
                  row.jumlah_koneksiwa || '',
                  statusBadge,
                  expiredBadge
                ]);
                
                // Buat mobile card untuk user dengan desain yang lebih menarik
                let appIcon = 'bi-app';
                if (row.aplikasi) {
                  if (row.aplikasi.toLowerCase().includes('wacs')) appIcon = 'bi-whatsapp';
                  else if (row.aplikasi.toLowerCase().includes('abseno')) appIcon = 'bi-calendar-check';
                  else if (row.aplikasi.toLowerCase().includes('pos')) appIcon = 'bi-shop';
                  else if (row.aplikasi.toLowerCase().includes('erp')) appIcon = 'bi-building';
                  else if (row.aplikasi.toLowerCase().includes('crm')) appIcon = 'bi-people';
                  else appIcon = 'bi-app';
                }
                
                let mobileCard = `
                  <div class="mobile-card animate__animated animate__fadeIn" data-id="${row.id}" style="animation-delay: ${index * 0.1}s">
                    <div class="card-header">
                      <span><span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || 'WACS'}</span></span>
                      <span>${statusBadge}</span>
                    </div>
                    <div class="card-content">
                      <div class="item">
                        <span class="label">Lisensi:</span>
                        <span class="value">${row.lisensi || '-'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Jumlah User:</span>
                        <span class="value">${row.jumlah_user || '0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Jumlah Koneksi WA:</span>
                        <span class="value">${row.jumlah_koneksiwa || '0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Expired:</span>
                        <span class="value">${expiredBadge}</span>
                      </div>
                    </div>
                    <div class="card-icon">
                      <i class="bi ${appIcon}"></i>
                    </div>
                  </div>
                `;
                $('#mobile-list-container').append(mobileCard);
              }
              
              // Animasi untuk baris yang baru ditambahkan
              setTimeout(() => {
                const newRow = table.row(index).node();
                $(newRow).addClass('animate__animated animate__fadeIn');
              }, 50);
              
            }, index * 100); // Delay bertahap untuk setiap baris
          });
          
          // Menunggu semua baris selesai ditambahkan sebelum menggambar tabel
          setTimeout(() => {
            table.draw();
            
            // Inisialisasi tooltip setelah tabel digambar
            $('[data-bs-toggle="tooltip"]').tooltip();
          }, dataArray.length * 100 + 100);
        })
        .fail(function(jqXHR, textStatus, errorThrown) {
          console.error('Gagal load data:', textStatus, errorThrown);
          Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: 'Terjadi kesalahan saat memuat data: ' + textStatus,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#43cea2'
          }).then((result) => {
            if (result.isConfirmed) {
              fetchData();
            }
          });
        });
    }

    // Fungsi untuk mengambil data user dan mengisi dropdown
    function fetchUsers() {
      $.ajax({
        url: '/zikopanel/api/user.php?all=true',
        type: 'GET',
        headers: getAuthHeaders(),
        success: function(data) {
          // Kosongkan dropdown kecuali opsi default
          $('#addWacsForm #id_user').html('<option value="">Pilih User</option>');
          $('#editWacsForm #id_user').html('<option value="">Pilih User</option>');
          
          // Isi dropdown dengan data user
          $.each(data, function(index, user) {
            $('#addWacsForm #id_user').append(`<option value="${user.id}" data-perusahaan="${user.perusahaan || '-'}">${user.id} - ${user.nama}</option>`);
            $('#editWacsForm #id_user').append(`<option value="${user.id}" data-perusahaan="${user.perusahaan || '-'}">${user.id} - ${user.nama}</option>`);
          });
        },
        error: function(xhr, status, error) {
          console.error('Error fetching users:', error);
          if (xhr.status === 401) {
            handleAuthError();
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Gagal Memuat Data User',
              text: 'Terjadi kesalahan saat memuat data user: ' + error,
              confirmButtonColor: '#43cea2'
            });
          }
        }
      });
    }
    
    // Event handler untuk mengisi field perusahaan saat user dipilih
    $('#addWacsForm #id_user, #editWacsForm #id_user').on('change', function() {
      const selectedOption = $(this).find('option:selected');
      const perusahaan = selectedOption.data('perusahaan') || '-';
      
      // Isi field perusahaan
      $(this).closest('form').find('#perusahaan').val(perusahaan);
    });
    
    $(document).ready(function() {
      // Panggil fungsi untuk mengambil data user
      fetchUsers();
      
      // Event handler untuk tombol add untuk memastikan dropdown terisi
      $('#addBtn').on('click', function() {
        if ($('#addWacsForm #id_user option').length <= 1) {
          fetchUsers();
        }
      });
      
      // Event handler untuk tombol edit untuk memastikan dropdown terisi
      $(document).on('click', '.edit-action', function() {
        if ($('#editWacsForm #id_user option').length <= 1) {
          fetchUsers();
        }
      });
      
      // Inisialisasi DataTable dengan kolom yang berbeda berdasarkan role
      if (userRole === 'admin') {
        table = $('#wacsTable').DataTable({
          paging: true,
          searching: true,
          ordering: true,
          autoWidth: false,
          language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari data...",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data yang tersedia",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
              first: "Pertama",
              last: "Terakhir",
              next: "Selanjutnya",
              previous: "Sebelumnya"
            }
          },
          responsive: {
            details: {
              display: $.fn.dataTable.Responsive.display.childRowImmediate,
              type: 'none',
              renderer: function(api, rowIdx, columns) {
                var data = $.map(columns, function(col, i) {
                // Skip hidden columns or columns that should not be shown in responsive view
                if (col.hidden && col.title !== 'ID' && col.title !== 'ID User') {
                  return '<div class="item"><span class="label">' + col.title + ':</span> <span class="value">' + col.data + '</span></div>';
                }
                return '';
              }).join('');
              
              return data ? 
                '<div class="card-content">' + data + '</div>' : 
                false;
            }
          }
        },
        columnDefs: [
          { responsivePriority: 1, targets: [2, 3, 9] }, // Aplikasi, Lisensi, Status are most important
          { responsivePriority: 2, targets: [10] }, // Kode
          { responsivePriority: 3, targets: [7, 8] }, // Jumlah User, Jumlah Koneksi WA
          { responsivePriority: 4, targets: [11] }, // Expired
          { responsivePriority: 5, targets: [5, 6] }, // Setup Price, Annual Price
          { responsivePriority: 6, targets: [0, 1, 4] } // ID, ID User, Qty (least important)
        ]
      });
      } else {
        // DataTable untuk user dengan kolom terbatas
        table = $('#wacsTable').DataTable({
          paging: true,
          searching: true,
          ordering: true,
          autoWidth: false,
          responsive: true,
          language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari data...",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data yang tersedia",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
              first: "Pertama",
              last: "Terakhir",
              next: "Selanjutnya",
              previous: "Sebelumnya"
            }
          },
          columnDefs: [
            { targets: '.admin-only', visible: false } // Sembunyikan kolom admin-only
          ],
          // Definisikan kolom yang akan digunakan untuk user
          columns: [
            { title: "Aplikasi" },
            { title: "Lisensi" },
            { title: "Jumlah User" },
            { title: "Jumlah Koneksi WA" },
            { title: "Status" },
            { title: "Expired" }
          ]
        });
        
        // Sembunyikan kolom yang tidak diperlukan untuk user
        $('.admin-only').hide();
      }
      
      // Tambahkan ikon pencarian ke filter
      $('.dataTables_filter input').before('<i class="bi bi-search search-icon"></i>');
      
      // Tambahkan kelas untuk styling
      $('.dataTables_length select').addClass('form-select form-select-sm');
      $('.dataTables_filter input').addClass('form-control form-control-sm');
      
      fetchData();
      setInterval(fetchData, 30000); // Refresh data setiap 30 detik
    });
  </script>
  
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>
  
  <!-- Font Awesome for WhatsApp Icon -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <!-- Modal Tambah Data -->
  <div class="modal fade" id="addWacsModal" tabindex="-1" aria-labelledby="addWacsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); color: white;">
          <h5 class="modal-title" id="addWacsModalLabel">Tambah Data WACS</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addWacsForm">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="id_user" class="form-label">ID User</label>
                <select class="form-select" id="id_user" name="id_user" required style="border-radius: 10px; padding: 10px;">
                  <option value="">Pilih User</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="aplikasi" class="form-label">Aplikasi</label>
                <select class="form-select" id="aplikasi" name="aplikasi" required style="border-radius: 10px; padding: 10px;">
                  <option value="">Pilih Aplikasi</option>
                  <option value="WACS">WACS</option>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-12">
                <label for="perusahaan" class="form-label">Perusahaan</label>
                <input type="text" class="form-control" id="perusahaan" name="perusahaan" readonly style="border-radius: 10px; padding: 10px;">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="lisensi" class="form-label">Lisensi</label>
                <select class="form-select" id="lisensi" name="lisensi" required>
                  <option value="">Pilih Lisensi</option>
                  <option value="Basic">Basic</option>
                  <option value="Standard">Standard</option>
                  <option value="Premium">Premium</option>
                  <option value="Enterprise">Enterprise</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="qty" class="form-label">Qty</label>
                <input type="number" class="form-control" id="qty" name="qty" required>
              </div>
            </div>
            <div class="row mb-3" style="display: none;">
              <div class="col-md-6">
                <label for="setup_price" class="form-label">Setup Price</label>
                <input type="number" class="form-control" id="setup_price" name="setup_price" value="0" required>
              </div>
              <div class="col-md-6">
                <label for="annual_price" class="form-label">Annual Price</label>
                <input type="number" class="form-control" id="annual_price" name="annual_price" value="0" required>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="jumlah_user" class="form-label">Jumlah User</label>
                <input type="number" class="form-control" id="jumlah_user" name="jumlah_user" required>
              </div>
              <div class="col-md-6">
                <label for="jumlah_koneksiwa" class="form-label">Jumlah Koneksi WA</label>
                <input type="number" class="form-control" id="jumlah_koneksiwa" name="jumlah_koneksiwa" required>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                  <option value="">Pilih Status</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Tidak Aktif">Tidak Aktif</option>
                  <option value="Pending">Pending</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="kode" class="form-label">Kode</label>
                <input type="text" class="form-control" id="kode" name="kode" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="expired" class="form-label">Tanggal Expired</label>
              <input type="date" class="form-control" id="expired" name="expired" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
          <button type="button" class="btn btn-primary" id="saveAddBtn" style="border-radius: 10px; background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); border: none;">Simpan</button>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Modal Edit Data -->
  <div class="modal fade" id="editWacsModal" tabindex="-1" aria-labelledby="editWacsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); color: white;">
          <h5 class="modal-title" id="editWacsModalLabel">Edit Data WACS</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editWacsForm">
            <input type="hidden" id="id" name="id">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="id_user" class="form-label">ID User</label>
                <select class="form-select" id="id_user" name="id_user" required style="border-radius: 10px; padding: 10px;">
                  <option value="">Pilih User</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="aplikasi" class="form-label">Aplikasi</label>
                <select class="form-select" id="aplikasi" name="aplikasi" required style="border-radius: 10px; padding: 10px;">
                  <option value="">Pilih Aplikasi</option>
                  <option value="WACS">WACS</option>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-12">
                <label for="perusahaan" class="form-label">Perusahaan</label>
                <input type="text" class="form-control" id="perusahaan" name="perusahaan" readonly style="border-radius: 10px; padding: 10px;">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="lisensi" class="form-label">Lisensi</label>
                <select class="form-select" id="lisensi" name="lisensi" required>
                  <option value="">Pilih Lisensi</option>
                  <option value="Basic">Basic</option>
                  <option value="Standard">Standard</option>
                  <option value="Premium">Premium</option>
                  <option value="Enterprise">Enterprise</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="qty" class="form-label">Qty</label>
                <input type="number" class="form-control" id="qty" name="qty" required>
              </div>
            </div>
            <div class="row mb-3" style="display: none;">
              <div class="col-md-6">
                <label for="setup_price" class="form-label">Setup Price</label>
                <input type="number" class="form-control" id="setup_price" name="setup_price" value="0" required>
              </div>
              <div class="col-md-6">
                <label for="annual_price" class="form-label">Annual Price</label>
                <input type="number" class="form-control" id="annual_price" name="annual_price" value="0" required>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="jumlah_user" class="form-label">Jumlah User</label>
                <input type="number" class="form-control" id="jumlah_user" name="jumlah_user" required>
              </div>
              <div class="col-md-6">
                <label for="jumlah_koneksiwa" class="form-label">Jumlah Koneksi WA</label>
                <input type="number" class="form-control" id="jumlah_koneksiwa" name="jumlah_koneksiwa" required>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                  <option value="">Pilih Status</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Tidak Aktif">Tidak Aktif</option>
                  <option value="Pending">Pending</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="kode" class="form-label">Kode</label>
                <input type="text" class="form-control" id="kode" name="kode" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="expired" class="form-label">Tanggal Expired</label>
              <input type="date" class="form-control" id="expired" name="expired" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
          <button type="button" class="btn btn-primary" id="saveEditBtn" style="border-radius: 10px; background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); border: none;">Simpan</button>
        </div>
      </div>
    </div>
  </div>
  
  <script>
    // Event handler untuk tombol tambah data
    $('#addBtn').on('click', function() {
      // Reset form
      $('#addWacsForm').trigger('reset');
      // Set nilai default untuk setup_price dan annual_price
      $('#addWacsForm #setup_price').val(0);
      $('#addWacsForm #annual_price').val(0);
      // Tampilkan modal tambah data
      $('#addWacsModal').modal('show');
    });
    
    // Event handler untuk tombol edit
    $(document).on('click', '.edit-action', function() {
      const id = $(this).data('id');
      // Tampilkan modal edit dengan data yang sudah ada
      $.getJSON(`/zikopanel/api/wacs.php?id=${id}`)
        .done(function(data) {
          // Isi form dengan data yang ada
          $('#editWacsForm #id').val(data.id);
          $('#editWacsForm #id_user').val(data.id_user);
          
          // Tunggu sebentar untuk memastikan dropdown user sudah terisi
          setTimeout(() => {
            // Pilih user berdasarkan id_user
            $('#editWacsForm #id_user').val(data.id_user);
            // Isi field perusahaan berdasarkan user yang dipilih
            const selectedOption = $('#editWacsForm #id_user option:selected');
            const perusahaan = selectedOption.data('perusahaan') || '-';
            $('#editWacsForm #perusahaan').val(perusahaan);
          }, 500);
          
          $('#editWacsForm #aplikasi').val(data.aplikasi);
          $('#editWacsForm #lisensi').val(data.lisensi);
          $('#editWacsForm #qty').val(data.qty);
          $('#editWacsForm #setup_price').val(data.setup_price);
          $('#editWacsForm #annual_price').val(data.annual_price);
          $('#editWacsForm #jumlah_user').val(data.jumlah_user);
          $('#editWacsForm #jumlah_koneksiwa').val(data.jumlah_koneksiwa);
          $('#editWacsForm #status').val(data.status);
          $('#editWacsForm #kode').val(data.kode);
          $('#editWacsForm #expired').val(data.expired);
          
          // Tampilkan modal edit
          $('#editWacsModal').modal('show');
        })
        .fail(function(jqXHR, textStatus, errorThrown) {
          Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: 'Terjadi kesalahan saat memuat data: ' + textStatus,
            confirmButtonColor: '#43cea2'
          });
        });
    });
    
    // Event handler untuk tombol hapus
    $(document).on('click', '.delete-action', function() {
      const id = $(this).data('id');
      // Konfirmasi hapus data
      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
      }).then((result) => {
        if (result.isConfirmed) {
          // Proses hapus data menggunakan metode DELETE
          $.ajax({
            url: '/zikopanel/api/wacs.php',
            type: 'DELETE',
            contentType: 'application/json',
            data: JSON.stringify({ id: id }),
            headers: getAuthHeaders(),
            success: function(response) {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data berhasil dihapus',
                confirmButtonColor: '#43cea2'
              }).then(() => {
                fetchData(); // Refresh data setelah hapus
              });
            },
            error: function(xhr, status, error) {
              Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Gagal menghapus data: ' + (xhr.responseJSON?.error || error),
                confirmButtonColor: '#43cea2'
              });
            }
          });
        }
      });
    });
    
    // Event handler untuk tombol simpan pada modal tambah data
    $('#saveAddBtn').on('click', function() {
      // Validasi form
      const form = document.getElementById('addWacsForm');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      
      // Kumpulkan data form
      const formData = {
        id_user: $('#addWacsForm #id_user').val(),
        perusahaan: $('#addWacsForm #perusahaan').val(),
        aplikasi: $('#addWacsForm #aplikasi').val(),
        lisensi: $('#addWacsForm #lisensi').val(),
        qty: $('#addWacsForm #qty').val(),
        setup_price: $('#addWacsForm #setup_price').val(),
        annual_price: $('#addWacsForm #annual_price').val(),
        jumlah_user: $('#addWacsForm #jumlah_user').val(),
        jumlah_koneksiwa: $('#addWacsForm #jumlah_koneksiwa').val(),
        status: $('#addWacsForm #status').val(),
        kode: $('#addWacsForm #kode').val(),
        expired: $('#addWacsForm #expired').val()
      };
      
      // Kirim data ke API menggunakan metode POST
      $.ajax({
        url: '/zikopanel/api/wacs.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        headers: getAuthHeaders(),
        success: function(response) {
          // Tutup modal
          $('#addWacsModal').modal('hide');
          
          // Tampilkan pesan sukses
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data berhasil ditambahkan',
            confirmButtonColor: '#43cea2'
          }).then(() => {
            fetchData(); // Refresh data setelah tambah
          });
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal menambahkan data: ' + (xhr.responseJSON?.error || error),
            confirmButtonColor: '#43cea2'
          });
        }
      });
    });
    
    // Event handler untuk tombol simpan pada modal edit data
    $('#saveEditBtn').on('click', function() {
      // Validasi form
      const form = document.getElementById('editWacsForm');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      
      // Kumpulkan data form
      const formData = {
        id: $('#editWacsForm #id').val(),
        id_user: $('#editWacsForm #id_user').val(),
        perusahaan: $('#editWacsForm #perusahaan').val(),
        aplikasi: $('#editWacsForm #aplikasi').val(),
        lisensi: $('#editWacsForm #lisensi').val(),
        qty: $('#editWacsForm #qty').val(),
        setup_price: $('#editWacsForm #setup_price').val(),
        annual_price: $('#editWacsForm #annual_price').val(),
        jumlah_user: $('#editWacsForm #jumlah_user').val(),
        jumlah_koneksiwa: $('#editWacsForm #jumlah_koneksiwa').val(),
        status: $('#editWacsForm #status').val(),
        kode: $('#editWacsForm #kode').val(),
        expired: $('#editWacsForm #expired').val()
      };
      
      // Kirim data ke API menggunakan metode PUT
      $.ajax({
        url: '/zikopanel/api/wacs.php',
        type: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        headers: getAuthHeaders(),
        success: function(response) {
          // Tutup modal
          $('#editWacsModal').modal('hide');
          
          // Tampilkan pesan sukses
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data berhasil diperbarui',
            confirmButtonColor: '#43cea2'
          }).then(() => {
            fetchData(); // Refresh data setelah edit
          });
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal memperbarui data: ' + (xhr.responseJSON?.error || error),
            confirmButtonColor: '#43cea2'
          });
        }
      });
    });
    
    // Event handler untuk tombol edit pada mobile card
    $(document).on('click', '.edit-btn', function() {
      const id = $(this).data('id');
      // Trigger click pada tombol edit yang sesuai di tabel
      $(`.edit-action[data-id="${id}"]`).click();
    });
    
    // Event handler untuk tombol hapus pada mobile card
    $(document).on('click', '.delete-btn', function() {
      const id = $(this).data('id');
      // Trigger click pada tombol hapus yang sesuai di tabel
      $(`.delete-action[data-id="${id}"]`).click();
    });
    
    // Tambahkan event listener untuk resize window
    $(window).on('resize', function() {
      // Atur lebar tabel agar responsif
      $('.table-responsive').css('width', '100%');
      $('#wacsTable').css('width', '100%');
      
      // Inisialisasi tooltip setelah resize
      $('[data-bs-toggle="tooltip"]').tooltip();
    });
    
    // Tambahkan event listener untuk klik pada mobile card
    $(document).on('click', '.mobile-card', function(e) {
      // Jangan lakukan apa-apa jika yang diklik adalah tombol
      if ($(e.target).closest('button').length || $(e.target).closest('i').length) {
        return;
      }
      
      // Tambahkan efek ripple
      const card = $(this);
      const ripple = $('<span class="ripple"></span>');
      const diameter = Math.max(card.outerWidth(), card.outerHeight());
      const radius = diameter / 2;
      
      ripple.css({
        width: diameter,
        height: diameter,
        left: e.pageX - card.offset().left - radius,
        top: e.pageY - card.offset().top - radius
      }).appendTo(card);
      
      setTimeout(function() {
        ripple.remove();
      }, 600);
    });
  </script>
</body>
</html>
