<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Billing Info</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="include/css/layout.css" rel="stylesheet">
  <link href="include/css/style.css" rel="stylesheet">
  <link href="include/css/billing-style.css" rel="stylesheet">
  <link href="include/css/animations.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <style>
    /* Professional Dashboard Styling */
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
    }
    
    .dashboard-container {
      padding: 2rem;
      max-width: 1400px;
      margin: 0 auto;
      transition: all 0.3s ease;
    }
    
    /* Expand dashboard container when sidebar is closed */
    .main-content:not(.sidebar-open) .dashboard-container {
      max-width: none;
      padding-left: 3rem;
      padding-right: 3rem;
    }
    
    .card-modern {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      overflow: hidden;
      transition: all 0.4s ease;
    }
    
    .card-modern:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }
    
    /* Styling untuk tombol icon */
    .btn-icon {
      width: 32px;
      height: 32px;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 4px;
      margin-right: 5px;
      color: #fff;
    }
    
    .edit-btn {
      background-color: #ffc107;
      border-color: #ffc107;
    }
    
    .delete-btn {
      background-color: #dc3545;
      border-color: #dc3545;
    }
    
    .email-btn {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }
    
    .btn-icon i {
      font-size: 14px;
    }
    
    /* DataTable responsive */
    .dataTables_wrapper {
      width: 100%;
      overflow-x: auto;
      transition: all 0.3s ease;
    }
    
    table.dataTable {
      width: 100% !important;
      margin: 0 !important;
      transition: all 0.3s ease;
    }
    
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      transition: all 0.3s ease;
    }
    
    /* Expand DataTable elements when sidebar is closed */
    .main-content:not(.sidebar-open) .dataTables_wrapper {
      width: 100%;
      max-width: none;
    }
    
    .main-content:not(.sidebar-open) table.dataTable {
      width: 100% !important;
      min-width: 100%;
    }
    
    .main-content:not(.sidebar-open) .table-responsive {
      width: 100%;
      max-width: none;
    }
    
    .main-content:not(.sidebar-open) .card-modern {
      width: 100%;
      max-width: none;
    }
    
    /* Styling AdminLTE-like */
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: rgba(0, 0, 0, 0.02);
    }
    
    .table-hover tbody tr:hover {
      background-color: rgba(0, 0, 0, 0.075);
    }
    
    table.dataTable thead th {
      position: relative;
      background-image: none !important;
      padding-right: 18px;
    }
    
    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_desc:after {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      display: block;
      font-family: 'bootstrap-icons';
    }
    
    table.dataTable thead .sorting:after {
      content: "\F143";
      opacity: 0.2;
    }
    
    table.dataTable thead .sorting_asc:after {
      content: "\F12C";
    }
    
    table.dataTable thead .sorting_desc:after {
      content: "\F124";
    }
    
    /* DataTable Search Input Styling */
    .dataTables_wrapper .dataTables_filter input {
      padding: 10px 15px;
      border-radius: 50px;
      border: 1px solid rgba(0,0,0,0.1);
      background-color: #f8f9fa;
      font-size: 0.9rem;
      font-weight: 500;
      color: #333;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      transition: all 0.3s;
      width: 250px;
      padding-left: 40px;
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="%236c757d" class="bi bi-search" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>');
      background-repeat: no-repeat;
      background-position: 15px center;
    }
    
    .dataTables_wrapper .dataTables_filter input:focus {
      outline: none;
      border-color: #6a11cb;
      box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.1);
    }
    
    /* Table Header Text Color */
    table.dataTable thead th {
      color: #000000 !important;
    }
    
    /* Table Alignment - Header and Body */
    table.dataTable {
      table-layout: fixed !important;
      width: 100% !important;
    }
    
    table.dataTable thead th,
    table.dataTable tbody td {
      text-align: left !important;
      vertical-align: middle !important;
      padding: 12px 8px !important;
      word-wrap: break-word !important;
      overflow-wrap: break-word !important;
    }
    
    /* Ensure consistent column widths with no field truncation */
    table.dataTable th:nth-child(1),
    table.dataTable td:nth-child(1) { width: 60px !important; min-width: 60px !important; }
    table.dataTable th:nth-child(2),
    table.dataTable td:nth-child(2) { width: 150px !important; min-width: 150px !important; }
    table.dataTable th:nth-child(3),
    table.dataTable td:nth-child(3) { width: 200px !important; min-width: 200px !important; }
    table.dataTable th:nth-child(4),
    table.dataTable td:nth-child(4) { width: 100px !important; min-width: 100px !important; }
    table.dataTable th:nth-child(5),
    table.dataTable td:nth-child(5) { width: 80px !important; min-width: 80px !important; }
    table.dataTable th:nth-child(6),
    table.dataTable td:nth-child(6) { width: 60px !important; min-width: 60px !important; }
    table.dataTable th:nth-child(7),
    table.dataTable td:nth-child(7) { width: 120px !important; min-width: 120px !important; }
    table.dataTable th:nth-child(8),
    table.dataTable td:nth-child(8) { width: 100px !important; min-width: 100px !important; }
    table.dataTable th:nth-child(9),
    table.dataTable td:nth-child(9) { width: 100px !important; min-width: 100px !important; }
    table.dataTable th:nth-child(10),
    table.dataTable td:nth-child(10) { width: 100px !important; min-width: 100px !important; }
    table.dataTable th:nth-child(11),
    table.dataTable td:nth-child(11) { width: 120px !important; min-width: 120px !important; }
    table.dataTable th:nth-child(12),
    table.dataTable td:nth-child(12) { width: 100px !important; min-width: 100px !important; }
    table.dataTable th:nth-child(13),
    table.dataTable td:nth-child(13) { width: 100px !important; min-width: 100px !important; }
    table.dataTable th:nth-child(14),
    table.dataTable td:nth-child(14) { width: 120px !important; min-width: 120px !important; }
    
    /* Prevent text truncation */
    table.dataTable th,
    table.dataTable td {
      white-space: nowrap !important;
      overflow: visible !important;
      text-overflow: clip !important;
    }
    
    /* Ensure table container can scroll horizontally */
    .table-responsive {
      overflow-x: auto !important;
      width: 100% !important;
    }
    
    /* Set minimum table width to prevent cramping */
    table.dataTable {
      min-width: 1440px !important;
    }

    /* Billing Header Styling */
    .billing-header {
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
      padding: 20px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(79, 70, 229, 0.3);
      margin: -10px -10px 20px -10px;
    }
    
    .billing-title {
      color: white !important;
      font-weight: 700 !important;
      font-size: 1.8rem !important;
      margin: 0 !important;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
      letter-spacing: 0.5px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .dashboard-container {
        padding: 1rem;
      }
      
      .billing-header {
        padding: 15px 20px;
        margin: -5px -5px 15px -5px;
      }
      
      .billing-title {
        font-size: 1.4rem !important;
      }
    }
  </style>
