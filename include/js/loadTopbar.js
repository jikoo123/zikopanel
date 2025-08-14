// Function to load topbar
async function loadTopbar() {
  try {
    const response = await fetch('/zikopanel/include/layout/topbar.php');
    const html = await response.text();
    
    // Insert topbar after sidebar
    const sidebar = document.getElementById('sidebar');
    sidebar.insertAdjacentHTML('afterend', html);
    
    // Set user name
    const userName = localStorage.getItem('nama') || 'User';
    const userNameElement = document.getElementById('userName');
    const userNameMobileElement = document.getElementById('userNameMobile');
    
    if (userNameElement) {
      userNameElement.textContent = userName;
    }
    
    if (userNameMobileElement) {
      userNameMobileElement.textContent = userName;
    }
    
    // Initialize topbar functionality after elements are loaded
    const toggleBtn = document.getElementById('sidebarToggler');
    const mainContent = document.querySelector('.main-content');

    if (sidebar && toggleBtn && mainContent) {
      // Check if sidebar should be active by default on desktop
      if (window.innerWidth >= 992) {
        sidebar.classList.add('active');
        document.body.classList.add('sidebar-open');
      }
      
      // Fungsi untuk menyesuaikan layout otomatis berdasarkan status sidebar dan ukuran layar
      function adjustLayoutOnResize() {
        if (window.innerWidth >= 992) {
          // Pada desktop, sidebar aktif secara default
          if (!sidebar.classList.contains('active')) {
            sidebar.classList.add('active');
            document.body.classList.add('sidebar-open');
          }
          // Sesuaikan lebar main content pada desktop
          if (mainContent) {
            mainContent.style.width = 'calc(100% - 220px)';
          }
        } else {
          // Pada mobile, sidebar tidak aktif secara default kecuali ditoggle manual
          if (sidebar.classList.contains('active') && !document.body.classList.contains('sidebar-manually-toggled')) {
            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
          }
          // Sesuaikan lebar main content pada mobile
          if (mainContent) {
            // Jika sidebar aktif pada mobile, konten tetap 100% (overlay)
            mainContent.style.width = '100%';
          }
        }
      }
      
      // Tambahkan event listener untuk resize
      window.addEventListener('resize', adjustLayoutOnResize);

      function closeSidebarOnOutsideClick(e) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target) && 
            sidebar.classList.contains('active') && window.innerWidth < 992) {
          sidebar.classList.remove('active');
          document.body.classList.remove('sidebar-open');
          document.body.classList.remove('sidebar-manually-toggled');
          
          // Reset lebar main content saat sidebar ditutup
          if (mainContent) {
            mainContent.style.width = '100%';
          }
        }
      }

      function toggleSidebar() {
        sidebar.classList.toggle('active');
        document.body.classList.toggle('sidebar-open');
        
        // Tandai bahwa sidebar telah diubah secara manual
        if (sidebar.classList.contains('active')) {
          document.body.classList.add('sidebar-manually-toggled');
          // Sesuaikan lebar main content saat sidebar aktif
          if (mainContent && window.innerWidth >= 992) {
            mainContent.style.width = 'calc(100% - 220px)';
          }
        } else {
          document.body.classList.remove('sidebar-manually-toggled');
          // Reset lebar main content saat sidebar tidak aktif
          if (mainContent) {
            mainContent.style.width = '100%';
          }
        }
      }

      toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleSidebar();
      });

      document.addEventListener('click', closeSidebarOnOutsideClick);

      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('active') && window.innerWidth < 992) {
          sidebar.classList.remove('active');
          document.body.classList.remove('sidebar-open');
          document.body.classList.remove('sidebar-manually-toggled');
          
          // Reset lebar main content saat sidebar ditutup dengan Escape
          if (mainContent) {
            mainContent.style.width = '100%';
          }
        }
      });

      // Handle window resize
      window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
          sidebar.classList.add('active');
          document.body.classList.add('sidebar-open');
          // Pastikan main content menyesuaikan dengan sidebar
          if (mainContent) {
            mainContent.style.width = 'calc(100% - 220px)';
          }
        } else {
          // Pada mobile, hanya hapus kelas active jika tidak ditoggle secara manual
          if (!document.body.classList.contains('sidebar-manually-toggled')) {
            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
            // Reset lebar main content pada mobile
            if (mainContent) {
              mainContent.style.width = '100%';
            }
          }
        }
      });
    } else {
      console.error('Required elements not found for topbar initialization');
    }
  } catch (error) {
    console.error('Error loading topbar:', error);
  }
}

// Fungsi untuk logout
function logout() {
  localStorage.clear();
  window.location.href = '/zikopanel/login.php';
}

// Load topbar when DOM is loaded
document.addEventListener('DOMContentLoaded', loadTopbar);