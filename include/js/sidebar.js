// Sidebar menu items
const menuItems = [
  { name: 'Dashboard', href: '/zikopanel/dashboard.php' },
{ name: 'Pembayaran', href: '/zikopanel/pembayaran.php' },
{ name: 'Login', href: '/zikopanel/login.php' },
{ name: 'Signup', href: '/zikopanel/signup.php' },
{ name: 'Bima Gen3', href: '/zikopanel/bima gen3.php' },
{ name: 'Video', href: '/zikopanel/video.php' },
];

const adminDropdownItems = [
  { name: 'Abseno', href: '/zikopanel/abseno.php' },
{ name: 'Order', href: '/zikopanel/order.php' },
{ name: 'WACS', href: '/zikopanel/wacs.php' },
];

function isAdmin() {
  return localStorage.getItem('role') === 'admin';
}

function createSidebar() {
  return `
    <aside class="fixed top-0 left-0 h-full w-56 bg-gray-800 text-white flex flex-col shadow-lg z-40">
      <div class="p-6 text-2xl font-bold border-b border-gray-700 mb-4 flex justify-between items-center">
        <span>Admin Panel</span>
        <button id="sidebarToggle" class="text-white focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
      <nav class="flex-1">
        <ul class="space-y-2">
          ${isAdmin() ? `
            <li class="relative group">
              <button id="dropdownButton" class="flex items-center justify-between w-full px-6 py-3 rounded hover:bg-gray-700 transition-colors focus:outline-none">
                <span>Data Master</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </button>
              <ul id="dropdownMenu" class="hidden absolute left-0 w-full bg-gray-700 rounded shadow-lg mt-1 z-50">
                ${adminDropdownItems.map(item => `
                  <li><a href="${item.href}" class="block px-6 py-3 hover:bg-gray-600">${item.name}</a></li>
                `).join('')}
              </ul>
            </li>
          ` : ''}
          ${menuItems.map(item => `
            <li><a href="${item.href}" class="block px-6 py-3 rounded hover:bg-gray-700 transition-colors">${item.name}</a></li>
          `).join('')}
        </ul>
      </nav>
    </aside>
  `;
}

function injectSidebar() {
  let sidebar = document.getElementById('sidebar');
  if (!sidebar) {
    sidebar = document.createElement('div');
    sidebar.id = 'sidebar';
    document.body.insertBefore(sidebar, document.body.firstChild);
  }
  sidebar.innerHTML = createSidebar();

  // Dropdown logic (hanya jika admin)
  if (isAdmin()) {
    const dropdownButton = document.getElementById('dropdownButton');
    const dropdownMenu = document.getElementById('dropdownMenu');
    if (dropdownButton && dropdownMenu) {
      dropdownButton.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
      });
    }
  }

  // Hamburger toggle logic
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarElement = sidebar.querySelector('aside');
  const mainContent = document.querySelector('.main-content');
  
  if (sidebarToggle && sidebarElement) {
    sidebarToggle.addEventListener('click', function() {
      sidebarElement.classList.toggle('translate-x-[-100%]');
      if (mainContent) {
        mainContent.classList.toggle('ml-0');
        mainContent.classList.toggle('ml-56');
      }
    });
  }

  // Toggle button logic
  const toggleBtn = document.getElementById('toggleSidebar');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', function() {
      sidebar.classList.toggle('active');
      toggleBtn.classList.toggle('active');
      document.querySelector('.main-content').classList.toggle('sidebar-active');
    });

    // Close sidebar when clicking outside
    document.addEventListener('click', function(e) {
      if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target) && window.innerWidth <= 991) {
        sidebar.classList.remove('active');
        toggleBtn.classList.remove('active');
        document.querySelector('.main-content').classList.remove('sidebar-active');
      }
    });
  }
}

// Initialize sidebar
document.addEventListener('DOMContentLoaded', injectSidebar);