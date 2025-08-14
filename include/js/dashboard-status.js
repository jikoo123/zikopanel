/**
 * Dashboard Status Module
 * Handles fetching and displaying status information for the admin dashboard
 * for all applications (ABSENO, BIMA, WACS)
 */

// Function to fetch status data from the API
async function fetchStatusData() {
  try {
    // Gunakan path absolut untuk memastikan API dapat diakses dari mana saja
    const response = await fetch('/zikopanel/api/dashboard_status.php');
    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }
    return await response.json();
  } catch (error) {
    console.error('Error fetching status data:', error);
    return {
      abseno_status: {
        aktif: 0,
        tidak_aktif: 0,
        pending: 0
      },
      order_status: {
        aktif: 0,
        tidak_aktif: 0,
        pending: 0
      },
      wacs_status: {
        aktif: 0,
        tidak_aktif: 0,
        pending: 0
      },
      total_status: {
        aktif: 0,
        tidak_aktif: 0,
        pending: 0
      }
    };
  }
}

// Function to create and render the status summary section
async function renderStatusSummary() {
  // Get the dashboard content container
  const dashboardContent = document.getElementById('dashboardContent');
  if (!dashboardContent) return;
  
  // Check if the status summary section already exists
  let statusSummarySection = document.getElementById('statusSummarySection');
  
  // If it doesn't exist, create it
  if (!statusSummarySection) {
    // Fetch the status data
    const statusData = await fetchStatusData();
    
    // Create the status summary HTML for total status
    const totalStatusHTML = `
      <div id="statusSummarySection" class="status-summary-section animate__animated animate__fadeInUp">
        <h2 class="section-title">Total Pesanan yang Aktif</h2>
        <div class="status-cards">
          <div class="status-card active-status">
            <div class="status-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="status-title">Aktif</div>
            <div class="status-count">${statusData.total_status.aktif}</div>
          </div>
          <div class="status-card inactive-status">
            <div class="status-icon"><i class="bi bi-x-circle-fill"></i></div>
            <div class="status-title">Tidak Aktif</div>
            <div class="status-count">${statusData.total_status.tidak_aktif}</div>
          </div>
          <div class="status-card pending-status">
            <div class="status-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="status-title">Pending</div>
            <div class="status-count">${statusData.total_status.pending}</div>
          </div>
        </div>
      </div>
    `;
    
    // Create HTML for each application's status
    const appsStatusHTML = `
      <div id="appsStatusSection" class="apps-status-section animate__animated animate__fadeInUp">
        <h2 class="section-title">Status Per Aplikasi</h2>
        
        <!-- ABSENO Status -->
        <div class="app-status-container">
          <h3 class="app-title"><img src="../images/ABSENO.png" alt="ABSENO" class="app-icon"> ABSENO</h3>
          <div class="status-cards">
            <div class="status-card active-status">
              <div class="status-icon"><i class="bi bi-check-circle-fill"></i></div>
              <div class="status-title">Aktif</div>
              <div class="status-count">${statusData.abseno_status.aktif}</div>
            </div>
            <div class="status-card inactive-status">
              <div class="status-icon"><i class="bi bi-x-circle-fill"></i></div>
              <div class="status-title">Tidak Aktif</div>
              <div class="status-count">${statusData.abseno_status.tidak_aktif}</div>
            </div>
            <div class="status-card pending-status">
              <div class="status-icon"><i class="bi bi-hourglass-split"></i></div>
              <div class="status-title">Pending</div>
              <div class="status-count">${statusData.abseno_status.pending}</div>
            </div>
          </div>
        </div>
        
        <!-- BIMA Status -->
        <div class="app-status-container">
          <h3 class="app-title"><img src="../images/BIMA.png" alt="BIMA" class="app-icon"> BIMA GEN 3</h3>
          <div class="status-cards">
            <div class="status-card active-status">
              <div class="status-icon"><i class="bi bi-check-circle-fill"></i></div>
              <div class="status-title">Aktif</div>
              <div class="status-count">${statusData.order_status.aktif}</div>
            </div>
            <div class="status-card inactive-status">
              <div class="status-icon"><i class="bi bi-x-circle-fill"></i></div>
              <div class="status-title">Tidak Aktif</div>
              <div class="status-count">${statusData.order_status.tidak_aktif}</div>
            </div>
            <div class="status-card pending-status">
              <div class="status-icon"><i class="bi bi-hourglass-split"></i></div>
              <div class="status-title">Pending</div>
              <div class="status-count">${statusData.order_status.pending}</div>
            </div>
          </div>
        </div>
        
        <!-- WACS Status -->
        <div class="app-status-container">
          <h3 class="app-title"><img src="../images/WACS.png" alt="WACS" class="app-icon"> WACS</h3>
          <div class="status-cards">
            <div class="status-card active-status">
              <div class="status-icon"><i class="bi bi-check-circle-fill"></i></div>
              <div class="status-title">Aktif</div>
              <div class="status-count">${statusData.wacs_status.aktif}</div>
            </div>
            <div class="status-card inactive-status">
              <div class="status-icon"><i class="bi bi-x-circle-fill"></i></div>
              <div class="status-title">Tidak Aktif</div>
              <div class="status-count">${statusData.wacs_status.tidak_aktif}</div>
            </div>
            <div class="status-card pending-status">
              <div class="status-icon"><i class="bi bi-hourglass-split"></i></div>
              <div class="status-title">Pending</div>
              <div class="status-count">${statusData.wacs_status.pending}</div>
            </div>
          </div>
        </div>
      </div>
    `;
    
    // Insert the status summary section after the total users card
    const totalUsersCard = document.querySelector('.total-users-card');
    if (totalUsersCard && totalUsersCard.nextElementSibling) {
      totalUsersCard.insertAdjacentHTML('afterend', totalStatusHTML + appsStatusHTML);
    } else {
      // If total users card doesn't exist, insert at the beginning of dashboard content
      dashboardContent.insertAdjacentHTML('afterbegin', totalStatusHTML + appsStatusHTML);
    }
  }
}

// Initialize the status summary when the document is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Check if user is admin before rendering status summary
  const role = localStorage.getItem('role');
  if (role === 'admin') {
    // Wait a bit for the main dashboard content to load first
    setTimeout(renderStatusSummary, 1000);
  }
});