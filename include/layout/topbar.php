<!-- Top Navigation Bar -->
<nav class="navbar navbar-expand-lg top-navbar">
  <div class="container-fluid">
    <!-- Sidebar Toggle Button -->
    <button id="sidebarToggler" class="btn" type="button" aria-label="Toggle Sidebar">
      <i class="bi bi-list"></i>
    </button>
    
    <!-- Right Side Navigation -->
    <div class="ms-auto d-flex align-items-center gap-3 user-info">
      <!-- User Profile -->
      <div class="d-flex align-items-center gap-2">
        <img src="/zikopanel/include/images/BIMA.png" alt="Profile" class="user-avatar">
        <div class="d-flex flex-column">
          <span class="fw-semibold d-none d-sm-inline">Welcome, <span class="text-primary" id="userName">User</span></span>
          <span class="fw-semibold d-inline d-sm-none"><span class="text-primary" id="userNameMobile">User</span></span>
        </div>
      </div>
      
      <!-- Navigation Links -->
      <a href="/zikopanel/dashboard.php" class="btn btn-link">
        <i class="bi bi-house-door me-1"></i>
        <span class="d-none d-md-inline">Dashboard</span>
      </a>
      
      <!-- Logout Button -->
      <button class="btn btn-danger btn-sm" onclick="logout()" type="button">
        <i class="bi bi-box-arrow-right me-1"></i>
        <span class="d-none d-sm-inline">Logout</span>
      </button>
    </div>
  </div>
</nav>
