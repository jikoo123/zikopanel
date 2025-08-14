<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="include/css/layout.css" rel="stylesheet">
  <link href="include/css/style.css" rel="stylesheet">
  <link href="include/css/dashboard.css" rel="stylesheet">
  <link href="include/css/animations.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    }
    
    .dashboard-header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .dashboard-header h1 {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      font-size: 2.5rem;
      font-weight: 700;
      margin: 0;
      text-align: center;
    }
    
    .welcome-section {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 1.5rem 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .app-section {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.3s ease;
    }
    
    .app-section:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }
    
    .app-header {
      display: flex;
      align-items: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid rgba(102, 126, 234, 0.1);
    }
    
    .app-icon {
      width: 50px;
      height: 50px;
      margin-right: 15px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .app-name {
      font-size: 1.8rem;
      font-weight: 700;
      margin: 0;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .status-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .status-card {
      border-radius: 16px;
      padding: 1.5rem;
      text-align: center;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .status-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%);
      z-index: 1;
    }
    
    .status-card > * {
      position: relative;
      z-index: 2;
    }
    
    .status-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }
    
    .status-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      color: white;
      font-size: 1.2rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .status-aktif {
      background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    }
    
    .status-aktif .status-icon {
      background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    }
    
    .status-tidak-aktif {
      background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
    }
    
    .status-tidak-aktif .status-icon {
      background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    }
    
    .status-pending {
      background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    }
    
    .status-pending .status-icon {
      background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    }
    
    .status-label {
      font-size: 0.9rem;
      color: rgba(0, 0, 0, 0.7);
      margin-bottom: 0.5rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .status-count {
      font-size: 2.5rem;
      font-weight: 800;
      margin: 0;
      color: rgba(0, 0, 0, 0.8);
    }
    
    .chart-container {
      position: relative;
      height: 300px;
      width: 100%;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 16px;
      padding: 1rem;
      box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .chart-title {
      text-align: center;
      margin-bottom: 1rem;
      font-weight: 600;
      font-size: 1.1rem;
      color: rgba(0, 0, 0, 0.8);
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
      
      .app-section {
        padding: 1.5rem;
      }
      
      .app-name {
        font-size: 1.5rem;
      }
      
      .status-cards {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .status-count {
        font-size: 2rem;
      }
      
      .chart-container {
        height: 250px;
      }
    }
    
    @media (max-width: 576px) {
      .dashboard-header h1 {
        font-size: 1.8rem;
      }
      
      .welcome-section {
        padding: 1rem 1.5rem;
      }
      
      .app-header {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
      }
      
      .app-icon {
        margin-right: 0;
        margin-bottom: 0.5rem;
      }
    }
    
    /* Animation Enhancements */
    .status-card {
      animation: fadeInUp 0.6s ease forwards;
    }
    
    .status-card:nth-child(1) { animation-delay: 0.1s; }
    .status-card:nth-child(2) { animation-delay: 0.2s; }
    .status-card:nth-child(3) { animation-delay: 0.3s; }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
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
        <h1 class="fw-bold mb-4 animate__animated animate__fadeIn" id="dashboardTitle">Dashboard</h1>
      </div>
      <div id="dashboardContent" class="fade-in">
        <p>Loading...</p>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="include/js/layout.js"></script>
  <script>
    // Cek token dan role
    const token = localStorage.getItem('token');
    const role = localStorage.getItem('role');
    const nama = localStorage.getItem('nama');
    
    if (!token) {
      window.location.href = '/zikopanel/login.php';
    }

    // Fetch data user dari API untuk validasi
    async function fetchUser() {
      const res = await fetch('api/user.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ token })
      });
      const data = await res.json();
      
      if (!data.success) {
        localStorage.clear();
        window.location.href = '/zikopanel/login.php';
        return;
      }
      
      // Redirect user ke billing.php jika bukan admin
      if (data.role !== 'admin') {
        window.location.href = '/zikopanel/billing.php';
        return;
      }
      
      renderDashboard(data);
    }

    function renderDashboard(data) {
      // Update judul dashboard - hanya untuk admin
      document.getElementById('dashboardTitle').textContent = 'Dashboard Admin';
      
      // Karena user biasa sudah di-redirect ke billing.php di fungsi fetchUser(),
      // kode di bawah ini hanya akan dijalankan untuk admin
      let html = `<div class="welcome-section animate__animated animate__fadeIn">
        <div class="text-center">
          <h2 class="mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 600;">Selamat Datang, ${data.nama}!</h2>
          <p class="mb-0 fs-5" style="color: rgba(0,0,0,0.7);">Role: <span class="fw-semibold" style="color: #667eea;">${data.role}</span></p>
        </div>
      </div>`;
      
      // Tambahkan konten dashboard combined
      html += `
      <div class="row">
        <!-- ABSENO Section -->
        <div class="col-12 app-section animate__animated animate__fadeIn">
          <div class="app-header">
            <img src="include/images/ABSENO.png" alt="ABSENO" class="app-icon">
            <h4 class="app-name">ABSENO</h4>
          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="status-cards">
                <div class="status-card status-aktif">
                  <div class="status-icon">
                    <i class="fas fa-check"></i>
                  </div>
                  <div class="status-label">Aktif</div>
                  <h3 class="status-count" id="abseno-aktif">0</h3>
                </div>
                <div class="status-card status-tidak-aktif">
                  <div class="status-icon">
                    <i class="fas fa-times"></i>
                  </div>
                  <div class="status-label">Tidak Aktif</div>
                  <h3 class="status-count" id="abseno-tidak-aktif">0</h3>
                </div>
                <div class="status-card status-pending">
                  <div class="status-icon">
                    <i class="fas fa-hourglass-half"></i>
                  </div>
                  <div class="status-label">Pending</div>
                  <h3 class="status-count" id="abseno-pending">0</h3>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="chart-title">Distribusi Status</div>
              <div class="chart-container">
                <canvas id="abseno-chart"></canvas>
              </div>
            </div>
          </div>
        </div>
        
        <!-- BIMA GEN 3 Section -->
        <div class="col-12 app-section animate__animated animate__fadeIn" style="animation-delay: 0.1s">
          <div class="app-header">
            <img src="include/images/BIMA.png" alt="BIMA" class="app-icon">
            <h4 class="app-name">BIMA GEN 3</h4>
          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="status-cards">
                <div class="status-card status-aktif">
                  <div class="status-icon">
                    <i class="fas fa-check"></i>
                  </div>
                  <div class="status-label">Aktif</div>
                  <h3 class="status-count" id="bima-aktif">0</h3>
                </div>
                <div class="status-card status-tidak-aktif">
                  <div class="status-icon">
                    <i class="fas fa-times"></i>
                  </div>
                  <div class="status-label">Tidak Aktif</div>
                  <h3 class="status-count" id="bima-tidak-aktif">0</h3>
                </div>
                <div class="status-card status-pending">
                  <div class="status-icon">
                    <i class="fas fa-hourglass-half"></i>
                  </div>
                  <div class="status-label">Pending</div>
                  <h3 class="status-count" id="bima-pending">0</h3>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="chart-title">Distribusi Status</div>
              <div class="chart-container">
                <canvas id="bima-chart"></canvas>
              </div>
            </div>
          </div>
        </div>
        
        <!-- WACS Section -->
        <div class="col-12 app-section animate__animated animate__fadeIn" style="animation-delay: 0.2s">
          <div class="app-header">
            <img src="include/images/WACS.png" alt="WACS" class="app-icon">
            <h4 class="app-name">WACS</h4>
          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="status-cards">
                <div class="status-card status-aktif">
                  <div class="status-icon">
                    <i class="fas fa-check"></i>
                  </div>
                  <div class="status-label">Aktif</div>
                  <h3 class="status-count" id="wacs-aktif">0</h3>
                </div>
                <div class="status-card status-tidak-aktif">
                  <div class="status-icon">
                    <i class="fas fa-times"></i>
                  </div>
                  <div class="status-label">Tidak Aktif</div>
                  <h3 class="status-count" id="wacs-tidak-aktif">0</h3>
                </div>
                <div class="status-card status-pending">
                  <div class="status-icon">
                    <i class="fas fa-hourglass-half"></i>
                  </div>
                  <div class="status-label">Pending</div>
                  <h3 class="status-count" id="wacs-pending">0</h3>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="chart-title">Distribusi Status</div>
              <div class="chart-container">
                <canvas id="wacs-chart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>`;
      
      document.getElementById('dashboardContent').innerHTML = html;
      
      // Muat data status
      loadStatusData();
    }

    // Konfigurasi warna untuk chart
    const chartColors = {
      aktif: '#4caf50',
      tidak_aktif: '#f44336',
      pending: '#ffc107'
    };

    // Fungsi untuk membuat chart
    function createPieChart(canvasId, data, labels) {
      const ctx = document.getElementById(canvasId).getContext('2d');
      return new Chart(ctx, {
        type: 'pie',
        data: {
          labels: labels,
          datasets: [{
            data: data,
            backgroundColor: [chartColors.aktif, chartColors.tidak_aktif, chartColors.pending],
            borderColor: ['#fff', '#fff', '#fff'],
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  const label = context.label || '';
                  const value = context.raw || 0;
                  const total = context.dataset.data.reduce((a, b) => a + b, 0);
                  const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                  return `${label}: ${value} (${percentage}%)`;
                }
              }
            }
          }
        }
      });
    }

    // Fungsi untuk memuat data status
    async function loadStatusData() {
      try {
        const response = await fetch('api/dashboard_status.php');
        const data = await response.json();
        
        // Update status ABSENO
        document.getElementById('abseno-aktif').textContent = data.abseno_status.aktif;
        document.getElementById('abseno-tidak-aktif').textContent = data.abseno_status.tidak_aktif;
        document.getElementById('abseno-pending').textContent = data.abseno_status.pending;
        
        // Update status BIMA GEN 3
        document.getElementById('bima-aktif').textContent = data.order_status.aktif;
        document.getElementById('bima-tidak-aktif').textContent = data.order_status.tidak_aktif;
        document.getElementById('bima-pending').textContent = data.order_status.pending;
        
        // Update status WACS
        document.getElementById('wacs-aktif').textContent = data.wacs_status.aktif;
        document.getElementById('wacs-tidak-aktif').textContent = data.wacs_status.tidak_aktif;
        document.getElementById('wacs-pending').textContent = data.wacs_status.pending;
        
        // Labels untuk semua chart
        const labels = ['Aktif', 'Tidak Aktif', 'Pending'];
        
        // Buat chart untuk ABSENO
        const absenoData = [data.abseno_status.aktif, data.abseno_status.tidak_aktif, data.abseno_status.pending];
        createPieChart('abseno-chart', absenoData, labels);
        
        // Buat chart untuk BIMA GEN 3
        const bimaData = [data.order_status.aktif, data.order_status.tidak_aktif, data.order_status.pending];
        createPieChart('bima-chart', bimaData, labels);
        
        // Buat chart untuk WACS
        const wacsData = [data.wacs_status.aktif, data.wacs_status.tidak_aktif, data.wacs_status.pending];
        createPieChart('wacs-chart', wacsData, labels);
        
      } catch (error) {
        console.error('Error loading status data:', error);
      }
    }

    fetchUser();
    
  </script>
</body>
</html>