</head>
<body>
  <?php include 'include/layout/navbar.php'; ?>
  <?php include 'include/layout/topbar.php'; ?>
  
  <div class="main-content">
    <div class="dashboard-container">
        <div class="billing-header mb-4">
          <h2 class="billing-title animate__animated animate__fadeInDown">Billing Info / Daftar Semua Pesanan</h2>
        </div>
        <div class="card card-modern p-4 animate__animated animate__fadeIn">
          <div id="billingTable" class="desktop-view">Memuat data...</div>
          <div id="mobileBillingCards" class="mobile-view">Memuat data...</div>
        </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="include/js/layout.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Load billing data when page loads
    document.addEventListener('DOMContentLoaded', function() {
      loadBillingInfo();
    });
    
    // Utility function untuk menentukan API endpoint
    function getApiEndpoint(aplikasi) {
      if (aplikasi === 'ABSENO') {
        return 'api/abseno.php';
      } else if (aplikasi === 'BIMA Cloud' || aplikasi === 'BIMA GEN 3') {
        return 'api/order.php';
      } else if (aplikasi === 'WACS') {
        return 'api/wacs.php';
      }
      return '';
    }
    
    // Logout function
    function logout() {
      localStorage.removeItem('token');
      localStorage.removeItem('user_id');
      localStorage.removeItem('nama');
      localStorage.removeItem('role');
      window.location.href = 'login.php';
    }
    
    // Billing info logic
    async function loadBillingInfo() {
      const id_user = localStorage.getItem('user_id');
      const role = localStorage.getItem('role');
      
      // Tampilkan loading indicator
      Swal.fire({
        title: 'Memuat Data',
        text: 'Mohon tunggu sebentar...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
      
      try {
        let absenoData = [];
        let orderData = [];
        let wacsData = [];
        let userData = [];
        
        // Dapatkan token dari localStorage
        const token = localStorage.getItem('token');
        if (!token) {
          throw new Error('Token tidak ditemukan. Silakan login kembali.');
        }
        
        // Buat header dengan token
        const headers = {
          'Authorization': 'Bearer ' + token
        };
        
        // Jika role adalah admin, ambil semua data tanpa filter id_user
        if (role === 'admin') {
          const [absenoRes, orderRes, wacsRes, userRes] = await Promise.all([
            fetch(`api/abseno.php`, { headers }),
            fetch(`api/order.php`, { headers }),
            fetch(`api/wacs.php`, { headers }),
            fetch(`api/user.php?all=true`, { headers })
          ]);
          
          // Check if responses are ok
          if (!absenoRes.ok || !orderRes.ok || !wacsRes.ok || !userRes.ok) {
            throw new Error('Gagal mengambil data dari server');
          }
          
          [absenoData, orderData, wacsData, userData] = await Promise.all([
            absenoRes.json(),
            orderRes.json(),
            wacsRes.json(),
            userRes.json()
          ]);
        } else {
          // Jika bukan admin, hanya ambil data milik user tersebut
          const [absenoRes, orderRes, wacsRes, userRes] = await Promise.all([
            fetch(`api/abseno.php?id_user=${id_user}`, { headers }),
            fetch(`api/order.php?id_user=${id_user}`, { headers }),
            fetch(`api/wacs.php?id_user=${id_user}`, { headers }),
            fetch(`api/user.php?id=${id_user}`, { headers })
          ]);
          
          // Check if responses are ok
          if (!absenoRes.ok || !orderRes.ok || !wacsRes.ok || !userRes.ok) {
            throw new Error('Gagal mengambil data dari server');
          }
          
          [absenoData, orderData, wacsData, userData] = await Promise.all([
            absenoRes.json(),
            orderRes.json(),
            wacsRes.json(),
            userRes.json()
          ]);
          
          // Jika userData bukan array, konversi ke array untuk konsistensi
          if (!Array.isArray(userData)) {
            userData = [userData];
          }
        }
        
        console.log('Data loaded:', { absenoData, orderData, wacsData, userData });
        
        // Pastikan data dalam format array
        absenoData = Array.isArray(absenoData) ? absenoData : [];
        orderData = Array.isArray(orderData) ? orderData : [];
        wacsData = Array.isArray(wacsData) ? wacsData : [];
        userData = Array.isArray(userData) ? userData : [];
        
        // Tutup loading indicator
        Swal.close();
        
        // Buat mapping user untuk mendapatkan informasi perusahaan dan email
        const userMap = {};
        if (Array.isArray(userData)) {
          userData.forEach(user => {
            // Pastikan user.id ada dan valid
            if (user && user.id) {
              userMap[user.id] = {
                nama: user.nama || '',
                email: user.email || '',
                perusahaan: user.perusahaan || ''
              };
            }
          });
        }
        
        // Gabungkan dan normalisasi data
        const pesanan = [];
        
        // Abseno
        if (Array.isArray(absenoData)) {
          absenoData.forEach(p => {
            const user = p.id_user ? userMap[p.id_user] || {} : {};
            pesanan.push({
              id: p.id,
              id_user: p.id_user,
              kode: p.kode,
              aplikasi: 'ABSENO',
              lisensi: p.lisensi || 'Silver',
              perusahaan: user.perusahaan || '-',
              email: user.email || '-',
              jumlah_user: Number(p.jumlah_user) || 0,
              jumlah_toko: Number(p.jumlah_toko) || 0,
              jumlah_wa: '-',
              qty: Number(p.qty) || 1,
              status: p.status || 'pending',
              expired: p.expired || '-',
              setup_price: Number(p.setup_price) || 0,
              annual_price: Number(p.annual_price) || 0,
              total_price: (Number(p.setup_price) + Number(p.annual_price)) * Number(p.qty)
            });
          });
        }
        
        // Order (BIMA GEN 3)
        if (Array.isArray(orderData)) {
          orderData.forEach(p => {
            const user = p.id_user ? userMap[p.id_user] || {} : {};
            pesanan.push({
              id: p.id,
              id_user: p.id_user,
              kode: p.kode,
              aplikasi: 'BIMA Cloud',
              lisensi: p.lisensi || 'Silver',
              perusahaan: user.perusahaan || '-',
              email: user.email || '-',
              jumlah_user: Number(p.jumlah_user) || 0,
              jumlah_toko: Number(p.jumlah_toko) || 0,
              jumlah_wa: '-',
              qty: Number(p.qty) || 1,
              status: p.status || 'pending',
              expired: p.expired || '-',
              setup_price: Number(p.setup_price) || 0,
              annual_price: Number(p.annual_price) || 0,
              total_price: (Number(p.setup_price) + Number(p.annual_price)) * Number(p.qty)
            });
          });
        }
        
        // WACS
        if (Array.isArray(wacsData)) {
          wacsData.forEach(p => {
            const user = p.id_user ? userMap[p.id_user] || {} : {};
            pesanan.push({
              id: p.id,
              id_user: p.id_user,
              kode: p.kode,
              aplikasi: 'WACS',
              lisensi: p.lisensi || 'Silver',
              perusahaan: user.perusahaan || '-',
              email: user.email || '-',
              jumlah_user: Number(p.jumlah_user) || 0,
              jumlah_toko: '-',
              jumlah_wa: Number(p.jumlah_koneksiwa) || 0,
              qty: Number(p.qty) || 1,
              status: p.status || 'pending',
              expired: p.expired || '-',
              setup_price: Number(p.setup_price) || 0,
              annual_price: Number(p.annual_price) || 0,
              total_price: (Number(p.setup_price) * Number(p.jumlah_koneksiwa) + Number(p.annual_price) * Number(p.jumlah_user))
            });
          });
        }
        
        // Sort by expired desc
        pesanan.sort((a, b) => (b.expired > a.expired ? 1 : -1));
        
        // Format currency function
        const formatCurrency = (value) => {
          if (!value) return 'Rp 0';
          return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
          }).format(value);
        };
        
        console.log('Total pesanan:', pesanan.length);
        
        // Render data
        if (pesanan.length === 0) {
          document.getElementById('billingTable').innerHTML = '<div class="alert alert-info">Belum ada pesanan.</div>';
          document.getElementById('mobileBillingCards').innerHTML = '<div class="alert alert-info">Belum ada pesanan.</div>';
          return;
        }
        
        // Render desktop table view
        let tableHtml = `<div class="table-responsive"><table id="billingDataTable" class="table table-striped table-hover"><thead><tr><th>ID</th><th>Perusahaan</th><th>Email</th><th>Aplikasi</th><th>Lisensi</th><th>Qty</th><th>Total Price</th><th>Jumlah User</th><th>Jumlah Toko</th><th>Jumlah WA</th><th>Status</th><th>Kode</th><th>Expired</th><th>Action</th></tr></thead><tbody>`;
        
        // Render mobile card view
        let mobileHtml = '';
        
        pesanan.forEach((p, index) => {
          // Cek apakah tanggal expired sudah lewat
          const today = new Date();
          const expiredDate = new Date(p.expired);
          const diffTime = expiredDate - today;
          const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
          
          const isExpired = expiredDate < today;
          const expiredClass = isExpired ? 'text-danger fw-bold' : '';
          const expiredText = isExpired ? `${p.expired} (Expired)` : p.expired;
          
          // Status badge
          let statusBadge = '';
          if (p.status.toLowerCase() === 'aktif') {
            statusBadge = `<span class='status-badge status-active'>${p.status}</span>`;
          } else {
            statusBadge = `<span class='status-badge status-inactive'>${p.status}</span>`;
          }
          
          // Expired badge class
          let expiredBadgeClass = '';
          if (isExpired) {
            expiredBadgeClass = 'expired';
          } else if (diffDays <= 30) {
            expiredBadgeClass = 'warning';
          } else {
            expiredBadgeClass = 'good';
          }
          
          // App badge class
          let appBadgeClass = '';
          let appIcon = '';
          
          if (p.aplikasi === 'ABSENO') {
            appBadgeClass = 'abseno';
            appIcon = '<i class="bi bi-calendar-check"></i>';
          } else if (p.aplikasi === 'BIMA GEN 3') {
            appBadgeClass = 'bima';
            appIcon = '<i class="bi bi-shop"></i>';
          } else if (p.aplikasi === 'WACS') {
            appBadgeClass = 'wacs';
            appIcon = '<i class="bi bi-whatsapp"></i>';
          }
          
          // Tombol perpanjangan hanya muncul jika aplikasi BIMA GEN 3
          const renewButton = p.aplikasi === 'BIMA GEN 3' ? 
            `<button class="btn btn-sm btn-primary renew-btn" data-id="${p.id}" data-lisensi="${p.lisensi}" data-annual="${p.annual_price}">Perpanjang</button>` : 
            '-';
          
          // Add to desktop table
          tableHtml += `<tr>
            <td>${p.id || '-'}</td>
            <td>${p.perusahaan || '-'}</td>
            <td>${p.email || '-'}</td>
            <td><span class="app-badge ${appBadgeClass}">${p.aplikasi}</span></td>
            <td>${p.lisensi ? p.lisensi.toUpperCase() : '-'}</td>
            <td>${p.qty}</td>
            <td>${formatCurrency(p.total_price)}</td>
            <td>${p.jumlah_user}</td>
            <td>${p.jumlah_toko}</td>
            <td>${p.jumlah_wa}</td>
            <td>${statusBadge}</td>
            <td>${p.kode || '-'}</td>
            <td class="${expiredClass}">${expiredText}</td>
            <td>
              ${role === 'admin' ? `
                <div class="btn-group">
                  <button class="btn btn-sm btn-icon edit-btn" data-id="${p.id}" data-aplikasi="${p.aplikasi}" title="Edit"><i class="bi bi-pencil"></i></button>
                  <button class="btn btn-sm btn-icon delete-btn" data-id="${p.id}" data-aplikasi="${p.aplikasi}" title="Delete"><i class="bi bi-trash"></i></button>
                  <button class="btn btn-sm btn-icon email-btn" data-id="${p.id}" data-aplikasi="${p.aplikasi}" data-email="${p.email}" title="Email"><i class="bi bi-envelope"></i></button>
                </div>
              ` : ''}
            </td>
          </tr>`;
          
          // Add to mobile cards with animation delay
          mobileHtml += `
            <div class="billing-card animate__animated animate__fadeInUp animate__delay-${index}s" data-id="${p.id || ''}">
              <div class="card-header">
                <div class="app-name">
                  <div class="app-icon">${appIcon}</div>
                  ${p.aplikasi}
                </div>
                ${statusBadge}
              </div>
              <div class="card-body">
                <div class="info-row">
                  <div class="info-label">ID</div>
                  <div class="info-value">${p.id || '-'}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Perusahaan</div>
                  <div class="info-value">${p.perusahaan || '-'}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Email</div>
                  <div class="info-value">${p.email || '-'}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Paket</div>
                  <div class="info-value">${p.lisensi ? p.lisensi.toUpperCase() : '-'}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Qty</div>
                  <div class="info-value">${p.qty}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Total Price</div>
                  <div class="info-value">${formatCurrency(p.total_price)}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Jumlah User</div>
                  <div class="info-value">${p.jumlah_user}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Jumlah Toko</div>
                  <div class="info-value">${p.jumlah_toko}</div>
                </div>
                ${p.jumlah_wa !== '-' ? `
                <div class="info-row">
                  <div class="info-label">Jumlah WA</div>
                  <div class="info-value">${p.jumlah_wa}</div>
                </div>` : ''}
                <div class="info-row">
                  <div class="info-label">Kode</div>
                  <div class="info-value">${p.kode || '-'}</div>
                </div>
                <div class="info-row">
                  <div class="info-label">Expired</div>
                  <div class="info-value expired-date ${expiredBadgeClass}">${expiredText}</div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                ${role === 'admin' ? `
                  <button class="btn btn-sm btn-warning edit-btn" data-id="${p.id}" data-aplikasi="${p.aplikasi}"><i class="bi bi-pencil"></i> Edit</button>
                  <button class="btn btn-sm btn-danger delete-btn" data-id="${p.id}" data-aplikasi="${p.aplikasi}"><i class="bi bi-trash"></i> Delete</button>
                  <button class="btn btn-sm btn-primary email-btn" data-id="${p.id}" data-aplikasi="${p.aplikasi}" data-email="${p.email}"><i class="bi bi-envelope"></i> Email</button>
                ` : ''}
              </div>
            </div>
          `;
        });
        
        tableHtml += '</tbody></table></div>';
        
        // Update DOM
        document.getElementById('billingTable').innerHTML = tableHtml;
        document.getElementById('mobileBillingCards').innerHTML = mobileHtml;
        
        console.log('DOM updated, table HTML length:', tableHtml.length);
        console.log('Table element exists:', document.getElementById('billingDataTable') !== null);
        
        // Inisialisasi DataTable setelah render
        setTimeout(() => {
          try {
            // Hapus DataTable yang sudah ada jika ada
            if ($.fn.DataTable.isDataTable('#billingDataTable')) {
              $('#billingDataTable').DataTable().destroy();
            }
            
            // Inisialisasi DataTable baru
            const table = $('#billingDataTable').DataTable({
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
              responsive: true,
              scrollX: true,
              autoWidth: false,
              dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
              lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
              order: [[0, 'desc']] // Sort by ID descending
            });
            
            console.log('DataTable initialized successfully');
            
          } catch (error) {
            console.error('Error initializing DataTable:', error);
            Swal.fire({
              icon: 'error',
              title: 'Gagal Memuat Data',
              text: 'Terjadi kesalahan saat memuat DataTable: ' + error.message,
              confirmButtonColor: '#FF512F'
            });
          }
        }, 100);
        
        // Event listener untuk tombol perpanjangan (desktop & mobile)
        $(document).off('click', '.renew-btn').on('click', '.renew-btn', function() {
          const id = $(this).data('id');
          const lisensi = $(this).data('lisensi');
          const annual_price = $(this).data('annual');
          
          // Tampilkan modal konfirmasi dengan SweetAlert2
          Swal.fire({
            title: 'Perpanjang Langganan',
            html: `Anda akan memperpanjang langganan paket <strong>${lisensi.toUpperCase()}</strong> dengan biaya tahunan <strong>${formatCurrency(annual_price)}</strong>.<br><br>Lanjutkan?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#FF512F',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Perpanjang',
            cancelButtonText: 'Batal'
          }).then((result) => {
            if (result.isConfirmed) {
              renewSubscription(id, annual_price);
            }
          });
        });
        
        // Periksa langganan yang akan berakhir
        checkExpiringSubscriptions(pesanan);
        
      } catch (error) {
        console.error('Error loading billing info:', error);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Memuat Data',
          text: 'Terjadi kesalahan saat memuat data billing: ' + error.message,
          confirmButtonColor: '#FF512F'
        });
      }
    }
    
    // Fungsi untuk memperpanjang langganan
    async function renewSubscription(id, annual_price) {
      try {
        const id_user = localStorage.getItem('user_id');
        if (!id_user) {
          Swal.fire({
            icon: 'warning',
            title: 'Sesi Berakhir',
            text: 'Sesi login Anda telah berakhir. Silakan login kembali.',
            confirmButtonColor: '#FF512F'
          }).then(() => {
            window.location.href = 'login.php';
          });
          return;
        }
        
        // Tampilkan loading
        Swal.fire({
          title: 'Memproses',
          text: 'Sedang memproses perpanjangan...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
        
        // Ambil data order yang akan diperpanjang
        const response = await fetch(`api/order.php?id=${id}`);
        const orderData = await response.json();
        
        if (!orderData || orderData.error) {
          throw new Error(orderData.error || 'Data order tidak ditemukan');
        }
        
        // Hitung tanggal expired baru (1 tahun dari sekarang)
        const now = new Date();
        const expiredDate = new Date(now.getFullYear() + 1, now.getMonth(), now.getDate());
        const expired = expiredDate.toISOString().slice(0, 10);
        
        // Buat kode pembayaran baru
        const kode = 'RNW' + Date.now();
        
        // Siapkan data pembayaran
        const pembayaran = {
          bank: 'BCA',
          norek: '1500706691',
          an: 'Rakhmat Ferdiansyah',
          total: annual_price.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 })
        };
        
        // Simpan data pembayaran ke localStorage
        localStorage.setItem('pembayaran', JSON.stringify(pembayaran));
        localStorage.setItem('renewal_order_id', id);
        
        // Tutup loading
        Swal.close();
        
        // Redirect ke halaman pembayaran
        window.location.href = 'pembayaran.php?renewal=true';
        
      } catch (error) {
        console.error('Error renewing subscription:', error);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Memperpanjang',
          text: 'Gagal memperpanjang langganan: ' + error.message,
          confirmButtonColor: '#FF512F'
        });
      }
    }
    
    // Fungsi untuk memeriksa langganan yang akan berakhir
    function checkExpiringSubscriptions(pesanan) {
      const today = new Date();
      let hasWarning = false;
      
      // Periksa semua pesanan
      pesanan.forEach(p => {
        if (p.aplikasi === 'BIMA GEN 3' && p.status === 'Aktif') {
          const expiredDate = new Date(p.expired);
          const diffTime = expiredDate - today;
          const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
          
          // Jika kurang dari 30 hari sebelum expired, tampilkan notifikasi
          if (diffDays > 0 && diffDays <= 30 && !hasWarning) {
            hasWarning = true;
            const notification = `
              <div class="alert alert-warning alert-dismissible fade show mt-3 animate__animated animate__fadeIn">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Perhatian!</strong> Langganan ${p.aplikasi} paket ${p.lisensi.toUpperCase()} akan berakhir dalam ${diffDays} hari.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            `;
            $('#billingTable').before(notification);
            $('#mobileBillingCards').before(notification);
          }
        }
      });
    }
    
    // Fungsi untuk mengedit data billing
    async function editBilling(id, aplikasi) {
      try {
        // Tentukan endpoint API berdasarkan jenis aplikasi
        const apiEndpoint = getApiEndpoint(aplikasi);
        
        // Dapatkan token dari localStorage
        const token = localStorage.getItem('token');
        if (!token) {
          Swal.fire({
            icon: 'error',
            title: 'Sesi Berakhir',
            text: 'Silakan login kembali',
            confirmButtonColor: '#FF512F'
          }).then(() => {
            window.location.href = 'login.php';
          });
          return;
        }
        
        // Tampilkan loading
        Swal.fire({
          title: 'Memuat Data',
          text: 'Mohon tunggu...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
        
        // Ambil data yang akan diedit
        const response = await fetch(`${apiEndpoint}?id=${id}`, {
          headers: {
            'Authorization': 'Bearer ' + token
          }
        });
        
        const data = await response.json();
        
        if (data.error) {
          throw new Error(data.error);
        }
        
        // Isi form dengan data yang diperoleh
        document.getElementById('id').value = data.id;
        document.getElementById('id_user').value = data.id_user;
        document.getElementById('aplikasi').value = data.aplikasi;
        document.getElementById('lisensi').value = data.lisensi;
        document.getElementById('qty').value = data.qty;
        document.getElementById('setup_price').value = data.setup_price;
        document.getElementById('annual_price').value = data.annual_price;
        document.getElementById('jumlah_user').value = data.jumlah_user;
        document.getElementById('jumlah_toko').value = data.jumlah_toko;
        document.getElementById('status').value = data.status;
        document.getElementById('kode').value = data.kode;
        
        // Format tanggal expired untuk input date
        if (data.expired) {
          const expiredDate = new Date(data.expired);
          const year = expiredDate.getFullYear();
          const month = String(expiredDate.getMonth() + 1).padStart(2, '0');
          const day = String(expiredDate.getDate()).padStart(2, '0');
          document.getElementById('expired').value = `${year}-${month}-${day}`;
        }
        
        // Tutup loading dan tampilkan modal
        Swal.close();
        const editModal = new bootstrap.Modal(document.getElementById('editOrderModal'));
        editModal.show();
        
        // Setup event listener untuk tombol simpan
        document.getElementById('saveEditBtn').onclick = function() {
          saveEditedData(apiEndpoint, token);
        };
      } catch (error) {
        console.error('Error editing billing:', error);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Mengedit',
          text: 'Terjadi kesalahan saat mengedit data: ' + error.message,
          confirmButtonColor: '#FF512F'
        });
      }
    }
    
    // Fungsi untuk menyimpan data yang telah diedit
    async function saveEditedData(apiEndpoint, token) {
      try {
        // Validasi form
        const form = document.getElementById('editOrderForm');
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }
        
        // Ambil data dari form
        const id = document.getElementById('id').value;
        const formData = {
          id: id,
          id_user: document.getElementById('id_user').value,
          aplikasi: document.getElementById('aplikasi').value,
          lisensi: document.getElementById('lisensi').value,
          qty: document.getElementById('qty').value,
          setup_price: document.getElementById('setup_price').value,
          annual_price: document.getElementById('annual_price').value,
          jumlah_user: document.getElementById('jumlah_user').value,
          jumlah_toko: document.getElementById('jumlah_toko').value,
          status: document.getElementById('status').value,
          kode: document.getElementById('kode').value,
          expired: document.getElementById('expired').value
        };
        
        // Tampilkan loading
        Swal.fire({
          title: 'Menyimpan Data',
          text: 'Mohon tunggu...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
        
        // Kirim data ke server
        const response = await fetch(apiEndpoint, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.error) {
          throw new Error(result.error);
        }
        
        // Tutup modal
        const editModal = bootstrap.Modal.getInstance(document.getElementById('editOrderModal'));
        editModal.hide();
        
        // Tampilkan pesan sukses
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: 'Data berhasil diperbarui',
          confirmButtonColor: '#FF512F'
        }).then(() => {
          // Refresh halaman untuk menampilkan data terbaru
          loadBillingInfo();
        });
      } catch (error) {
        console.error('Error saving edited data:', error);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Menyimpan',
          text: 'Terjadi kesalahan saat menyimpan data: ' + error.message,
          confirmButtonColor: '#FF512F'
        });
      }
    }
    
    // Fungsi untuk menghapus data billing
    async function deleteBilling(id, aplikasi) {
      try {
        // Konfirmasi penghapusan
        const result = await Swal.fire({
          title: 'Konfirmasi Hapus',
          html: `Anda yakin ingin menghapus data <strong>${aplikasi}</strong> ini?<br><br>Tindakan ini tidak dapat dibatalkan.`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#dc3545',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Hapus',
          cancelButtonText: 'Batal'
        });
        
        if (result.isConfirmed) {
          // Tentukan endpoint API berdasarkan jenis aplikasi
          const apiEndpoint = getApiEndpoint(aplikasi);
          
          // Dapatkan token dari localStorage
          const token = localStorage.getItem('token');
          if (!token) {
            throw new Error('Token tidak ditemukan. Silakan login kembali.');
          }
          
          // Kirim request DELETE ke API
          const response = await fetch(apiEndpoint, {
            method: 'DELETE',
            headers: {
              'Content-Type': 'application/json',
              'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({ id: id })
          });
          
          const data = await response.json();
          
          if (data.success || !data.error) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil Dihapus',
              text: 'Data berhasil dihapus',
              confirmButtonColor: '#FF512F'
            }).then(() => {
              // Reload data setelah penghapusan
              loadBillingInfo();
            });
          } else {
            throw new Error(data.error || 'Gagal menghapus data');
          }
        }
      } catch (error) {
        console.error('Error deleting billing:', error);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Menghapus',
          text: 'Terjadi kesalahan saat menghapus data: ' + error.message,
          confirmButtonColor: '#FF512F'
        });
      }
    }
    
    // Fungsi untuk mengirim email invoice
    async function sendEmailInvoice(id, aplikasi, email) {
      try {
        // Tampilkan loading
        Swal.fire({
          title: 'Mengirim Email',
          text: 'Sedang mengirim invoice ke ' + email,
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
        
        // Simulasi pengiriman email (ganti dengan implementasi sebenarnya)
        // Di sini Anda bisa menambahkan kode untuk mengirim email melalui API
        
        // Tutup loading setelah 2 detik (simulasi)
        setTimeout(() => {
          Swal.fire({
            icon: 'success',
            title: 'Email Terkirim',
            text: `Invoice untuk ${aplikasi} berhasil dikirim ke ${email}`,
            confirmButtonColor: '#FF512F'
          });
        }, 2000);
      } catch (error) {
        console.error('Error sending email:', error);
        Swal.fire({
          icon: 'error',
          title: 'Gagal Mengirim Email',
          text: 'Terjadi kesalahan saat mengirim email: ' + error.message,
          confirmButtonColor: '#FF512F'
        });
      }
    }
    
    // Load data when page loads
    $(document).ready(function() {
      
      // Event delegation untuk tombol edit, delete, dan email
      $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        const aplikasi = $(this).data('aplikasi') || $(this).closest('tr').find('td:nth-child(4)').text().trim() || $(this).closest('.billing-card').find('.app-name').text().trim();
        editBilling(id, aplikasi);
      });
      
      $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        const aplikasi = $(this).data('aplikasi') || $(this).closest('tr').find('td:nth-child(4)').text().trim() || $(this).closest('.billing-card').find('.app-name').text().trim();
        deleteBilling(id, aplikasi);
      });
      
      $(document).on('click', '.email-btn', function() {
        const id = $(this).data('id');
        const aplikasi = $(this).data('aplikasi') || $(this).closest('tr').find('td:nth-child(4)').text().trim() || $(this).closest('.billing-card').find('.app-name').text().trim();
        const email = $(this).data('email') || $(this).closest('tr').find('td:nth-child(3)').text().trim() || $(this).closest('.billing-card').find('.info-row:nth-child(3) .info-value').text().trim();
        sendEmailInvoice(id, aplikasi, email);
      });
    });
  </script>
  
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="bi bi-whatsapp"></i>
  </a>
  
  <!-- Modal Edit Data Order -->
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
                <input type="number" class="form-control" id="id_user" name="id_user" required>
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
  
    </div>
  </div>
</body>
</html>