<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body {
      background: #f6f8fa;
      font-family: 'Montserrat', Arial, sans-serif;
    }
    .card-modern {
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.07);
      border: none;
      max-width: 480px;
      margin: 48px auto;
    }
    .btn-success, .btn-primary {
      border-radius: 10px;
      font-weight: 700;
      font-size: 1.1rem;
      width: 100%;
      margin-bottom: 10px;
    }
    .btn-danger {
      border-radius: 10px;
      font-weight: 700;
      font-size: 1.1rem;
      width: 100%;
    }
    .card-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #232526;
      margin-bottom: 0.5rem;
    }
    .card-header {
      background: #f8f9fa;
      border-bottom: 1px solid #e5e5e5;
      border-radius: 18px 18px 0 0;
      font-size: 1.3rem;
      font-weight: 700;
      color: #232526;
    }
    ul {
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">
      <a href="dashboard.php" class="btn btn-outline-primary">← Kembali ke Dashboard</a>
      <h1 class="fw-bold text-center flex-grow-1">Pembayaran</h1>
      <div style="width: 120px;"></div> <!-- Spacer untuk balance -->
    </div>
    <div class="card card-modern">
      <div class="card-header">Detail Pembayaran</div>
      <div class="card-body">
        <div id="detailPembayaran">
          <!-- Detail pembayaran akan diisi oleh JS -->
        </div>
        <button class="btn btn-primary mt-3" onclick="cetakInvoice()"><i class="bi bi-printer"></i> Cetak Invoice</button>
        <button class="btn btn-success mt-2" onclick="konfirmasiPembayaran()">Konfirmasi Pembayaran</button>
        <button class="btn btn-danger mt-2" onclick="window.location.href='order.php'">Kembali ke Form Order</button>
      </div>
    </div>
  </div>
  <script>
    // Fungsi untuk mendapatkan parameter dari URL
    function getUrlParameter(name) {
      name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
      var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
      var results = regex.exec(location.search);
      return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    };
    
    // Ambil ID order dan action dari URL jika ada
    const orderId = getUrlParameter('id');
    const action = getUrlParameter('action');
    
    // Ambil data pembayaran dari localStorage atau fetch dari API jika ada orderId
    let pembayaran = JSON.parse(localStorage.getItem('pembayaran'));
    
    // Jika ada orderId, fetch data dari API
    if (orderId) {
      const token = localStorage.getItem('token');
      if (token) {
        // Fetch order data
        fetch(`api/order.php?id=${orderId}`, {
          headers: {
            'Authorization': 'Bearer ' + token
          }
        })
        .then(response => response.json())
        .then(data => {
          // Buat objek pembayaran dari data order
          pembayaran = {
            bank: 'BCA',
            norek: '1234567890',
            an: 'PT BIMA Cloud',
            total: `Rp ${parseInt(data.setup_price) + parseInt(data.annual_price)}`
          };
          
          // Tampilkan detail pembayaran
          displayPaymentDetails(pembayaran);
          
          // Jika action adalah print, otomatis cetak invoice
          if (action === 'print') {
            setTimeout(() => cetakInvoice(data), 1000);
          }
          
          // Jika action adalah confirm, fokus ke tombol konfirmasi
          if (action === 'confirm') {
            document.querySelector('.btn-success').focus();
          }
        })
        .catch(error => {
          console.error('Error fetching order data:', error);
          document.getElementById('detailPembayaran').innerHTML = '<div class="alert alert-danger">Gagal mengambil data order.</div>';
        });
      } else {
        document.getElementById('detailPembayaran').innerHTML = '<div class="alert alert-danger">Anda harus login terlebih dahulu.</div>';
      }
    } else if (pembayaran) {
      // Tampilkan detail pembayaran dari localStorage
      displayPaymentDetails(pembayaran);
    } else {
      document.getElementById('detailPembayaran').innerHTML = '<div class="alert alert-danger">Data pembayaran tidak ditemukan.</div>';
    }
    
    // Fungsi untuk menampilkan detail pembayaran
    function displayPaymentDetails(data) {
      document.getElementById('detailPembayaran').innerHTML = `
        <p>Silakan transfer pembayaran Anda ke rekening berikut:</p>
        <ul>
          <li>Bank: <b>${data.bank}</b></li>
          <li>Nomor Rekening: <b>${data.norek}</b></li>
          <li>A/N: <b>${data.an}</b></li>
        </ul>
        <p class="mt-3">Total yang harus dibayar: <b>${data.total}</b></p>
      `;
    }
    
    // Fungsi untuk konfirmasi pembayaran
    function konfirmasiPembayaran() {
      alert('Terima kasih, pembayaran Anda akan segera diproses!');
      // Redirect ke halaman instalasi setelah konfirmasi
      setTimeout(() => {
        window.location.href = 'instalasi.php';
      }, 1000);
    }
    
    // Fungsi untuk mencetak invoice
    function cetakInvoice(orderData) {
      // Ambil data pembayaran
      const data = pembayaran;
      if (!data) {
        alert('Data pembayaran tidak ditemukan.');
        return;
      }
      
      // Dapatkan tanggal hari ini untuk invoice
      const today = new Date();
      const formattedDate = today.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
      
      // Buat nomor invoice unik
      const invoiceNumber = 'INV-' + today.getTime().toString().slice(-8);
      
      // Ambil data user
      const userName = localStorage.getItem('nama') || 'Pelanggan';
      
      // Buat konten invoice
      const invoiceContent = `
        <html>
        <head>
          <title>Invoice Pembayaran - BIMA Cloud</title>
          <style>
            body {
              font-family: Arial, sans-serif;
              margin: 0;
              padding: 20px;
              color: #333;
            }
            .invoice-container {
              max-width: 800px;
              margin: 0 auto;
              padding: 30px;
              border: 1px solid #eee;
              box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            }
            .invoice-header {
              display: flex;
              justify-content: space-between;
              margin-bottom: 20px;
              padding-bottom: 20px;
              border-bottom: 1px solid #eee;
            }
            .invoice-title {
              font-size: 28px;
              font-weight: bold;
              color: #0d6efd;
            }
            .invoice-details {
              margin-bottom: 40px;
            }
            .invoice-details-row {
              display: flex;
              justify-content: space-between;
              margin-bottom: 10px;
            }
            .invoice-table {
              width: 100%;
              border-collapse: collapse;
              margin-bottom: 30px;
            }
            .invoice-table th {
              background-color: #f8f9fa;
              text-align: left;
              padding: 12px;
              border-bottom: 1px solid #ddd;
            }
            .invoice-table td {
              padding: 12px;
              border-bottom: 1px solid #eee;
            }
            .invoice-total {
              display: flex;
              justify-content: flex-end;
              margin-top: 30px;
              font-size: 18px;
            }
            .invoice-total-amount {
              font-weight: bold;
              margin-left: 20px;
              color: #0d6efd;
            }
            .invoice-notes {
              margin-top: 40px;
              font-size: 14px;
              color: #777;
            }
            .text-right {
              text-align: right;
            }
            .footer {
              margin-top: 50px;
              text-align: center;
              font-size: 14px;
              color: #777;
            }
            @media print {
              .no-print {
                display: none;
              }
              body {
                padding: 0;
              }
              .invoice-container {
                box-shadow: none;
                border: none;
              }
            }
          </style>
        </head>
        <body>
          <div class="invoice-container">
            <div class="invoice-header">
              <div>
                <div class="invoice-title">BIMA Cloud</div>
                <div>Invoice Pembayaran</div>
              </div>
              <div>
                <div><strong>Invoice #:</strong> ${invoiceNumber}</div>
                <div><strong>Tanggal:</strong> ${formattedDate}</div>
              </div>
            </div>
            
            <div class="invoice-details">
              <div class="invoice-details-row">
                <div>
                  <strong>Ditagihkan kepada:</strong><br>
                  ${userName}<br>
                </div>
                <div>
                  <strong>Metode Pembayaran:</strong><br>
                  Transfer Bank<br>
                  ${data.bank}<br>
                  ${data.norek}<br>
                  A/N: ${data.an}
                </div>
              </div>
            </div>
            
            <table class="invoice-table">
              <thead>
                <tr>
                  <th>Deskripsi</th>
                  <th class="text-right">Jumlah</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Pembayaran BIMA Cloud</td>
                  <td class="text-right">${data.total}</td>
                </tr>
              </tbody>
            </table>
            
            <div class="invoice-total">
              <div>Total:</div>
              <div class="invoice-total-amount">${data.total}</div>
            </div>
            
            <div class="invoice-notes">
              <strong>Catatan:</strong><br>
              Terima kasih atas pembayaran Anda.
            </div>
            
            <div class="footer">
              BIMA Cloud - Solusi Bisnis Digital Anda<br>
              Hubungi kami: support@bimacloud.com | +62 821-4447-1727
            </div>
          </div>
          
          <div class="no-print" style="text-align: center; margin-top: 30px;">
            <button onclick="window.print()" style="padding: 10px 20px; background: #0d6efd; color: white; border: none; border-radius: 5px; cursor: pointer;">
              Cetak Sekarang
            </button>
            <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
              Tutup
            </button>
          </div>
        </body>
        </html>
      `;
      
      // Buka jendela baru untuk invoice
      const invoiceWindow = window.open('', '_blank', 'width=800,height=600');
      invoiceWindow.document.write(invoiceContent);
      invoiceWindow.document.close();
    }
  </script>
</body>
</html>