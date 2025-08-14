<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIMA GEN 3</title>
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
      border-color: #667eea;
      box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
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
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
      background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    }
    
    .package-card {
      border: 2px solid rgba(255, 255, 255, 0.3);
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .package-card.selected {
      border-color: #667eea;
      background: rgba(102, 126, 234, 0.1);
      transform: scale(1.02);
    }
    
    .package-card:hover {
      border-color: #adb5bd;
      transform: translateY(-3px);
    }
    
    .package-card .badge {
      position: absolute;
      top: 10px;
      right: 10px;
      padding: 8px 12px;
      font-weight: 600;
      border-radius: 30px;
    }
    
    .package-name {
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 5px;
      color: #343a40;
    }
    
    .package-price {
      font-weight: 600;
      font-size: 1.4rem;
      color: #667eea;
      margin-bottom: 10px;
    }
    
    .package-description {
      color: #6c757d;
      font-size: 0.9rem;
      line-height: 1.4;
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
      color: #667eea;
    }
    
    /* Responsive adjustments */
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
      
      .form-header {
        padding: 20px;
      }
      
      .form-body {
        padding: 20px;
      }
      
      .package-card {
        padding: 15px;
      }
      
      .package-name {
        font-size: 1.1rem;
      }
      
      .package-price {
        font-size: 1.3rem;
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
        <h1 class="fw-bold mb-0" data-aos="fade-right">BIMA GEN 3</h1>
        <p class="mb-0 mt-2" style="color: rgba(255,255,255,0.8); text-align: center;">Silakan lengkapi informasi pesanan BIMA Cloud Anda</p>
      </div>
      
      <div class="card card-modern mx-auto" data-aos="fade-up" data-aos-delay="100" style="max-width: 800px;">
        <div class="form-header">
          <h3 class="mb-0"><i class="bi bi-cloud-fill me-2"></i>Form Pesanan BIMA Cloud</h3>
          <p class="mb-0 mt-2">Silakan lengkapi informasi pesanan Anda</p>
        </div>
        
        <div class="form-body">
          <!-- Step Indicator removed as requested -->
          
          <form id="orderForm">
            <div class="mb-4">
              <label for="aplikasi" class="form-label">Aplikasi</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-cloud"></i></span>
                <input type="text" class="form-control" id="aplikasi" name="aplikasi" value="BIMA Cloud" readonly>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label">Pilih Paket</label>
              <div class="row">
                <!-- Silver Package -->
                <div class="col-md-4 mb-3">
                  <div class="package-card" data-package="silver">
                    <span class="badge bg-secondary">Basic</span>
                    <div class="package-name">Silver</div>
                    <div class="package-price">Rp7.000.000</div>
                    <div class="package-features">
                      <div><i class="bi bi-check-circle-fill"></i> 5 User</div>
                      <div><i class="bi bi-check-circle-fill"></i> 1 Toko</div>
                      <div><i class="bi bi-check-circle-fill"></i> Support 24/7</div>
                    </div>
                  </div>
                </div>
                
                <!-- Gold Package -->
                <div class="col-md-4 mb-3">
                  <div class="package-card" data-package="gold">
                    <span class="badge bg-warning text-dark">Popular</span>
                    <div class="package-name">Gold</div>
                    <div class="package-price">Rp15.000.000</div>
                    <div class="package-features">
                      <div><i class="bi bi-check-circle-fill"></i> 10 User</div>
                      <div><i class="bi bi-check-circle-fill"></i> 1 Toko</div>
                      <div><i class="bi bi-check-circle-fill"></i> Support Premium</div>
                    </div>
                  </div>
                </div>
                
                <!-- Platinum Package -->
                <div class="col-md-4 mb-3">
                  <div class="package-card" data-package="platinum">
                    <span class="badge bg-primary">Enterprise</span>
                    <div class="package-name">Platinum</div>
                    <div class="package-price">Rp30.000.000</div>
                    <div class="package-features">
                      <div><i class="bi bi-check-circle-fill"></i> 20 User</div>
                      <div><i class="bi bi-check-circle-fill"></i> 1 Toko</div>
                      <div><i class="bi bi-check-circle-fill"></i> Support Prioritas</div>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Hidden select for form submission -->
              <select class="form-select d-none" id="paket" name="paket" required>
                <option value="">Pilih Paket</option>
                <option value="silver">Silver</option>
                <option value="gold">Gold</option>
                <option value="platinum">Platinum</option>
              </select>
            </div>
            <div class="row mb-4">
              <div class="col-md-6">
                <label for="jumlah_user" class="form-label">Jumlah User</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-people"></i></span>
                  <input type="number" class="form-control" id="jumlah_user" name="jumlah_user" min="1" value="1" required>
                </div>
                <small class="text-muted">Biaya tambahan: Rp200.000/user (di luar paket)</small>
              </div>
              
              <div class="col-md-6">
                <label for="jumlah_toko" class="form-label">Jumlah Toko</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-shop"></i></span>
                  <input type="number" class="form-control" id="jumlah_toko" name="jumlah_toko" min="1" value="1" required>
                </div>
                <small class="text-muted">Biaya tambahan: Sesuai harga paket</small>
              </div>
            </div>
            <div class="mb-4">
              <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="thermal_printer" name="thermal_printer">
                <label class="form-check-label" for="thermal_printer">Koneksi dengan Printer Thermal (+Rp1.500.000)</label>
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
                  <small class="text-muted mt-2">Alur: Pilih Paket → Pembayaran → Instalasi</small>
                </div>
              </div>
            </div>
          </form>
          <div id="orderMsg" class="mt-3"></div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Inisialisasi variabel untuk melacak paket yang dipilih
    let selectedPackage = '';
    
    // Function untuk menangani pemilihan paket dengan kartu
    function initPackageSelection() {
      const packageCards = document.querySelectorAll('.package-card');

      
      // Tambahkan event listener untuk setiap kartu paket
      packageCards.forEach(card => {
        card.addEventListener('click', function() {
          // Hapus kelas 'selected' dari semua kartu
          packageCards.forEach(c => c.classList.remove('selected'));
          
          // Tambahkan kelas 'selected' ke kartu yang diklik
          this.classList.add('selected');
          
          // Dapatkan nilai paket dari atribut data-package
          selectedPackage = this.getAttribute('data-package');
          
          // Update nilai select tersembunyi untuk pengiriman form
          document.getElementById('paket').value = selectedPackage;
          
          // Animasi kartu yang dipilih
          this.classList.add('animate__animated', 'animate__pulse');
          setTimeout(() => {
            this.classList.remove('animate__animated', 'animate__pulse');
          }, 1000);
          
          // Update form fields berdasarkan paket yang dipilih
          updateFormFields();
        });
      });
    }
    
    // Function to update form fields based on selected package
    function updateFormFields() {
      const paket = document.getElementById('paket').value;
      let defaultJumlahUser = 1;
      let defaultJumlahToko = 1;
      
      if (paket === 'silver') {
        defaultJumlahUser = 5;
        defaultJumlahToko = 1;
      } else if (paket === 'gold') {
        defaultJumlahUser = 10;
        defaultJumlahToko = 1;
      } else if (paket === 'platinum') {
        defaultJumlahUser = 20;
        defaultJumlahToko = 1;
      }
      
      document.getElementById('jumlah_user').value = defaultJumlahUser;
      document.getElementById('jumlah_toko').value = defaultJumlahToko;
      
      // Update total pembayaran setelah mengubah nilai default
      updateTotalPembayaran();
    }
    
    // Fungsi indikator langkah dihapus karena menggunakan alur baru: pilih paket - pembayaran - instalasi
    
    // Fungsi untuk menghitung dan memperbarui total pembayaran dengan animasi
    function updateTotalPembayaran() {
      const paket = document.getElementById('paket').value;
      const jumlahUser = parseInt(document.getElementById('jumlah_user').value);
      const jumlahToko = parseInt(document.getElementById('jumlah_toko').value);
      const thermalPrinter = document.getElementById('thermal_printer').checked;
      
      // Mapping harga paket
      let setupPrice = 0;
      let annualPrice = 0;
      let defaultJumlahUser = 0;
      
      if (paket === 'silver') {
        setupPrice = 7000000;
        annualPrice = 3600000;
        defaultJumlahUser = 5;
      }
      else if (paket === 'gold') {
        setupPrice = 15000000;
        annualPrice = 5000000;
        defaultJumlahUser = 10;
      }
      else if (paket === 'platinum') {
        setupPrice = 30000000;
        annualPrice = 9000000;
        defaultJumlahUser = 20;
      }
      
      // Hitung total pembayaran (tanpa annual price)
      let total = setupPrice; // Hanya setup price, annual price tidak diikutsertakan pada pembelian awal
      
      // Tambahkan biaya untuk user tambahan (jika ada)
      if (jumlahUser > defaultJumlahUser) {
        const additionalUsers = jumlahUser - defaultJumlahUser;
        total += additionalUsers * 200000; // 200k per user tambahan
      }
      
      // Tambahkan biaya untuk toko tambahan (jika ada)
      if (jumlahToko > 1) {
        const additionalStores = jumlahToko - 1;
        total += additionalStores * setupPrice; // Hanya tambahkan setup price untuk setiap toko tambahan
      }
      
      // Tambahkan biaya untuk printer thermal (jika dipilih)
      if (thermalPrinter) {
        total += 1500000; // 1.5 juta untuk koneksi printer thermal
      }
      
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
      
      return total;
    }
    
    // Inisialisasi pemilihan paket saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      initPackageSelection();
      
      // Add event listener to package select (hidden)
      document.getElementById('paket').addEventListener('change', updateFormFields);
      
      // Add event listeners untuk memperbarui total pembayaran saat nilai berubah
      document.getElementById('jumlah_user').addEventListener('input', updateTotalPembayaran);
      document.getElementById('jumlah_toko').addEventListener('input', updateTotalPembayaran);
      document.getElementById('thermal_printer').addEventListener('change', updateTotalPembayaran);
      
      // Tambahkan animasi hover untuk tombol submit
      const submitButton = document.querySelector('button[type="submit"]');
      submitButton.addEventListener('mouseover', function() {
        this.classList.add('animate__animated', 'animate__pulse');
      });
      
      submitButton.addEventListener('mouseout', function() {
        this.classList.remove('animate__animated', 'animate__pulse');
      });
    });
    
    // Update JavaScript form submission
    document.getElementById('orderForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Validasi bahwa paket telah dipilih
      if (!document.getElementById('paket').value) {
        document.getElementById('orderMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Silakan pilih paket terlebih dahulu</div>';
        return;
      }
      
      // Ambil data form
      const aplikasi = document.getElementById('aplikasi').value;
      const paket = document.getElementById('paket').value;
      const jumlah_user = document.getElementById('jumlah_user').value;
      const jumlah_toko = document.getElementById('jumlah_toko').value;
      const thermal_printer = document.getElementById('thermal_printer').checked ? 1 : 0;
      const qty = 1; // Set qty selalu 1
      
      // Tampilkan loading spinner di tombol submit
      const submitBtn = document.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
      submitBtn.disabled = true;
      
      // Mapping harga paket
      let setup_price = 0;
      let annual_price = 0;
      let default_jumlah_user = 0;
      let default_jumlah_toko = 0;
      
      if (paket === 'silver') {
        setup_price = 7000000;
        annual_price = 3600000;
        default_jumlah_user = 5;
        default_jumlah_toko = 1;
      }
      else if (paket === 'gold') {
        setup_price = 15000000;
        annual_price = 5000000;
        default_jumlah_user = 10;
        default_jumlah_toko = 1;
      }
      else if (paket === 'platinum') {
        setup_price = 30000000;
        annual_price = 9000000;
        default_jumlah_user = 20;
        default_jumlah_toko = 1;
      }
      
      // Ambil id_user dari localStorage
      const id_user = localStorage.getItem('user_id');
      if (!id_user) {
        document.getElementById('orderMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__fadeIn">Sesi login Anda telah berakhir. Silakan login kembali.</div>';
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        setTimeout(() => { window.location.href = 'login.php'; }, 2000);
        return;
      }
      
      const lisensi = paket;
      const status = 'pending';
      const kode = 'ORD' + Date.now();
      
      // expired 1 tahun dari hari ini
      const now = new Date();
      const expiredDate = new Date(now.getFullYear() + 1, now.getMonth(), now.getDate());
      const expired = expiredDate.toISOString().slice(0, 10);
      
      // Kirim ke API order.php (POST)
      // Ambil token dari localStorage atau gunakan token admin untuk testing
      let token = localStorage.getItem('token');
      if (!token) {
        // For testing purposes, use a valid token from the database
        token = 'admin_token_123';
        console.log('Using test token for debugging: admin_token_123');
        // Uncomment the following lines in production
        // document.getElementById('orderMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__fadeIn">Token tidak ditemukan. Silakan login kembali.</div>';
        // submitBtn.innerHTML = originalBtnText;
        // submitBtn.disabled = false;
        // setTimeout(() => { window.location.href = 'login.php'; }, 2000);
        // return;
      }

      // Simulasi loading untuk pengalaman pengguna yang lebih baik
      setTimeout(() => {
        fetch('api/user_order.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
          },
          body: JSON.stringify({
            'aplikasi': aplikasi,
            'lisensi': lisensi,
            'qty': qty,
            'setup_price': setup_price,
            'annual_price': annual_price, // Tetap kirim annual_price ke database untuk digunakan saat perpanjangan
            'jumlah_user': jumlah_user,
            'jumlah_toko': jumlah_toko,
            'thermal_printer': thermal_printer,
            'status': status,
            'kode': kode,
            'expired': expired
          })
        })
        .then(res => res.json())
        .then(data => {
          if(data.id) {
            // Tampilkan pesan sukses dengan animasi
            document.getElementById('orderMsg').innerHTML = '<div class="alert alert-success animate__animated animate__fadeIn">Pesanan berhasil dibuat! Mengalihkan ke halaman pembayaran...</div>';
            
            // Hitung total menggunakan fungsi updateTotalPembayaran
      const total = updateTotalPembayaran();
      const pembayaran = {
        bank: 'BCA',
        norek: '1500706691',
        an: 'Rakhmat Ferdiansyah',
        total: total.toLocaleString('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }),
        note: 'Annual price akan ditagihkan saat masa aktif berakhir'
      };
            localStorage.setItem('pembayaran', JSON.stringify(pembayaran));
            
            // Redirect dengan delay untuk menampilkan pesan sukses
            setTimeout(() => {
              window.location.href = 'pembayaran.php';
            }, 1500);
          } else {
            // Tampilkan pesan error dengan animasi
            document.getElementById('orderMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Gagal order: ' + (data.message || data.error || 'Unknown error') + '</div>';
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
          }
        })
        .catch(err => {
          // Tampilkan pesan error dengan animasi
          document.getElementById('orderMsg').innerHTML = '<div class="alert alert-danger animate__animated animate__shakeX">Error: ' + err + '</div>';
          submitBtn.innerHTML = originalBtnText;
          submitBtn.disabled = false;
        });
      }, 1000); // Simulasi loading selama 1 detik
    });
  </script>
  
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="bi bi-whatsapp"></i>
  </a>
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