<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BIMA GEN 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <link href="include/css/layout.css" rel="stylesheet">
  <link href="include/css/style.css" rel="stylesheet">
  <style>
    .dataTables_processing {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 200px;
      margin-left: -100px;
      text-align: center;
      padding: 1em 0;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      border-radius: 4px;
    }

    .loading-spinner {
      display: inline-block;
      width: 1rem;
      height: 1rem;
      border: 2px solid rgba(0, 0, 0, 0.2);
      border-radius: 50%;
      border-top-color: #007bff;
      animation: spin 1s ease-in-out infinite;
      margin: 0 auto 0.5rem;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .btn:disabled {
      cursor: not-allowed;
      opacity: 0.6;
    }
  </style>
</head>
<body>
  <?php include 'include/layout/navbar.php'; ?>
  <?php include 'include/layout/topbar.php'; ?>
  
  <div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="fw-bold">BIMA GEN 3</h2>
        </div>
        <div class="card card-modern p-4">
          <div class="table-responsive">
            <table id="orderTable" class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>ID User</th>
                  <th>Aplikasi</th>
                  <th>Lisensi</th>
                  <th>Qty</th>
                  <th>Setup Price</th>
                  <th>Annual Price</th>
                  <th>Jumlah User</th>
                  <th>Jumlah Toko</th>
                  <th>Status</th>
                  <th>Kode</th>
                  <th>Expired</th>
                  <th>Aksi</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Data</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editForm">
            <input type="hidden" id="editId">
            <div class="mb-3">
              <label for="editIdUser" class="form-label">ID User</label>
              <input type="number" class="form-control" id="editIdUser" required min="1">
            </div>
            <div class="mb-3">
              <label for="editAplikasi" class="form-label">Aplikasi</label>
              <input type="text" class="form-control" id="editAplikasi" required maxlength="100">
            </div>
            <div class="mb-3">
              <label for="editLisensi" class="form-label">Lisensi</label>
              <input type="text" class="form-control" id="editLisensi" required maxlength="50">
            </div>
            <div class="mb-3">
              <label for="editQty" class="form-label">Qty</label>
              <input type="number" class="form-control" id="editQty" required min="1">
            </div>
            <div class="mb-3">
              <label for="editSetupPrice" class="form-label">Setup Price</label>
              <input type="number" class="form-control" id="editSetupPrice" required min="0">
            </div>
            <div class="mb-3">
              <label for="editAnnualPrice" class="form-label">Annual Price</label>
              <input type="number" class="form-control" id="editAnnualPrice" required min="0">
            </div>
            <div class="mb-3">
              <label for="editJumlahUser" class="form-label">Jumlah User</label>
              <input type="number" class="form-control" id="editJumlahUser" required min="1">
            </div>
            <div class="mb-3">
              <label for="editJumlahToko" class="form-label">Jumlah Toko</label>
              <input type="number" class="form-control" id="editJumlahToko" required min="1">
            </div>
            <div class="mb-3">
              <label for="editStatus" class="form-label">Status</label>
              <input type="text" class="form-control" id="editStatus" required maxlength="50">
            </div>
            <div class="mb-3">
              <label for="editKode" class="form-label">Kode</label>
              <input type="text" class="form-control" id="editKode" required maxlength="50">
            </div>
            <div class="mb-3">
              <label for="editExpired" class="form-label">Expired</label>
              <input type="date" class="form-control" id="editExpired" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="saveEditBtn">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
  <script>
    function setLoading(button, isLoading) {
      if (isLoading) {
        button.prop('disabled', true);
        button.html(`<span class="loading-spinner"></span>${button.text()}`);
      } else {
        button.prop('disabled', false);
        button.html(button.text());
      }
    }

    // Initialize DataTable
    const table = $('#orderTable').DataTable({
      processing: true,
      language: {
        processing: '<div class="loading-spinner"></div>Memuat data...'
      },
      serverSide: true,
      ajax: {
        url: 'api/order.php',
        type: 'GET',
        error: function(xhr, error, thrown) {
          console.error('Error:', error);
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          alert('Gagal memuat data: ' + error);
        }
      },
      columns: [
        { data: 'id' },
        { data: 'id_user' },
        { 
          data: 'aplikasi',
          render: function(data) {
            return `<span class='px-2 py-1 rounded bg-yellow-400 text-black'>${data || ''}</span>`;
          }
        },
        { data: 'lisensi' },
        { data: 'qty' },
        { data: 'setup_price' },
        { data: 'annual_price' },
        { data: 'jumlah_user' },
        { data: 'jumlah_toko' },
        { data: 'status' },
        { data: 'kode' },
        { data: 'expired' },
        {
          data: null,
          render: function(data, type, row) {
            return `
              <button class='btn btn-warning btn-sm edit-btn' data-id='${row.id}'>
                <i class='fas fa-edit'></i> Edit
              </button>
              <button class='btn btn-danger btn-sm delete-btn ms-2' data-id='${row.id}'>
                <i class='fas fa-trash'></i> Hapus
              </button>
            `;
          }
        }
      ],
      order: [[0, 'desc']],
      pageLength: 10,
      responsive: true
    });

    // Handle edit button click
    $('#orderTable').on('click', '.edit-btn', function() {
      const button = $(this);
      const id = parseInt(button.data('id'));
      
      setLoading(button, true);
      
      // Fetch current data
      $.ajax({
        url: 'api/order.php',
        type: 'GET',
        data: { id: id },
        success: function(data) {
          // Populate modal fields
          $('#editId').val(data.id);
          $('#editIdUser').val(data.id_user);
          $('#editAplikasi').val(data.aplikasi);
          $('#editLisensi').val(data.lisensi);
          $('#editQty').val(data.qty);
          $('#editSetupPrice').val(data.setup_price);
          $('#editAnnualPrice').val(data.annual_price);
          $('#editJumlahUser').val(data.jumlah_user);
          $('#editJumlahToko').val(data.jumlah_toko);
          $('#editStatus').val(data.status);
          $('#editKode').val(data.kode);
          $('#editExpired').val(data.expired);
          
          // Show modal
          $('#editModal').modal('show');
        },
        error: function(xhr, status, error) {
          console.error('Error:', error);
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          alert('Gagal mengambil data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
        },
        complete: function() {
          setLoading(button, false);
        }
      });
    });

    // Handle save changes button click
    $('#saveEditBtn').click(function() {
      const button = $(this);
      
      // Check HTML5 form validation
      const form = document.getElementById('editForm');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      const id = $('#editId').val();
      const data = {
        id: parseInt(id),
        id_user: parseInt($('#editIdUser').val()) || 0,
        aplikasi: $('#editAplikasi').val().trim(),
        lisensi: $('#editLisensi').val().trim(),
        qty: parseInt($('#editQty').val()) || 0,
        setup_price: parseInt($('#editSetupPrice').val()) || 0,
        annual_price: parseInt($('#editAnnualPrice').val()) || 0,
        jumlah_user: parseInt($('#editJumlahUser').val()) || 0,
        jumlah_toko: parseInt($('#editJumlahToko').val()) || 0,
        status: $('#editStatus').val().trim(),
        kode: $('#editKode').val().trim(),
        expired: $('#editExpired').val().trim()
      };

      // Validate required fields
      const requiredFields = ['id_user', 'aplikasi', 'lisensi', 'qty', 'setup_price', 'annual_price', 'jumlah_user', 'jumlah_toko', 'status', 'kode', 'expired'];
      const missingFields = [];

      requiredFields.forEach(field => {
        if (!data[field] && data[field] !== 0) {
          missingFields.push(field);
        }
      });

      if (missingFields.length > 0) {
        alert('Mohon lengkapi field berikut: ' + missingFields.join(', '));
        return;
      }

      // Validate numeric fields
      if (data.id_user < 1) {
        alert('ID User harus lebih besar dari 0');
        return;
      }
      if (data.qty < 1) {
        alert('Qty harus lebih besar dari 0');
        return;
      }
      if (data.setup_price < 0) {
        alert('Setup Price tidak boleh negatif');
        return;
      }
      if (data.annual_price < 0) {
        alert('Annual Price tidak boleh negatif');
        return;
      }
      if (data.jumlah_user < 1) {
        alert('Jumlah User harus lebih besar dari 0');
        return;
      }
      if (data.jumlah_toko < 1) {
        alert('Jumlah Toko harus lebih besar dari 0');
        return;
      }

      setLoading(button, true);
      
      $.ajax({
        url: 'api/order.php',
        type: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify(data),
        success: function(response) {
          $('#editModal').modal('hide');
          alert('Data berhasil diupdate');
          table.ajax.reload();
        },
        error: function(xhr, status, error) {
          console.error('Error:', error);
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          alert('Gagal mengupdate data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
        },
        complete: function() {
          setLoading(button, false);
        }
      });
    });

    // Handle delete button click
    $('#orderTable').on('click', '.delete-btn', function() {
      const button = $(this);
      const id = parseInt(button.data('id'));
      const row = button.closest('tr');
      const aplikasi = row.find('td:eq(2)').text();
      const lisensi = row.find('td:eq(3)').text();
      
      if (confirm(`Apakah Anda yakin ingin menghapus data ini?\n\nDetail:\nAplikasi: ${aplikasi}\nLisensi: ${lisensi}`)) {
        setLoading(button, true);
        
        $.ajax({
          url: 'api/order.php',
          type: 'DELETE',
          contentType: 'application/json',
          data: JSON.stringify({ id: id }),
          success: function(response) {
            alert('Data berhasil dihapus');
            table.ajax.reload();
          },
          error: function(xhr, status, error) {
            console.error('Error:', error);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
            alert('Gagal menghapus data: ' + (xhr.responseJSON ? xhr.responseJSON.error : error));
          },
          complete: function() {
            setLoading(button, false);
          }
        });
      }
    });
  </script>
  
  <script src="include/js/layout.js"></script>
    </div>
  </div>
</body>
</html>