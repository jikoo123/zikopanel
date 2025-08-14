// Sidebar functionality moved to layout.js to avoid duplication
// This file now only contains topbar-specific functions

function initTopbar() {
  // Topbar initialization if needed
  console.log('Topbar initialized');
}

function closeSidebarOnOutsideClick(e) {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggler');
  
  if (sidebar && toggleBtn && !sidebar.contains(e.target) && !toggleBtn.contains(e.target) && sidebar.classList.contains('active')) {
    if (window.closeSidebar) {
      window.closeSidebar();
    }
  }

  function toggleSidebar() {
    sidebar.classList.toggle('active');
    document.body.classList.toggle('sidebar-open');
    
    // Tandai bahwa sidebar telah diubah secara manual
    if (sidebar.classList.contains('active')) {
      document.body.classList.add('sidebar-manually-toggled');
    } else {
      document.body.classList.remove('sidebar-manually-toggled');
    }
  }

  toggleBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    toggleSidebar();
  });

  document.addEventListener('click', closeSidebarOnOutsideClick);

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && sidebar.classList.contains('active')) {
      sidebar.classList.remove('active');
      document.body.classList.remove('sidebar-open');
      document.body.classList.remove('sidebar-manually-toggled');
    }
  });
  
  // Panggil fungsi penyesuaian saat halaman dimuat
  adjustMainContentPadding();
  
  // Panggil fungsi penyesuaian saat ukuran jendela berubah
  window.addEventListener('resize', adjustMainContentPadding);
}

// Fungsi untuk logout
function logout() {
  localStorage.clear();
  window.location.href = '/zikopanel/login.php';
}

// Initialize topbar when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  initTopbar();
});