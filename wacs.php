<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WACS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <link rel="stylesheet" href="include/css/layout.css">
<link rel="stylesheet" href="include/css/style.css">
  <link rel="stylesheet" href="include/css/floating-whatsapp.css">
  <style>
    /* Professional Dashboard Styling - Consistent with dashboard.php */
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
    }
    
    .dashboard-container {
      padding: 2rem;
      max-width: 1400px;
      margin: 0 auto;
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
    
    .form-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 2rem;
      color: white;
      border-radius: 20px 20px 0 0;
    }
    
    .form-body {
      padding: 2rem;
    }
    
    .dashboard-header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      text-align: center;
    }
    
    .dashboard-header h1 {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      font-size: 2.5rem;
      font-weight: 700;
      margin: 0;
    }
    
    .form-control, .form-select {
      border-radius: 12px;
      padding: 12px 15px;
      border: 2px solid #e9ecef;
      font-size: 1rem;
      transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: #4f8cff;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }
    
    .form-label {
      font-weight: 600;
      margin-bottom: 8px;
      color: #343a40;
    }
    
    .btn-primary {
      border-radius: 12px;
      padding: 12px 20px;
      font-weight: 600;
      letter-spacing: 0.5px;
      background: linear-gradient(135deg, #0d6efd 0%, #4f8cff 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(13, 110, 253, 0.2);
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
      background: linear-gradient(135deg, #0056b3 0%, #3a7dff 100%);
    }
    
    .total-section {
      background-color: #f8f9fa;
      border-radius: 16px;
      padding: 20px;
      margin-top: 20px;
    }
    
    .total-label {
      font-weight: 600;
      font-size: 1.1rem;
      color: #343a40;
    }
    
    .total-amount {
      font-weight: 700;
      font-size: 1.8rem;
      color: #0d6efd;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      .dashboard-container {
        padding: 1rem;
      }
      
      .dashboard-header {
        padding: 1.5rem;
      }
      
      .dashboard-header h1 {
        font-size: 2rem;
      }
      
      .card-modern {
        margin: 0 1rem;
      }
      
      .form-header {
        padding: 1.5rem;
      }
      
      .form-body {
        padding: 1.5rem;
      }
    }
    
    /* Mobile Card Styling */
    .mobile-card {
      display: none;
      margin-bottom: 15px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 0;
      background-color: #fff;
      transition: transform 0.3s, box-shadow 0.3s;
      overflow: hidden;
    }
    
    .mobile-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .mobile-card .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.5rem;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .mobile-card .card-content {
      padding: 15px;
    }
    
    .mobile-card .item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      padding-bottom: 12px;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .mobile-card .label {
      font-weight: 600;
      color: #343a40;
    }
    
    .mobile-card .value {
      font-weight: 500;
      color: #0d6efd;
    }
    
    .mobile-card .card-footer {
      padding: 15px;
      background-color: #f8f9fa;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .form-header {
        padding: 20px;
      }
      
      .form-body {
        padding: 20px;
      }
      
      /* Show mobile card and hide regular form on mobile */
      .card-modern {
        display: none !important;
      }
      
      .mobile-card {
        display: block !important;
      }
    }
  </style>
</head>
<body>
  <?php include 'include/layout/navbar.php'; ?>
  <?php include 'include/layout/topbar.php'; ?>
  
  <div class="main-content">
    <div class="dashboard-container">
      <div class="dashboard-header">
        <h1 class="fw-bold mb-0" data-aos="fade-right">WACS</h1>
        <p class="mb-0 mt-2" style="color: rgba(255,255,255,0.8); text-align: center;">Silakan lengkapi informasi pesanan WACS Anda</p>
      </div>
        
        <div class="card card-modern mx-auto" data-aos="fade-up" data-aos-delay="100" style="max-width: 800px;">
          <div class="form-header">
            <h3 class="mb-0"><i class="bi bi-whatsapp me-2"></i>Form Pesanan WACS</h3>
            <p class="mb-0 mt-2">Silakan lengkapi informasi pesanan Anda</p>
          </div>
          
          <div class="form-body">
            <!-- Step Indicator removed as requested -->
            
            <form id="wacsForm">
              <div class="mb-4">
                <label for="aplikasi" class="form-label">Aplikasi</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                  <input type="text" class="form-control" id="aplikasi" name="aplikasi" value="WACS" readonly>
                </div>
              </div>
              
              <div class="row mb-4">
                <div class="col-md-6">
                  <label for="jumlah_user" class="form-label">Jumlah User</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-people"></i></span>
                    <input type="number" class="form-control" id="jumlah_user" name="jumlah_user" min="1" value="1" required>
                  </div>
                  <small class="text-muted">Biaya: Rp5.000.000/user</small>
                </div>
                
                <div class="col-md-6">
                  <label for="jumlah_koneksiwa" class="form-label">Jumlah Nomor WhatsApp</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="number" class="form-control" id="jumlah_koneksiwa" name="jumlah_koneksiwa" min="1" value="1" required>
                  </div>
                  <small class="text-muted">Biaya: Rp10.000.000/nomor</small>
                </div>
              </div>
              
              <div class="total-section">
                <div class="row align-items-center">
                  <div class="col-md-6">
                    <div class="total-label">Total Pembayaran:</div>
                    <div class="total-amount" id="total_pembayaran">Rp15.000.000</div>
                  </div>
                  <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <button type="submit" class="btn btn-primary w-100">
                      <i class="bi bi-credit-card me-2"></i>Lanjutkan ke Pembayaran
                    </button>
                  </div>
                </div>
              </div>
            </form>
            
            <div id="wacsMsg" class="mt-3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>
  <script src="include/js/layout.js"></script>
  <!-- Hapus baris berikut: -->
  <!-- <script src="include/js/sidebar.js"></script> -->
  
  <script>
    // Fungsi untuk menghitung total pembayaran
    function hitungTotal() {
      const jumlahUser = parseInt(document.getElementById('jumlah_user').value) || 0;
      const jumlahKoneksiWA = parseInt(document.getElementById('jumlah_koneksiwa').value) || 0;
      
      const biayaPerUser = 5000000;
      const biayaPerKoneksi = 10000000;
      
      const total = (jumlahUser * biayaPerUser) + (jumlahKoneksiWA * biayaPerKoneksi);
      
      document.getElementById('total_pembayaran').textContent = 'Rp' + total.toLocaleString('id-ID');
    }
    
    // Event listeners untuk input
    document.getElementById('jumlah_user').addEventListener('input', hitungTotal);
    document.getElementById('jumlah_koneksiwa').addEventListener('input', hitungTotal);
    
    // Hitung total awal
    hitungTotal();
    
    // Form submission
    document.getElementById('wacsForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Simpan data ke localStorage untuk digunakan di halaman pembayaran
      const formData = {
        aplikasi: document.getElementById('aplikasi').value,
        jumlah_user: document.getElementById('jumlah_user').value,
        jumlah_koneksiwa: document.getElementById('jumlah_koneksiwa').value,
        total_pembayaran: document.getElementById('total_pembayaran').textContent
      };
      
      localStorage.setItem('wacsOrderData', JSON.stringify(formData));
      
      // Redirect ke halaman pembayaran
      window.location.href = 'pembayaran.php';
    });
  </script>
</body>
</html>