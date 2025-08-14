<!-- Sidebar Navigation -->
<div id="sidebar" class="sidebar">
  <div class="sidebar-header">
    <img src="/zikopanel/include/images/BIMA.png" alt="BIMA Logo">
    <div class="brand-text">BIMA Cloud Panel</div>
  </div>
  
  <ul class="nav flex-column">
    <li class="nav-item" id="dashboard-menu-item">
      <a class="nav-link" href="/zikopanel/dashboard.php">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
      </a>
    </li>
    
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="pesanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-cart-plus"></i>
        <span>Pesan Aplikasi</span>
      </a>
      <ul class="dropdown-menu" aria-labelledby="pesanDropdown">
        <li><a class="dropdown-item" href="/zikopanel/abseno.php">
          <i class="bi bi-clock"></i> Abseno
        </a></li>
        <li><a class="dropdown-item" href="/zikopanel/order.php">
          <i class="bi bi-gear"></i> BIMA GEN 3
        </a></li>
        <li><a class="dropdown-item" href="/zikopanel/wacs.php">
          <i class="bi bi-chat-dots"></i> WACS
        </a></li>
      </ul>
    </li>
    
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="tabelDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-table"></i>
        <span>Data Tabel</span>
      </a>
      <ul class="dropdown-menu" aria-labelledby="tabelDropdown">
        <li><a class="dropdown-item" href="/zikopanel/include/tables/abseno-table.php">
          <i class="bi bi-list-ul"></i> Tabel Abseno
        </a></li>
        <li><a class="dropdown-item" href="/zikopanel/include/tables/order-table.php">
          <i class="bi bi-list-ul"></i> Tabel BIMA GEN 3
        </a></li>
        <li><a class="dropdown-item" href="/zikopanel/include/tables/wacs-table.php">
          <i class="bi bi-list-ul"></i> Tabel WACS
        </a></li>
      </ul>
    </li>
    
    <li class="nav-item">
      <a class="nav-link" href="/zikopanel/billing.php">
        <i class="bi bi-receipt"></i>
        <span>Billing Info</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link" href="/zikopanel/video.php">
        <i class="bi bi-play-circle"></i>
        <span>Video Tutorial</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link" href="/zikopanel/download.php">
        <i class="bi bi-download"></i>
        <span>Download Area</span>
      </a>
    </li>
  </ul>
</div>

<!-- Sidebar Overlay for Mobile -->
<div id="sidebarOverlay" class="sidebar-overlay"></div>

<script>
  // Cek role pengguna dan sembunyikan menu Dashboard jika bukan admin
  document.addEventListener('DOMContentLoaded', function() {
    const role = localStorage.getItem('role');
    if (role !== 'admin') {
      const dashboardMenuItem = document.getElementById('dashboard-menu-item');
      if (dashboardMenuItem) {
        dashboardMenuItem.style.display = 'none';
      }
    }
  });
</script>