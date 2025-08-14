/**
 * Dashboard Active Users Chart Module
 * Handles fetching and displaying active users chart below application status section
 */

// Function to fetch active users data from the API
async function fetchActiveUsersData() {
  try {
    // Gunakan path absolut untuk memastikan API dapat diakses dari mana saja
    const response = await fetch('/zikopanel/api/dashboard.php');
    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }
    return await response.json();
  } catch (error) {
    console.error('Error fetching active users data:', error);
    return {
      apps: [
        { name: 'ABSENO', activeUsers: 0, monthlyData: { labels: [], data: [] } },
        { name: 'BIMA', activeUsers: 0, monthlyData: { labels: [], data: [] } },
        { name: 'WACS', activeUsers: 0, monthlyData: { labels: [], data: [] } }
      ],
      userDistribution: {
        labels: ['ABSENO', 'BIMA', 'WACS'],
        data: [0, 0, 0],
        colors: ['rgba(106, 17, 203, 0.7)', 'rgba(37, 117, 252, 0.7)', 'rgba(25, 135, 84, 0.7)']
      }
    };
  }
}

// Function to create and render the active users chart section
async function renderActiveUsersChart() {
  // Get the dashboard content container
  const dashboardContent = document.getElementById('dashboardContent');
  if (!dashboardContent) return;
  
  // Check if the active users chart section already exists
  let activeUsersChartSection = document.getElementById('activeUsersChartSection');
  
  // If it doesn't exist, create it
  if (!activeUsersChartSection) {
    // Find the apps status section to insert after it
    const appsStatusSection = document.getElementById('appsStatusSection');
    if (!appsStatusSection) return;
    
    // Fetch the active users data
    const userData = await fetchActiveUsersData();
    
    // Create the active users chart HTML
    const activeUsersChartHTML = `
      <div id="activeUsersChartSection" class="active-users-chart-section animate__animated animate__fadeInUp">
        <h2 class="section-title">Grafik Pesanan Aktif per Aplikasi</h2>
        <div class="chart-container">
          <canvas id="activeUsersChart"></canvas>
        </div>
        <div class="chart-container">
          <canvas id="userDistributionChart"></canvas>
        </div>
      </div>
    `;
    
    // Insert the active users chart section after the apps status section
    appsStatusSection.insertAdjacentHTML('afterend', activeUsersChartHTML);
    
    // Initialize the charts
    setTimeout(() => {
      // Create the active users bar chart
      createActiveUsersChart(userData);
      
      // Create the user distribution pie chart
      createUserDistributionChart(userData);
    }, 500);
  }
}

// Function to create the active users bar chart
function createActiveUsersChart(userData) {
  const ctx = document.getElementById('activeUsersChart');
  if (!ctx) return;
  
  // Prepare data for the chart
  const datasets = userData.apps.map(app => {
    const color = app.name === 'ABSENO' ? 'rgba(106, 17, 203, 0.7)' : 
                 app.name === 'BIMA' ? 'rgba(37, 117, 252, 0.7)' : 
                 'rgba(25, 135, 84, 0.7)';
    
    return {
      label: app.name,
      data: app.monthlyData.data,
      backgroundColor: color,
      borderColor: color.replace('0.7', '1'),
      borderWidth: 1,
      borderRadius: 5,
      maxBarThickness: 25
    };
  });
  
  // Create the chart
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: userData.apps[0].monthlyData.labels,
      datasets: datasets
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          labels: {
            font: {
              family: 'Poppins',
              size: 12
            }
          }
        },
        title: {
          display: true,
          text: 'Pesanan Aktif Bulanan',
          font: {
            family: 'Poppins',
            size: 16,
            weight: 'bold'
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            display: true,
            drawBorder: false
          },
          ticks: {
            font: {
              family: 'Poppins',
              size: 12
            }
          }
        },
        x: {
          grid: {
            display: false,
            drawBorder: false
          },
          ticks: {
            font: {
              family: 'Poppins',
              size: 12
            }
          }
        }
      }
    }
  });
}

// Function to create the user distribution pie chart
function createUserDistributionChart(userData) {
  const ctx = document.getElementById('userDistributionChart');
  if (!ctx) return;
  
  // Create the chart
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: userData.userDistribution.labels,
      datasets: [{
        data: userData.userDistribution.data,
        backgroundColor: userData.userDistribution.colors,
        borderColor: userData.userDistribution.colors.map(color => color.replace('0.7', '1')),
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          labels: {
            font: {
              family: 'Poppins',
              size: 12
            }
          }
        },
        title: {
          display: true,
          text: 'Distribusi Pesanan Aktif',
          font: {
            family: 'Poppins',
            size: 16,
            weight: 'bold'
          }
        }
      }
    }
  });
}

// Initialize the active users chart when the document is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Check if user is admin before rendering active users chart
  const role = localStorage.getItem('role');
  if (role === 'admin') {
    // Wait for the status summary to be rendered first
    setTimeout(renderActiveUsersChart, 1500);
  }
});