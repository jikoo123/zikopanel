<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Download Area</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="include/css/style.css">
  <link rel="stylesheet" href="include/css/layout.css">
  <link rel="stylesheet" href="include/css/topbar.css">
  <link rel="stylesheet" href="include/css/floating-whatsapp.css">
</head>
<body>
  <!-- Include Top Navigation Bar -->
  <?php include 'include/layout/topbar.php'; ?>
  
  <!-- Include Sidebar Navigation -->
  <?php include 'include/layout/navbar.php'; ?>
  
  <!-- Main Content -->
  <div class="main-content">
    <div class="container-fluid">
      <main>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="fw-bold">Download Area</h1>
        </div>
        
        <!-- Download Section -->
        <div class="row">
          <div class="col-12">
            <div class="card shadow-sm">
              <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-download me-2"></i>Area Download</h5>
              </div>
              <div class="card-body">
                <div class="alert alert-info" role="alert">
                  <i class="bi bi-info-circle me-2"></i>
                  <strong>Informasi:</strong> Halaman ini akan berisi file-file yang dapat diunduh. Konten akan ditambahkan sesuai kebutuhan.
                </div>
                
                <!-- Placeholder untuk konten download -->
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <div class="card border-secondary">
                      <div class="card-body text-center">
                        <i class="bi bi-file-earmark-zip display-4 text-secondary mb-3"></i>
                        <h6 class="card-title">Software & Tools</h6>
                        <p class="card-text text-muted">Download aplikasi dan tools yang diperlukan</p>
                        <button class="btn btn-outline-secondary" disabled>
                          <i class="bi bi-download me-2"></i>Coming Soon
                        </button>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <div class="card border-secondary">
                      <div class="card-body text-center">
                        <i class="bi bi-file-earmark-pdf display-4 text-secondary mb-3"></i>
                        <h6 class="card-title">Dokumentasi</h6>
                        <p class="card-text text-muted">Manual dan panduan penggunaan</p>
                        <button class="btn btn-outline-secondary" disabled>
                          <i class="bi bi-download me-2"></i>Coming Soon
                        </button>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <div class="card border-secondary">
                      <div class="card-body text-center">
                        <i class="bi bi-file-earmark-code display-4 text-secondary mb-3"></i>
                        <h6 class="card-title">Source Code</h6>
                        <p class="card-text text-muted">Kode sumber dan template</p>
                        <button class="btn btn-outline-secondary" disabled>
                          <i class="bi bi-download me-2"></i>Coming Soon
                        </button>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <div class="card border-secondary">
                      <div class="card-body text-center">
                        <i class="bi bi-file-earmark-image display-4 text-secondary mb-3"></i>
                        <h6 class="card-title">Media & Assets</h6>
                        <p class="card-text text-muted">Gambar, logo, dan aset lainnya</p>
                        <button class="btn btn-outline-secondary" disabled>
                          <i class="bi bi-download me-2"></i>Coming Soon
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Instruksi untuk admin -->
                <div class="mt-4">
                  <div class="alert alert-warning" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Untuk Admin:</strong> 
                    <ul class="mb-0 mt-2">
                      <li>Tambahkan file download dengan mengedit halaman ini</li>
                      <li>Ganti tombol "Coming Soon" dengan link download yang sebenarnya</li>
                      <li>Sesuaikan kategori download sesuai kebutuhan</li>
                      <li>Tambahkan validasi akses jika diperlukan</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
  
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="include/js/layout.js"></script>
  
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="bi bi-whatsapp"></i>
  </a>
</body>
</html>