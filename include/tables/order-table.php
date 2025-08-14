<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Order (Bima Gen 3)</title>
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
    
    /* Modern Card Styling */
    .card {
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
      border: none;
      transition: transform 0.3s, box-shadow 0.3s;
      overflow: hidden;
      position: relative;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
    }
    
    /* Table Responsive Styling */
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }
    
    table.dataTable {
      width: 100% !important;
      margin-bottom: 1rem;
      color: #212529;
      border-collapse: collapse;
    }
    
    /* Table Header Styling */
    table.dataTable thead th {
      position: relative;
      background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
      color: white;
      padding: 15px 10px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.85rem;
      border: none;
      vertical-align: middle;
      text-align: center;
      transition: all 0.3s ease;
    }
    
    table.dataTable thead th:hover {
      background: linear-gradient(135deg, #e5492a 0%, #d88917 100%);
    }
    
    table.dataTable thead th::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background: rgba(255, 255, 255, 0.2);
    }
    
    /* Table Row Styling */
    table.dataTable tbody tr {
      transition: all 0.3s ease;
      border-radius: 8px;
      background-color: #ffffff;
    }
    
    table.dataTable tbody tr:hover {
      background-color: rgba(240, 152, 25, 0.05);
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
    }
    
    @keyframes fadeInCell {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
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
      background: linear-gradient(135deg, #6f42c1 0%, #6610f2 100%);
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
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(240, 152, 25, 0.2);
    }
    
    .btn-primary:hover {
      background: linear-gradient(135deg, #e5492a 0%, #d88917 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(240, 152, 25, 0.3);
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
    .btn-action {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin: 0 3px;
      transition: all 0.3s;
      border: none;
      color: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      cursor: pointer;
    }
    
    .btn-action:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
    
    .btn-action i {
      font-size: 14px;
    }
    
    .btn-action.printBtn {
      background: linear-gradient(135deg, #17a2b8 0%, #0dcaf0 100%);
    }
    
    .btn-action.paymentBtn {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .btn-action.edit-action {
      background: linear-gradient(135deg, #ffc107 0%, #F09819 100%);
    }
    
    .btn-action.delete-action {
      background: linear-gradient(135deg, #dc3545 0%, #ff4b2b 100%);
    }
    
    /* DataTable Controls Styling */
    .dataTables_wrapper .dataTables_length select {
      border-radius: 50px;
      padding: 5px 30px 5px 15px;
      border: 1px solid #e0e0e0;
      background-color: #f8f9fa;
      font-weight: 500;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_length select:focus {
      border-color: #FF512F;
      box-shadow: 0 2px 15px rgba(240, 152, 25, 0.2);
      outline: none;
    }
    
    .dataTables_wrapper .dataTables_filter input {
      border-radius: 50px;
      border: 1px solid #e0e0e0;
      padding: 8px 15px 8px 35px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' class='bi bi-search' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'%3E%3C/path%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: 12px center;
      background-size: 16px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
    }
    
    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #FF512F;
      box-shadow: 0 2px 15px rgba(240, 152, 25, 0.2);
      outline: none;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 50px;
      padding: 5px 12px;
      margin: 0 3px;
      border: none !important;
      background: #f0f2f5;
      color: #444 !important;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: linear-gradient(135deg, #FF512F 0%, #F09819 100%) !important;
      color: white !important;
      box-shadow: 0 4px 10px rgba(240, 152, 25, 0.2);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: #e0e4e9 !important;
      color: #000 !important;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
      background: linear-gradient(135deg, #e5492a 0%, #d88917 100%) !important;
      color: white !important;
    }
    
    .dataTables_wrapper .dataTables_info {
      color: #6c757d;
      font-size: 0.85rem;
      padding-top: 1rem;
      font-weight: 500;
    }
    
    /* Page Title */
    h1.fw-bold {
      background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      color: transparent;
      font-weight: 700;
      letter-spacing: -0.5px;
      margin-bottom: 0;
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
      background: linear-gradient(135deg, #FF512F 0%, #F09819 100%);
    }
    
    .mobile-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .mobile-card .card-header {
      font-weight: 700;
      border-bottom: 1px solid #f0f2f5;
      padding-bottom: 12px;
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #FF512F;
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
      background-color: rgba(240, 152, 25, 0.05);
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
      color: #FF512F;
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
    
    /* Responsive table styles for mobile */
    @media screen and (max-width: 767px) {
      /* Hide the regular table on mobile */
      #orderTable_wrapper table.dataTable {
        display: none !important;
      }
      
      /* Show mobile cards instead */
      .mobile-card {
        display: block !important;
      }
      
      /* Style for mobile list view */
      .mobile-list-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 15px;
      }
      
      .card {
        padding: 15px !important;
        overflow-x: hidden;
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
    
    /* Loading Spinner */
    .loading-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 200px;
      width: 100%;
    }
    
    .loading-spinner {
      width: 50px;
      height: 50px;
      border: 5px solid rgba(240, 152, 25, 0.2);
      border-radius: 50%;
      border-top-color: #FF512F;
      animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    /* Floating WhatsApp Button */
    .floating-whatsapp {
      position: fixed;
      bottom: 20px;
      right: 20px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
      color: white;
      border-radius: 50%;
      text-align: center;
      font-size: 30px;
      box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
      z-index: 1000;
      display: flex;
      justify-content: center;
      align-items: center;
      transition: all 0.3s;
    }
    
    .floating-whatsapp:hover {
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
    }
    
    .hidden {
      display: none !important;
    }
  </style>
</head>
<body>
  <?php include '../../include/layout/navbar.php'; ?>
  <?php include '../../include/layout/topbar.php'; ?>
  
  <div class="main-content">
    <div class="dashboard-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="fw-bold">Data Order (Bima Gen 3)</h1>
        </div>
        <div id="admin-actions" class="mb-4 hidden">
          <button id="addBtn" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Tambah Data</button>
        </div>
        <div class="card p-4">
          <table id="orderTable" class="display w-100">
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
        <!-- Container untuk tampilan mobile -->
        <div class="mobile-list-container">
          <!-- Mobile cards akan diisi melalui JavaScript -->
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    // Layout.js akan menangani logout function

    // DataTable logic
    console.log('Script loaded');
    const userRole = localStorage.getItem('role') || 'user';  // Ambil role pengguna
    const addBtn = document.getElementById('addBtn'); // Tombol tambah data
    
    // Animasi untuk judul halaman
    document.querySelector('h1.fw-bold').classList.add('animate__animated', 'animate__fadeInDown');
    
    if (userRole === 'admin') {
      // Jika role adalah admin, tampilkan tombol tambah data dan semua kolom
      document.getElementById('admin-actions').classList.remove('hidden');
      document.getElementById('actionHeader').classList.remove('hidden');
      addBtn.style.display = 'inline-block'; // Pastikan tombol tambah data muncul
      // Animasi untuk tombol tambah data
      addBtn.classList.add('animate__animated', 'animate__bounceIn');
    } else {
      // Jika role adalah user, sembunyikan tombol tambah data dan kolom yang tidak diperlukan
      document.getElementById('admin-actions').classList.add('hidden');
      document.getElementById('actionHeader').classList.add('hidden');
      addBtn.style.display = 'none'; // Sembunyikan tombol tambah data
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
        ? '/zikopanel/api/order.php'
      : `/zikopanel/api/order.php?id_user=${localStorage.getItem('user_id')}`;

      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Tampilkan loading indicator yang lebih menarik
      const tableContainer = $('.card');
      if (!document.getElementById('loading-indicator')) {
        const loadingHTML = `
          <div id="loading-indicator" class="loading-container animate__animated animate__fadeIn">
            <div class="loading-spinner"></div>
            <p class="mt-3 text-center">Memuat data...</p>
          </div>
        `;
        tableContainer.prepend(loadingHTML);
      }
      
      // Hapus container list mobile jika sudah ada
      $('.mobile-list-container').empty();
      
      console.log('Fetching data from ' + apiUrl);
      $.ajax({
        url: apiUrl,
        type: 'GET',
        headers: {
          'Authorization': 'Bearer ' + token
        },
        dataType: 'json',
        success: function(data) {
          console.log('API response:', data);
          table.clear();
          
          // Jika data adalah array, gunakan langsung, jika tidak, periksa apakah ada properti 'data'
          const dataArray = Array.isArray(data) ? data : (data.data || []);
          
          // Hapus indikator loading
          const loadingIndicator = document.getElementById('loading-indicator');
          if (loadingIndicator) loadingIndicator.remove();
          
          // Sesuaikan lebar tabel
          table.columns.adjust().draw();
          $('.dataTables_scrollBody').css('overflow-x', 'auto');
          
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
            if (userRole === 'admin') {
              aksi = `<div class="d-flex justify-content-center gap-2">
                <button class='btn-action printBtn' data-id='${row.id}' data-bs-toggle="tooltip" title="Cetak Invoice">
                  <i class='bi bi-printer'></i>
                </button>
                <button class='btn-action paymentBtn' data-id='${row.id}' data-bs-toggle="tooltip" title="Konfirmasi Pembayaran">
                  <i class='bi bi-credit-card'></i>
                </button>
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
                  row.jumlah_toko || '',
                  statusBadge,
                  row.kode || '',
                  expiredBadge,
                  aksi
                ]);
                
                // Buat mobile card untuk admin
                let mobileCard = `
                  <div class="mobile-card animate__animated animate__fadeIn" data-id="${row.id}">
                    <div class="card-header">
                      <span>${row.aplikasi || 'BIMA GEN 3'}</span>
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
                      <button class="btn btn-sm btn-info printBtn" data-id="${row.id}"><i class="bi bi-printer"></i> Cetak Invoice</button>
                      <button class="btn btn-sm btn-success paymentBtn" data-id="${row.id}"><i class="bi bi-credit-card"></i> Konfirmasi</button>
                      <button class="btn btn-sm btn-warning edit-action" data-id="${row.id}"><i class="bi bi-pencil-fill"></i> Edit</button>
                      <button class="btn btn-sm btn-danger delete-action" data-id="${row.id}"><i class="bi bi-trash-fill"></i> Hapus</button>
                    </div>
                  </div>
                `;
                $('.mobile-list-container').append(mobileCard);
              } else {
                // Tampilkan hanya kolom tertentu untuk user
                // Pastikan jumlah kolom sesuai dengan definisi kolom yang terlihat untuk user
                table.row.add([
                  `<span class='badge app-badge' data-bs-toggle="tooltip" title="Aplikasi ${row.aplikasi || ''}">${row.aplikasi || ''}</span>`,
                  row.lisensi || '',
                  row.jumlah_user || '',
                  row.jumlah_toko || '',
                  statusBadge,
                  expiredBadge
                ]);
                
                // Buat mobile card untuk user
                let mobileCard = `
                  <div class="mobile-card animate__animated animate__fadeIn" data-id="${row.id}">
                    <div class="card-header">
                      <span>${row.aplikasi || 'BIMA GEN 3'}</span>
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
                        <span class="label">Jumlah Toko:</span>
                        <span class="value">${row.jumlah_toko || '0'}</span>
                      </div>
                      <div class="item">
                        <span class="label">Expired:</span>
                        <span class="value">${expiredBadge}</span>
                      </div>
                    </div>
                  </div>
                `;
                $('.mobile-list-container').append(mobileCard);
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
            Swal.fire({
              icon: 'error',
              title: 'Sesi Berakhir',
              text: 'Silakan login kembali',
              confirmButtonColor: '#FF512F'
            }).then(() => {
              window.location.href = '/zikopanel/login.php';
            });
          } else {
            console.error('Gagal load data:', textStatus, errorThrown);
            Swal.fire({
              icon: 'error',
              title: 'Gagal Memuat Data',
              text: 'Terjadi kesalahan saat memuat data: ' + textStatus,
              confirmButtonText: 'Coba Lagi',
              confirmButtonColor: '#FF512F'
            }).then((result) => {
              if (result.isConfirmed) {
                fetchData();
              }
            });
          }
        }
      });
    }

    // Event handler untuk tombol edit
    $(document).on('click', '.edit-action', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Tampilkan modal edit dengan data yang sudah ada
      $.ajax({
        url: `/zikopanel/api/order.php?id=${id}`,
        type: 'GET',
        headers: {
          'Authorization': 'Bearer ' + token
        },
        success: function(data) {
          // Isi form dengan data yang ada
          $('#editOrderForm #id').val(data.id);
          $('#editOrderForm #id_user').val(data.id_user);
          $('#editOrderForm #perusahaan').val(data.perusahaan || '-');
          $('#editOrderForm #aplikasi').val(data.aplikasi);
          $('#editOrderForm #lisensi').val(data.lisensi);
          $('#editOrderForm #qty').val(data.qty);
          $('#editOrderForm #setup_price').val(data.setup_price);
          $('#editOrderForm #annual_price').val(data.annual_price);
          $('#editOrderForm #jumlah_user').val(data.jumlah_user);
          $('#editOrderForm #jumlah_toko').val(data.jumlah_toko);
          $('#editOrderForm #status').val(data.status);
          $('#editOrderForm #kode').val(data.kode);
          $('#editOrderForm #expired').val(data.expired);
          
          // Tampilkan modal edit
          $('#editOrderModal').modal('show');
        },
        error: function(xhr, status, error) {
          console.error('Error:', error);
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          
          if (xhr.status === 401) {
            Swal.fire({
              icon: 'error',
              title: 'Sesi Berakhir',
              text: 'Silakan login kembali',
              confirmButtonColor: '#FF512F'
            }).then(() => {
              window.location.href = '/zikopanel/login.php';
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Gagal Memuat Data',
              text: 'Terjadi kesalahan saat memuat data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error),
              confirmButtonColor: '#FF512F'
            });
          }
        },
        complete: function() {
          setLoading(button, false);
        }
      });
    });
    
    $(document).on('click', '.delete-action', function() {
      const button = $(this);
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
          setLoading(button, true);
          
          // Dapatkan token dari localStorage
          const token = localStorage.getItem('token');
          if (!token) {
            setLoading(button, false);
            Swal.fire({
              icon: 'error',
              title: 'Sesi Berakhir',
              text: 'Silakan login kembali',
              confirmButtonColor: '#FF512F'
            }).then(() => {
              window.location.href = '/zikopanel/login.php';
            });
            return;
          }
          
          // Proses hapus data menggunakan metode DELETE
          $.ajax({
            url: '/zikopanel/api/order.php',
            type: 'DELETE',
            contentType: 'application/json',
            data: JSON.stringify({ id: id }),
            headers: {
              'Authorization': 'Bearer ' + token
            },
            success: function(response) {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data berhasil dihapus',
                confirmButtonColor: '#FF512F'
              }).then(() => {
                fetchData(); // Refresh data setelah hapus
                // Pastikan tabel dirender dengan benar setelah data dihapus
                setTimeout(function() {
                  adjustTableWidth();
                }, 1000);
              });
            },
            error: function(xhr, status, error) {
              console.error('Error:', error);
              console.error('Status:', xhr.status);
              console.error('Response:', xhr.responseText);
              
              if (xhr.status === 401) {
                Swal.fire({
                  icon: 'error',
                  title: 'Sesi Berakhir',
                  text: 'Silakan login kembali',
                  confirmButtonColor: '#FF512F'
                }).then(() => {
                  window.location.href = '/zikopanel/login.php';
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal',
                  text: 'Gagal menghapus data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error),
                  confirmButtonColor: '#FF512F'
                });
              }
            },
            complete: function() {
              setLoading(button, false);
            }
          });
        }
      });
    });
    
    // Event handler untuk tombol Cetak Invoice
    $(document).on('click', '.printBtn', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Redirect ke halaman pembayaran dengan parameter action=print
      window.location.href = `../pages/pembayaran.html?id=${id}&action=print&token=${encodeURIComponent(token)}`;
    });
    
    // Event handler untuk tombol Konfirmasi Pembayaran
    $(document).on('click', '.paymentBtn', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Redirect ke halaman pembayaran dengan parameter action=confirm
      window.location.href = `../pages/pembayaran.html?id=${id}&action=confirm&token=${encodeURIComponent(token)}`;
    });
    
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
    
    // Fungsi untuk mengambil data user dan mengisi dropdown
    function fetchUsers() {
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Ambil data user dari API
      $.ajax({
        url: '/zikopanel/api/user.php?all=true',
        type: 'GET',
        headers: {
          'Authorization': 'Bearer ' + token
        },
        success: function(data) {
          // Kosongkan dropdown kecuali option pertama
          $('#addOrderForm #id_user').find('option:not(:first)').remove();
          $('#editOrderForm #id_user').find('option:not(:first)').remove();
          
          // Isi dropdown dengan data user
          if (Array.isArray(data)) {
            data.forEach(user => {
              const option = `<option value="${user.id}" data-perusahaan="${user.perusahaan || '-'}">${user.id} - ${user.nama} (${user.perusahaan || '-'})</option>`;
              $('#addOrderForm #id_user').append(option);
              $('#editOrderForm #id_user').append(option);
            });
          } else if (data.data && Array.isArray(data.data)) {
            data.data.forEach(user => {
              const option = `<option value="${user.id}" data-perusahaan="${user.perusahaan || '-'}">${user.id} - ${user.nama} (${user.perusahaan || '-'})</option>`;
              $('#addOrderForm #id_user').append(option);
              $('#editOrderForm #id_user').append(option);
            });
          }
        },
        error: function(xhr, status, error) {
          console.error('Error fetching users:', error);
          if (xhr.status === 401) {
            Swal.fire({
              icon: 'error',
              title: 'Sesi Berakhir',
              text: 'Silakan login kembali',
              confirmButtonColor: '#FF512F'
            }).then(() => {
              window.location.href = '/zikopanel/login.php';
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Gagal Memuat Data User',
              text: 'Terjadi kesalahan saat memuat data user: ' + (xhr.responseJSON ? xhr.responseJSON.error : error),
              confirmButtonColor: '#FF512F'
            });
          }
        }
      });
    }
    
    // Event handler untuk dropdown id_user
    $(document).on('change', '#addOrderForm #id_user, #editOrderForm #id_user', function() {
      const selectedOption = $(this).find('option:selected');
      const perusahaan = selectedOption.data('perusahaan') || '-';
      
      // Set nilai perusahaan
      $(this).closest('form').find('#perusahaan').val(perusahaan);
    });
    
    $(document).ready(function() {
      try {
        // Panggil fungsi untuk mengambil data user
        fetchUsers();
        
        // Event handler untuk tombol add untuk memastikan dropdown terisi
        $('#addBtn').on('click', function() {
          if ($('#addOrderForm #id_user option').length <= 1) {
            fetchUsers();
          }
        });
        
        // Event handler untuk tombol edit untuk memastikan dropdown terisi
        $(document).on('click', '.edit-action', function() {
          if ($('#editOrderForm #id_user option').length <= 1) {
            fetchUsers();
          }
        });
        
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
          table = $('#orderTable').DataTable({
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
          }
        });
        } else {
          // DataTable untuk user dengan kolom terbatas
          table = $('#orderTable').DataTable({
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
              { title: "Jumlah Toko" },
              { title: "Status" },
              { title: "Expired" }
            ]
          });
          
          // Sembunyikan kolom yang tidak diperlukan untuk user
          $('.admin-only').hide();
        }
        
        console.log('DataTable initialized');
        

        
        // Event handler untuk tombol tambah data
        $('#addBtn').on('click', function() {
          // Reset form
          $('#addOrderForm').trigger('reset');
          // Set default value untuk aplikasi
          $('#addOrderForm #aplikasi').val('BIMA GEN 3');
          // Tampilkan modal tambah data
          $('#addOrderModal').modal('show');
        });
    
    // Tambahkan ikon pencarian ke filter
    $('.dataTables_filter input').before('<i class="bi bi-search search-icon"></i>');
        
        // Tambahkan kelas untuk styling
        $('.dataTables_length select').addClass('form-select form-select-sm');
        $('.dataTables_filter input').addClass('form-control form-control-sm');
        
        fetchData();
        setInterval(fetchData, 30000); // Refresh data setiap 30 detik
      } catch (e) {
        console.error('Error initializing DataTable:', e);
        alert('Error initializing DataTable: ' + e.message);
      }
    });
  </script>
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>
  
  <!-- Modal Tambah Data -->
  <div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addOrderModalLabel">Tambah Data Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addOrderForm">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="id_user" class="form-label">ID User</label>
                <select class="form-select" id="id_user" name="id_user" required>
                  <option value="">Pilih User</option>
                  <!-- Options will be loaded dynamically -->
                </select>
              </div>
              <div class="col-md-6">
                <label for="aplikasi" class="form-label">Aplikasi</label>
                <select class="form-select" id="aplikasi" name="aplikasi" required>
                  <option value="">Pilih Aplikasi</option>
                  <option value="BIMA GEN 3">BIMA GEN 3</option>
                  <option value="ABSENO">ABSENO</option>
                  <option value="WACS">WACS</option>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-12">
                <label for="perusahaan" class="form-label">Perusahaan</label>
                <input type="text" class="form-control" id="perusahaan" name="perusahaan" readonly>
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
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="setup_price" class="form-label">Setup Price</label>
                <input type="number" class="form-control" id="setup_price" name="setup_price" required>
              </div>
              <div class="col-md-6">
                <label for="annual_price" class="form-label">Annual Price</label>
                <input type="number" class="form-control" id="annual_price" name="annual_price" required>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="jumlah_user" class="form-label">Jumlah User</label>
                <input type="number" class="form-control" id="jumlah_user" name="jumlah_user" required>
              </div>
              <div class="col-md-6">
                <label for="jumlah_toko" class="form-label">Jumlah Toko</label>
                <input type="number" class="form-control" id="jumlah_toko" name="jumlah_toko" required>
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
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="saveAddBtn">Simpan</button>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Modal Edit Data -->
  <div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editOrderModalLabel">Edit Data Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editOrderForm">
            <input type="hidden" id="id" name="id">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="id_user" class="form-label">ID User</label>
                <select class="form-select" id="id_user" name="id_user" required>
                  <option value="">Pilih User</option>
                  <!-- Options will be loaded dynamically -->
                </select>
              </div>
              <div class="col-md-6">
                <label for="aplikasi" class="form-label">Aplikasi</label>
                <select class="form-select" id="aplikasi" name="aplikasi" required>
                  <option value="">Pilih Aplikasi</option>
                  <option value="BIMA GEN 3">BIMA GEN 3</option>
                  <option value="ABSENO">ABSENO</option>
                  <option value="WACS">WACS</option>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-12">
                <label for="perusahaan" class="form-label">Perusahaan</label>
                <input type="text" class="form-control" id="perusahaan" name="perusahaan" readonly>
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
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="setup_price" class="form-label">Setup Price</label>
                <input type="number" class="form-control" id="setup_price" name="setup_price" required>
              </div>
              <div class="col-md-6">
                <label for="annual_price" class="form-label">Annual Price</label>
                <input type="number" class="form-control" id="annual_price" name="annual_price" required>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="jumlah_user" class="form-label">Jumlah User</label>
                <input type="number" class="form-control" id="jumlah_user" name="jumlah_user" required>
              </div>
              <div class="col-md-6">
                <label for="jumlah_toko" class="form-label">Jumlah Toko</label>
                <input type="number" class="form-control" id="jumlah_toko" name="jumlah_toko" required>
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
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="saveEditBtn">Simpan</button>
        </div>
      </div>
    </div>
  </div>
  
  <script>
    // Event handler untuk tombol simpan pada modal tambah data
    $('#saveAddBtn').on('click', function() {
      const button = $(this);
      
      // Validasi form
      const form = document.getElementById('addOrderForm');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      
      // Kumpulkan data form
      const formData = {
        id_user: parseInt($('#addOrderForm #id_user').val()) || 0,
        aplikasi: $('#addOrderForm #aplikasi').val().trim(),
        lisensi: $('#addOrderForm #lisensi').val().trim(),
        qty: parseInt($('#addOrderForm #qty').val()) || 0,
        setup_price: parseInt($('#addOrderForm #setup_price').val()) || 0,
        annual_price: parseInt($('#addOrderForm #annual_price').val()) || 0,
        jumlah_user: parseInt($('#addOrderForm #jumlah_user').val()) || 0,
        jumlah_toko: parseInt($('#addOrderForm #jumlah_toko').val()) || 0,
        status: $('#addOrderForm #status').val().trim(),
        kode: $('#addOrderForm #kode').val().trim(),
        expired: $('#addOrderForm #expired').val().trim()
      };
      
      // Validasi required fields
      const requiredFields = ['id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
      const missingFields = [];
      
      requiredFields.forEach(field => {
        if (!formData[field] && formData[field] !== 0) {
          missingFields.push(field);
        }
      });
      
      if (missingFields.length > 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Data Tidak Lengkap',
          text: 'Mohon lengkapi field berikut: ' + missingFields.join(', '),
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      
      // Validasi numeric fields
      if (formData.id_user < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'ID User harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.qty < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Qty harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.setup_price < 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Setup Price tidak boleh negatif',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.annual_price < 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Annual Price tidak boleh negatif',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.jumlah_user < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Jumlah User harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.jumlah_toko < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Jumlah Toko harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Kirim data ke API menggunakan metode POST
      $.ajax({
        url: '/zikopanel/api/order.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        headers: {
          'Authorization': 'Bearer ' + token
        },
        success: function(response) {
          // Tutup modal
          $('#addOrderModal').modal('hide');
          
          // Tampilkan pesan sukses
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data berhasil ditambahkan',
            confirmButtonColor: '#FF512F'
          }).then(() => {
            fetchData(); // Refresh data setelah tambah
            // Pastikan tabel dirender dengan benar setelah data baru ditambahkan
            setTimeout(function() {
              adjustTableWidth();
            }, 1000);
          });
        },
        error: function(xhr, status, error) {
          console.error('Error:', error);
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal menambahkan data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error),
            confirmButtonColor: '#FF512F'
          });
        },
        complete: function() {
          setLoading(button, false);
        }
      });
    });
    
    // Event handler untuk tombol simpan pada modal edit data
    $('#saveEditBtn').on('click', function() {
      const button = $(this);
      
      // Validasi form
      const form = document.getElementById('editOrderForm');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      
      // Kumpulkan data form
      const formData = {
        id: parseInt($('#editOrderForm #id').val()) || 0,
        id_user: parseInt($('#editOrderForm #id_user').val()) || 0,
        aplikasi: $('#editOrderForm #aplikasi').val().trim(),
        lisensi: $('#editOrderForm #lisensi').val().trim(),
        qty: parseInt($('#editOrderForm #qty').val()) || 0,
        setup_price: parseInt($('#editOrderForm #setup_price').val()) || 0,
        annual_price: parseInt($('#editOrderForm #annual_price').val()) || 0,
        jumlah_user: parseInt($('#editOrderForm #jumlah_user').val()) || 0,
        jumlah_toko: parseInt($('#editOrderForm #jumlah_toko').val()) || 0,
        status: $('#editOrderForm #status').val().trim(),
        kode: $('#editOrderForm #kode').val().trim(),
        expired: $('#editOrderForm #expired').val().trim()
      };
      
      // Validasi required fields
      const requiredFields = ['id', 'id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
      const missingFields = [];
      
      requiredFields.forEach(field => {
        if (!formData[field] && formData[field] !== 0) {
          missingFields.push(field);
        }
      });
      
      if (missingFields.length > 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Data Tidak Lengkap',
          text: 'Mohon lengkapi field berikut: ' + missingFields.join(', '),
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      
      // Validasi numeric fields
      if (formData.id < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'ID tidak valid',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.id_user < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'ID User harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.qty < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Qty harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.setup_price < 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Setup Price tidak boleh negatif',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.annual_price < 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Annual Price tidak boleh negatif',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.jumlah_user < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Jumlah User harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      if (formData.jumlah_toko < 1) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Jumlah Toko harus lebih besar dari 0',
          confirmButtonColor: '#FF512F'
        });
        return;
      }
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Kirim data ke API menggunakan metode PUT
      $.ajax({
        url: '/zikopanel/api/order.php',
        type: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        headers: {
          'Authorization': 'Bearer ' + token
        },
        success: function(response) {
          // Tutup modal
          $('#editOrderModal').modal('hide');
          
          // Tampilkan pesan sukses
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Data berhasil diperbarui',
            confirmButtonColor: '#FF512F'
          }).then(() => {
            fetchData(); // Refresh data setelah edit
            // Pastikan tabel dirender dengan benar setelah data diperbarui
            setTimeout(function() {
              adjustTableWidth();
            }, 1000);
          });
        },
        error: function(xhr, status, error) {
          console.error('Error:', error);
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Gagal memperbarui data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error),
            confirmButtonColor: '#FF512F'
          });
        },
        complete: function() {
          setLoading(button, false);
        }
      });
    });
    
    // Event handler untuk tombol pada mobile card
    $(document).on('click', '.mobile-card .printBtn', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Redirect ke halaman pembayaran dengan parameter action=print
      window.location.href = `../pages/pembayaran.html?id=${id}&action=print&token=${encodeURIComponent(token)}`;
    });
    
    $(document).on('click', '.mobile-card .paymentBtn', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Redirect ke halaman pembayaran dengan parameter action=confirm
      window.location.href = `../pages/pembayaran.html?id=${id}&action=confirm&token=${encodeURIComponent(token)}`;
    });
    
    $(document).on('click', '.mobile-card .edit-action', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Trigger click pada tombol edit yang sesuai di tabel
      $(`.edit-action[data-id="${id}"]:not(.mobile-card .edit-action)`).click();
    });
    
    $(document).on('click', '.mobile-card .delete-action', function() {
      const button = $(this);
      const id = $(this).data('id');
      
      setLoading(button, true);
      
      // Dapatkan token dari localStorage
      const token = localStorage.getItem('token');
      if (!token) {
        setLoading(button, false);
        Swal.fire({
          icon: 'error',
          title: 'Sesi Berakhir',
          text: 'Silakan login kembali',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          window.location.href = '/zikopanel/login.php';
        });
        return;
      }
      
      // Trigger click pada tombol hapus yang sesuai di tabel
      $(`.delete-action[data-id="${id}"]:not(.mobile-card .delete-action)`).click();
    });
  </script>
</body>
</html>
