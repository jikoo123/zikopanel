<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Abseno</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <link rel="stylesheet" href="include/css/layout.css">
<link rel="stylesheet" href="include/css/style.css">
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
        <h1 class="fw-bold mb-0" data-aos="fade-right">Absensi</h1>
        <p class="mb-0 mt-2" style="color: rgba(255,255,255,0.8); text-align: center;">Silakan lengkapi informasi pesanan ABSENO Anda</p>
      </div>
        
        <div class="card card-modern mx-auto" data-aos="fade-up" data-aos-delay="100" style="max-width: 800px;">
          <div class="form-header">
            <h3 class="mb-0"><i class="bi bi-clock-fill me-2"></i>Form Pesanan ABSENO</h3>
            <p class="mb-0 mt-2">Silakan lengkapi informasi pesanan Anda</p>
          </div>
          
          <div class="form-body">
            <!-- Step Indicator removed as requested -->
            
            <form id="absenForm">
              <div class="mb-4">
                <label for="aplikasi" class="form-label">Aplikasi</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-clock"></i></span>
                  <input type="text" class="form-control" id="aplikasi" name="aplikasi" value="ABSENO" readonly>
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
                  <label for="jumlah_toko" class="form-label">Jumlah Toko</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shop"></i></span>
                    <input type="number" class="form-control" id="jumlah_toko" name="jumlah_toko" min="1" value="1" required>
                  </div>
                  <small class="text-muted">Biaya: Rp10.000.000/toko</small>
                </div>
              </div>
              
              <div class="total-section">
                <div class="row align-items-center">
                  <div class="col-md-6">
                    <div class="total-label">Total Pembayaran:</div>
                    <div class="total-amount" id="total_pembayaran">Rp0</div>
                  </div>
                  <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <button type="submit" class="btn btn-primary w-100">
                      <i class="bi bi-credit-card me-2"></i>Lanjutkan ke Pembayaran
                    </button>
                  </div>
                </div>
              </div>
            </form>
            
            <div id="absenMsg" class="mt-3"></div>
          </div>
        </div>
        
        <!-- Mobile Card View -->
        <div class="mobile-card mx-auto" data-aos="fade-up" data-aos-delay="100">
          <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-clock-fill me-2"></i>ABSENO</h5>
            <a href="dashboard.php" class="btn btn-sm btn-outline-light">
              <i class="bi bi-arrow-left"></i>
            </a>
          </div>
          
          <div class="card-content">
            <div class="item">
              <span class="label">Aplikasi:</span>
              <span class="value">ABSENO</span>
            </div>
            
            <div class="item">
              <span class="label">Jumlah User:</span>
              <span class="value">
                <div class="input-group input-group-sm">
                  <span class="input-group-text"><i class="bi bi-people"></i></span>
                  <input type="number" class="form-control" id="mobile_jumlah_user" min="1" value="1" required>
                </div>
                <small class="d-block mt-1">Rp5.000.000/user</small>
              </span>
            </div>
            
            <div class="item">
              <span class="label">Jumlah Toko:</span>
              <span class="value">
                <div class="input-group input-group-sm">
                  <span class="input-group-text"><i class="bi bi-shop"></i></span>
                  <input type="number" class="form-control" id="mobile_jumlah_toko" min="1" value="1" required>
                </div>
                <small class="d-block mt-1">Rp10.000.000/toko</small>
              </span>
            </div>
            
            <div class="item">
              <span class="label">Total Pembayaran:</span>
              <span class="value fw-bold animate__animated" id="mobile_total_pembayaran">Rp15.000.000</span>
            </div>
          </div>
          
          <div class="card-footer">
            <button type="button" id="mobile_submit" class="btn btn-primary w-100">
              <i class="bi bi-credit-card me-2"></i>Lanjutkan ke Pembayaran
            </button>
          </div>
          
          <div id="mobile_absenMsg" class="p-3"></div>
        </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="include/js/layout.js"></script>
  <script>
    // Fungsi untuk memperbarui indikator langkah
    function updateStepIndicator(activeStep) {
      const steps = document.querySelectorAll('.step');
      
      steps.forEach((step, index) => {
        if (index + 1 < activeStep) {
          step.classList.add('active');
        } else if (index + 1 === activeStep) {
          step.classList.add('active');
        } else {
          step.classList.remove('active');
        }
      });
    }
    
    // Fungsi untuk menghitung dan memperbarui total pembayaran dengan animasi
    function updateTotalPembayaran() {
      const jumlahUser = parseInt(document.getElementById('jumlah_user').value) || 1;
      const jumlahToko = parseInt(document.getElementById('jumlah_toko').value) || 1;
      
      const toko_price = 2000000; // Biaya setup per toko
      const user_price = 100000; // Biaya tahunan per user
      // Hitung total pembayaran
      const total = (toko_price * jumlahToko) + (user_price * jumlahUser);
      
      // Animasi perubahan total pembayaran
      const totalElement = document.getElementById('total_pembayaran');
      totalElement.classList.add('animate__animated', 'animate__fadeOut');
      
      setTimeout(() => {
        // Tampilkan total pembayaran
        totalElement.textContent = total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        totalElement.classList.remove('animate__fadeOut');
        totalElement.classList.add('animate__fadeIn');
        
        setTimeout(() => {
          totalElement.classList.remove('animate__animated', 'animate__fadeIn');
        }, 500);
      }, 300);
      
      // Update mobile view total juga dan sinkronkan nilai input
      if (document.getElementById('mobile_total_pembayaran')) {
        document.getElementById('mobile_total_pembayaran').textContent = total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        // Sinkronkan nilai input mobile dengan desktop
        document.getElementById('mobile_jumlah_user').value = jumlahUser;
        document.getElementById('mobile_jumlah_toko').value = jumlahToko;
      }
      
      return total;
    }
    
    // Fungsi untuk menghitung dan memperbarui total pembayaran dari mobile view
    function updateTotalPembayaranMobile() {
      const jumlahUser = parseInt(document.getElementById('mobile_jumlah_user').value) || 1;
      const jumlahToko = parseInt(document.getElementById('mobile_jumlah_toko').value) || 1;
      
      const setup_price = 10000000; // Biaya setup per toko
      const annual_price = 5000000; // Biaya tahunan per user
      
      // Hitung total pembayaran
      const total = (setup_price * jumlahToko) + (annual_price * jumlahUser);
      
      // Update mobile total dengan animasi
      const mobileTotal = document.getElementById('mobile_total_pembayaran');
      mobileTotal.classList.add('animate__animated', 'animate__fadeOut');
      
      setTimeout(() => {
        // Tampilkan total pembayaran
        mobileTotal.textContent = total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        mobileTotal.classList.remove('animate__fadeOut');
        mobileTotal.classList.add('animate__fadeIn');
        
        setTimeout(() => {
          mobileTotal.classList.remove('animate__animated', 'animate__fadeIn');
        }, 500);
      }, 300);
      
      // Sync dengan form desktop
      document.getElementById('jumlah_user').value = jumlahUser;
      document.getElementById('jumlah_toko').value = jumlahToko;
      
      // Update desktop total juga
      const totalElement = document.getElementById('total_pembayaran');
      totalElement.textContent = total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
      
      return total;
    }
    
    // Fungsi untuk menangani submit dari mobile view
    async function handleMobileSubmit() {
      // Aktifkan langkah 2 dan 3 dalam indikator langkah
      updateStepIndicator(3);
      
      const jumlah_user = parseInt(document.getElementById('mobile_jumlah_user').value) || 1;
      const jumlah_toko = parseInt(document.getElementById('mobile_jumlah_toko').value) || 1;
      const aplikasi = 'ABSENO';
      
      // Pastikan nilai tidak kosong
      if (!jumlah_user || !jumlah_toko) {
        document.getElementById('mobile_absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Mohon isi semua field dengan benar</div>';
        return;
      }
      
      // Tampilkan loading spinner di tombol submit
      const submitBtn = document.getElementById('mobile_submit');
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
      submitBtn.disabled = true;
      
      // Ambil id_user dari localStorage
      const id_user = localStorage.getItem('user_id');
      if (!id_user) {
        document.getElementById('mobile_absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__fadeIn">Sesi login Anda telah berakhir. Silakan login kembali.</div>';
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        setTimeout(() => { window.location.href = 'login.php'; }, 2000);
        return;
      }
      
      const lisensi = 'absensi';
      const qty = 1;
      const setup_price = 10000000;
      const annual_price = 5000000;
      const status = 1; // aktif
      const kode = 'ORD' + Date.now();
      
      // expired 1 tahun dari hari ini
      const now = new Date();
      const expiredDate = new Date(now.getFullYear() + 1, now.getMonth(), now.getDate());
      const expired = expiredDate.toISOString().slice(0, 10);
      
      const data = {
        id_user,
        aplikasi,
        lisensi,
        qty,
        setup_price: Number(setup_price),
        annual_price: Number(annual_price),
        jumlah_user: Number(jumlah_user),
        jumlah_toko: Number(jumlah_toko),
        status,
        kode,
        expired
      };
      
      // Simulasi loading untuk pengalaman pengguna yang lebih baik
      setTimeout(async () => {
        try {
          // Get token from localStorage
          const token = localStorage.getItem('token');
          if (!token) {
            document.getElementById('mobile_absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__fadeIn">Sesi login Anda telah berakhir. Silakan login kembali.</div>';
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            setTimeout(() => { window.location.href = 'login.php'; }, 2000);
            return;
          }
          
          const res = await fetch('api/abseno.php', {
            method: 'POST',
            headers: { 
              'Content-Type': 'application/json',
              'Authorization': 'Bearer ' + token 
            },
            body: JSON.stringify(data)
          });
          
          const result = await res.json();
          const msgDiv = document.getElementById('mobile_absenMsg');
          
          if (res.ok && result.id) {
            // Tampilkan pesan sukses dengan animasi
            msgDiv.innerHTML = '<div class="alert alert-success animate__animated animate__fadeIn">Pesanan berhasil dibuat! Mengalihkan ke halaman pembayaran...</div>';
            
            // Hitung total harga menggunakan fungsi updateTotalPembayaran
            const total = updateTotalPembayaranMobile();
            const pembayaran = {
              bank: 'BCA',
              norek: '1500706691',
              an: 'Rakhmat Ferdiansyah',
              total: total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 })
            };
            
            localStorage.setItem('pembayaran', JSON.stringify(pembayaran));
            
            // Redirect dengan delay untuk menampilkan pesan sukses
            setTimeout(() => {
              window.location.href = 'pembayaran.php';
            }, 1500);
          } else {
            // Tampilkan pesan error dengan animasi
            msgDiv.innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Gagal menyimpan absensi: ' + (result.error || 'Unknown error') + '</div>';
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
          }
        } catch (err) {
          // Tampilkan pesan error dengan animasi
          document.getElementById('mobile_absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Error: ' + err + '</div>';
          submitBtn.innerHTML = originalBtnText;
          submitBtn.disabled = false;
        }
      }, 1000); // Simulasi loading selama 1 detik
    }
    
    // Inisialisasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      // Aktifkan langkah 1 dalam indikator langkah
      updateStepIndicator(1);
      
      // Add event listeners untuk memperbarui total pembayaran saat nilai berubah (desktop)
      document.getElementById('jumlah_user').addEventListener('input', updateTotalPembayaran);
      document.getElementById('jumlah_toko').addEventListener('input', updateTotalPembayaran);
      
      // Add event listeners untuk memperbarui total pembayaran saat nilai berubah (mobile)
      document.getElementById('mobile_jumlah_user').addEventListener('input', updateTotalPembayaranMobile);
      document.getElementById('mobile_jumlah_toko').addEventListener('input', updateTotalPembayaranMobile);
      
      // Add event listener untuk tombol submit mobile
      document.getElementById('mobile_submit').addEventListener('click', handleMobileSubmit);
      
      // Hitung total pembayaran awal
      updateTotalPembayaran();
      
      // Sinkronisasi nilai awal antara desktop dan mobile
      document.getElementById('mobile_jumlah_user').value = document.getElementById('jumlah_user').value;
      document.getElementById('mobile_jumlah_toko').value = document.getElementById('jumlah_toko').value;
      updateTotalPembayaranMobile();
      
      // Tambahkan animasi hover untuk tombol submit
      const submitButton = document.querySelector('button[type="submit"]');
      submitButton.addEventListener('mouseover', function() {
        this.classList.add('animate__animated', 'animate__pulse');
      });
      
      submitButton.addEventListener('mouseout', function() {
        this.classList.remove('animate__animated', 'animate__pulse');
      });
      
      // Tambahkan animasi hover untuk tombol submit mobile
      const mobileSubmitButton = document.getElementById('mobile_submit');
      mobileSubmitButton.addEventListener('mouseover', function() {
        this.classList.add('animate__animated', 'animate__pulse');
      });
      
      mobileSubmitButton.addEventListener('mouseout', function() {
        this.classList.remove('animate__animated', 'animate__pulse');
      });
    });
    
    // Form logic
    document.getElementById('absenForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      
      // Aktifkan langkah 2 dan 3 dalam indikator langkah
      updateStepIndicator(3);
      
      const jumlah_user = document.getElementById('jumlah_user').value;
      const jumlah_toko = document.getElementById('jumlah_toko').value;
      const aplikasi = document.getElementById('aplikasi').value;
      
      // Tampilkan loading spinner di tombol submit
      const submitBtn = document.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
      submitBtn.disabled = true;
      
      // Ambil id_user dari localStorage
      const id_user = localStorage.getItem('user_id');
      if (!id_user) {
        document.getElementById('absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__fadeIn">Sesi login Anda telah berakhir. Silakan login kembali.</div>';
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        setTimeout(() => { window.location.href = 'login.php'; }, 2000);
        return;
      }
      
      const lisensi = 'absensi';
      const qty = 1;
      const setup_price = 10000000;
      const annual_price = 5000000;
      const status = 1; // aktif
      const kode = 'ORD' + Date.now();
      
      // expired 1 tahun dari hari ini
      const now = new Date();
      const expiredDate = new Date(now.getFullYear() + 1, now.getMonth(), now.getDate());
      const expired = expiredDate.toISOString().slice(0, 10);
      
      const data = {
        id_user,
        aplikasi,
        lisensi,
        qty,
        setup_price: Number(setup_price),
        annual_price: Number(annual_price),
        jumlah_user: Number(jumlah_user),
        jumlah_toko: Number(jumlah_toko),
        status,
        kode,
        expired
      };
      
      // Simulasi loading untuk pengalaman pengguna yang lebih baik
      setTimeout(async () => {
        try {
          // Get token from localStorage
          const token = localStorage.getItem('token');
          if (!token) {
            document.getElementById('absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__fadeIn">Sesi login Anda telah berakhir. Silakan login kembali.</div>';
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            setTimeout(() => { window.location.href = 'login.php'; }, 2000);
            return;
          }
          
          const res = await fetch('api/abseno.php', {
            method: 'POST',
            headers: { 
              'Content-Type': 'application/json',
              'Authorization': 'Bearer ' + token 
            },
            body: JSON.stringify(data)
          });
          
          const result = await res.json();
          const msgDiv = document.getElementById('absenMsg');
          
          if (res.ok && result.id) {
            // Tampilkan pesan sukses dengan animasi
            msgDiv.innerHTML = '<div class="alert alert-success animate__animated animate__fadeIn">Pesanan berhasil dibuat! Mengalihkan ke halaman pembayaran...</div>';
            
            // Hitung total harga menggunakan fungsi updateTotalPembayaran
            const total = updateTotalPembayaran();
            const pembayaran = {
              bank: 'BCA',
              norek: '1500706691',
              an: 'Rakhmat Ferdiansyah',
              total: total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 })
            };
            
            localStorage.setItem('pembayaran', JSON.stringify(pembayaran));
            
            // Redirect dengan delay untuk menampilkan pesan sukses
            setTimeout(() => {
              window.location.href = 'pembayaran.php';
            }, 1500);
          } else {
            // Tampilkan pesan error dengan animasi
            msgDiv.innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Gagal menyimpan absensi: ' + (result.error || 'Unknown error') + '</div>';
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
          }
        } catch (err) {
          // Tampilkan pesan error dengan animasi
          document.getElementById('absenMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Error: ' + err + '</div>';
          submitBtn.innerHTML = originalBtnText;
          submitBtn.disabled = false;
        }
      }, 1000); // Simulasi loading selama 1 detik
    });
  </script>
  

  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true,
      offset: 100,
      easing: 'ease-out-cubic'
    });
  </script>
</body>
</html>