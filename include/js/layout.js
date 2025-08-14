// Layout JavaScript - Sidebar & Topbar Functionality

// Initialize layout components
document.addEventListener('DOMContentLoaded', function() {
  initializeSidebar();
  initializeTopbar();
  setActiveNavigation();
  loadUserInfo();
});

// Sidebar functionality
function initializeSidebar() {
  const sidebar = document.getElementById('sidebar');
  const sidebarToggler = document.getElementById('sidebarToggler');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const mainContent = document.querySelector('.main-content');
  
  if (!sidebar || !sidebarToggler) return;
  
  // Toggle sidebar
  sidebarToggler.addEventListener('click', function() {
    toggleSidebar();
  });
  
  // Close sidebar when clicking overlay (mobile)
  if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', function() {
      closeSidebar();
    });
  }
  
  // Close sidebar on escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && sidebar.classList.contains('active')) {
      closeSidebar();
    }
  });
  
  // Handle window resize
  window.addEventListener('resize', function() {
    // Close sidebar on desktop if open
    if (window.innerWidth > 768 && sidebar.classList.contains('active')) {
      closeSidebar();
    }
  });
}

// Toggle sidebar function
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const mainContent = document.querySelector('.main-content');
  
  if (!sidebar) return;
  
  const isActive = sidebar.classList.contains('active');
  
  if (isActive) {
    closeSidebar();
  } else {
    openSidebar();
  }
}

// Open sidebar
function openSidebar() {
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const mainContent = document.querySelector('.main-content');
  const topNavbar = document.querySelector('.top-navbar');
  
  if (sidebar) {
    sidebar.classList.add('active');
  }
  
  if (sidebarOverlay && window.innerWidth <= 991.98) {
    sidebarOverlay.classList.add('active');
  }
  
  if (mainContent) {
    mainContent.classList.add('sidebar-open');
  }
  
  if (topNavbar && window.innerWidth > 991.98) {
    topNavbar.classList.add('sidebar-open');
  }
}

// Close sidebar
function closeSidebar() {
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const mainContent = document.querySelector('.main-content');
  const topNavbar = document.querySelector('.top-navbar');
  
  if (sidebar) {
    sidebar.classList.remove('active');
  }
  
  if (sidebarOverlay) {
    sidebarOverlay.classList.remove('active');
  }
  
  if (mainContent) {
    mainContent.classList.remove('sidebar-open');
  }
  
  if (topNavbar) {
    topNavbar.classList.remove('sidebar-open');
  }
}

// Topbar functionality
function initializeTopbar() {
  // Add scroll effect to topbar
  let lastScrollTop = 0;
  const topbar = document.querySelector('.top-navbar');
  
  if (!topbar) return;
  
  window.addEventListener('scroll', function() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    if (scrollTop > lastScrollTop && scrollTop > 100) {
      // Scrolling down
      topbar.style.transform = 'translateY(-100%)';
    } else {
      // Scrolling up
      topbar.style.transform = 'translateY(0)';
    }
    
    lastScrollTop = scrollTop;
  });
}

// Set active navigation based on current page
function setActiveNavigation() {
  const currentPath = window.location.pathname;
  const navLinks = document.querySelectorAll('.sidebar .nav-link');
  
  navLinks.forEach(link => {
    link.classList.remove('active');
    
    const href = link.getAttribute('href');
    if (href && currentPath.includes(href.split('/').pop())) {
      link.classList.add('active');
      
      // If it's a dropdown item, also activate the parent dropdown
      const dropdownParent = link.closest('.dropdown');
      if (dropdownParent) {
        const dropdownToggle = dropdownParent.querySelector('.dropdown-toggle');
        if (dropdownToggle) {
          dropdownToggle.classList.add('active');
        }
      }
    }
  });
}

// Load user information
function loadUserInfo() {
  const userName = localStorage.getItem('nama') || 'User';
  const userNameElements = document.querySelectorAll('#userName, #userNameMobile');
  
  userNameElements.forEach(element => {
    if (element) {
      element.textContent = userName;
    }
  });
  
  // Check user role and hide dashboard menu if not admin
  const role = localStorage.getItem('role');
  const dashboardMenuItem = document.getElementById('dashboard-menu-item');
  
  if (role !== 'admin' && dashboardMenuItem) {
    dashboardMenuItem.style.display = 'none';
  }
}

// Logout function
function logout() {
  // Show confirmation dialog
  if (confirm('Apakah Anda yakin ingin keluar?')) {
    // Clear local storage
    localStorage.clear();
    
    // Add loading state
    const logoutBtn = document.querySelector('.btn-danger');
    if (logoutBtn) {
      logoutBtn.innerHTML = '<i class="bi bi-arrow-clockwise spin me-1"></i><span class="d-none d-sm-inline">Logging out...</span>';
      logoutBtn.disabled = true;
    }
    
    // Redirect to login page
    setTimeout(() => {
      window.location.href = '/zikopanel/login.php';
    }, 500);
  }
}

// Utility function to check authentication
function checkAuth() {
  const token = localStorage.getItem('token');
  if (!token) {
    window.location.href = '/zikopanel/login.php';
    return false;
  }
  return true;
}

// Utility function to get user role
function getUserRole() {
  return localStorage.getItem('role') || 'user';
}

// Utility function to get user name
function getUserName() {
  return localStorage.getItem('nama') || 'User';
}

// Add CSS for loading animation
if (!document.getElementById('layout-spin-style')) {
  const layoutSpinStyle = document.createElement('style');
  layoutSpinStyle.id = 'layout-spin-style';
  layoutSpinStyle.textContent = `
    .spin {
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
  `;
  document.head.appendChild(layoutSpinStyle);
}

// Export functions for global use
window.toggleSidebar = toggleSidebar;
window.openSidebar = openSidebar;
window.closeSidebar = closeSidebar;
window.logout = logout;
window.checkAuth = checkAuth;
window.getUserRole = getUserRole;
window.getUserName = getUserName;