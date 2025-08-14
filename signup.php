<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Sign Up</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="include/css/floating-whatsapp.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
      min-height: 100vh;
    }
    
    .signup-container {
      backdrop-filter: blur(10px);
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      max-width: 800px;
      width: 100%;
      margin: 1rem auto;
    }
    
    .signup-header {
      text-align: center;
      padding: 1.5rem 0;
      position: relative;
    }
    
    .signup-header h1 {
      font-weight: 700;
      color: #333;
      margin-bottom: 0.5rem;
    }
    
    .signup-header p {
      color: #666;
      font-size: 0.95rem;
    }
    
    .signup-form-container {
      display: flex;
      flex-wrap: wrap;
    }
    
    .form-column {
      flex: 1;
      padding: 1.5rem;
      min-width: 300px;
    }
    
    .form-column.left {
      border-right: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .input-group {
      position: relative;
      margin-bottom: 1.5rem;
    }
    
    .input-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: #555;
      font-size: 0.9rem;
    }
    
    .input-group input,
    .input-group textarea {
      width: 100%;
      padding: 12px 15px;
      padding-left: 40px;
      border: none;
      border-radius: 8px;
      background-color: #f0f4ff;
      font-size: 15px;
      transition: all 0.3s;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
      -webkit-appearance: none; /* Fix for iOS styling */
      appearance: none;
    }
    
    .input-group textarea {
      resize: none;
      height: 100px;
    }
    
    .input-group input:focus,
    .input-group textarea:focus {
      outline: none;
      background-color: #fff;
      box-shadow: 0 3px 10px rgba(103, 126, 234, 0.2);
    }
    
    .input-group i {
      position: absolute;
      left: 15px;
      top: 42px;
      transform: translateY(-50%);
      color: #667eea;
      font-size: 16px;
    }
    
    .input-error {
      color: #e53e3e;
      font-size: 0.8rem;
      margin-top: 0.25rem;
      display: none;
    }
    
    .signup-btn {
      background: linear-gradient(to right, #667eea, #764ba2);
      border: none;
      color: white;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(103, 126, 234, 0.4);
      transition: all 0.3s;
      width: 100%;
      margin-top: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .signup-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(103, 126, 234, 0.6);
    }
    
    .signup-btn:active {
      transform: translateY(0);
    }
    
    .toggle-password {
      position: absolute;
      right: 15px;
      top: 42px;
      transform: translateY(-50%);
      color: #667eea;
      cursor: pointer;
    }
    
    .login-link {
      text-align: center;
      margin-top: 1.5rem;
      color: #666;
      font-size: 0.95rem;
      padding-bottom: 1.5rem;
    }
    
    .login-link a {
      color: #667eea;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s;
    }
    
    .login-link a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    
    .progress-container {
      width: 100%;
      height: 5px;
      background: #f0f0f0;
      margin-bottom: 1.5rem;
      border-radius: 5px;
      overflow: hidden;
    }
    
    .progress-bar {
      height: 100%;
      background: linear-gradient(to right, #667eea, #764ba2);
      width: 0;
      transition: width 0.3s ease;
    }
    
    .step-indicator {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1rem;
    }
    
    .step {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      color: #888;
      position: relative;
    }
    
    .step.active {
      background: #667eea;
      color: white;
    }
    
    .step.completed {
      background: #48bb78;
      color: white;
    }
    
    .step-line {
      flex: 1;
      height: 3px;
      background: #f0f0f0;
      margin: 0 10px;
      align-self: center;
    }
    
    .step-line.active {
      background: #667eea;
    }
    
    .form-section {
      display: none;
    }
    
    .form-section.active {
      display: block;
      animation: fadeIn 0.5s ease-out;
    }
    
    .form-nav {
      display: flex;
      justify-content: space-between;
      margin-top: 1.5rem;
    }
    
    .nav-btn {
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .prev-btn {
      background: #f0f4ff;
      color: #667eea;
    }
    
    .next-btn {
      background: #667eea;
      color: white;
    }
    
    .prev-btn:hover {
      background: #e6ebff;
    }
    
    .next-btn:hover {
      background: #5a6eea;
    }
    
    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .signup-container {
      animation: fadeIn 0.6s ease-out;
    }
    
    /* Error styling */
    .error-input {
      background-color: #fff5f5 !important;
      box-shadow: 0 2px 5px rgba(229, 62, 62, 0.2) !important;
    }
    
    .error-message {
      color: #e53e3e;
      font-size: 0.8rem;
      margin-top: 0.25rem;
    }
    
    /* Loading state */
    .loading {
      opacity: 0.7;
      pointer-events: none;
    }
    
    /* Success message */
    .success-message {
      background-color: #f0fff4;
      border-left: 4px solid #48bb78;
      padding: 1rem;
      margin-top: 1rem;
      border-radius: 4px;
      display: flex;
      align-items: flex-start;
    }
    
    .success-message i {
      color: #48bb78;
      font-size: 1.5rem;
      margin-right: 0.75rem;
      margin-top: 0.1rem;
    }
    
    @media (max-width: 480px) {
      .success-message {
        padding: 0.75rem;
      }
      
      .success-message i {
        font-size: 1.25rem;
      }
      
      .success-message span {
        font-size: 0.9rem;
        line-height: 1.4;
      }
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .form-column.left {
        border-right: none;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      }
      
      .signup-container {
        margin: 1rem;
        max-width: calc(100% - 2rem);
      }
      
      .signup-form-container {
        flex-direction: column;
      }
      
      .form-column {
        min-width: 100%;
        padding: 1rem;
      }
      
      .form-nav {
        flex-direction: column;
        gap: 0.75rem;
      }
      
      .nav-btn {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
      }
      
      .step-indicator {
        max-width: 150px;
      }
      
      .signup-header h1 {
        font-size: 1.5rem;
      }
      
      .signup-header p {
        font-size: 0.85rem;
      }
    }
    
    /* Small mobile devices */
    @media (max-width: 480px) {
      .input-group input,
      .input-group textarea {
        font-size: 14px;
        padding: 10px 12px 10px 36px;
      }
      
      .input-group i {
        font-size: 14px;
        left: 12px;
      }
      
      .toggle-password {
        right: 12px;
      }
      
      .signup-header {
        padding: 1rem 0;
      }
      
      .input-group {
        margin-bottom: 1rem;
      }
      
      .input-group label {
        font-size: 0.85rem;
      }
      
      .error-message {
        font-size: 0.75rem;
      }
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen signup-page p-4 py-8">
  <div class="signup-container">
    <div class="signup-header">
      <h1 class="text-2xl">Create Your Account</h1>
      <p>Join our platform and start exploring</p>
      
      <div class="step-indicator mx-auto mt-6" style="max-width: 200px;">
        <div class="step active">1</div>
        <div class="step-line"></div>
        <div class="step">2</div>
      </div>
    </div>
    
    <form id="signupForm">
      <div class="progress-container">
        <div class="progress-bar" style="width: 0%;"></div>
      </div>
      
      <!-- Step 1: Basic Information -->
      <div class="form-section active" id="step1">
        <div class="signup-form-container">
          <div class="form-column">
            <div class="input-group">
              <label for="nama">Nama Lengkap</label>
              <i class="fas fa-user"></i>
              <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required minlength="3">
              <p class="error-message hidden" id="namaError"></p>
            </div>
            
            <div class="input-group">
              <label for="email">Email</label>
              <i class="fas fa-envelope"></i>
              <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required>
              <p class="error-message hidden" id="emailError"></p>
            </div>
          </div>
          
          <div class="form-column">
            <div class="input-group">
              <label for="password">Password</label>
              <i class="fas fa-lock"></i>
              <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
              <span class="toggle-password">
                <i class="far fa-eye"></i>
              </span>
              <p class="error-message hidden" id="passwordError"></p>
            </div>
            
            <div class="input-group">
              <label for="confirmPassword">Konfirmasi Password</label>
              <i class="fas fa-shield-alt"></i>
              <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Ulangi password" required>
              <p class="error-message hidden" id="confirmPasswordError"></p>
            </div>
          </div>
        </div>
        
        <div class="form-nav px-6">
          <div class="hidden sm:block"></div> <!-- Empty div for spacing on larger screens -->
          <button type="button" class="nav-btn next-btn w-full sm:w-auto" id="toStep2">Lanjutkan <i class="fas fa-arrow-right ml-2"></i></button>
        </div>
      </div>
      
      <!-- Step 2: Contact Information -->
      <div class="form-section" id="step2">
        <div class="signup-form-container">
          <div class="form-column">
            <div class="input-group">
              <label for="perusahaan">Nama Perusahaan</label>
              <i class="fas fa-building"></i>
              <input type="text" id="perusahaan" name="perusahaan" placeholder="Masukkan nama perusahaan" required>
              <p class="error-message hidden" id="perusahaanError"></p>
            </div>
            
            <div class="input-group">
              <label for="nohp">Nomor Telepon</label>
              <i class="fas fa-phone"></i>
              <input type="tel" id="nohp" name="nohp" placeholder="Contoh: 08123456789" required pattern="[0-9]{10,13}">
              <p class="error-message hidden" id="nohpError"></p>
            </div>
          </div>
          
          <div class="form-column">
            <div class="input-group">
              <label for="alamat">Alamat Lengkap</label>
              <i class="fas fa-map-marker-alt"></i>
              <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
              <p class="error-message hidden" id="alamatError"></p>
            </div>
          </div>
        </div>
        
        <div class="px-6 mt-4">
          <div class="flex items-start sm:items-center mb-4">
            <input type="checkbox" id="terms" name="terms" class="mr-2 mt-1 sm:mt-0" required>
            <label for="terms" class="text-sm text-gray-600 leading-tight">Saya menyetujui <a href="#" class="text-blue-600 hover:underline">Syarat dan Ketentuan</a> serta <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a></label>
          </div>
          
          <div class="form-nav flex-col sm:flex-row gap-3 sm:gap-0">
            <button type="button" class="nav-btn prev-btn w-full sm:w-auto" id="backToStep1"><i class="fas fa-arrow-left mr-2"></i> Kembali</button>
            <button type="submit" id="submitBtn" class="signup-btn w-full sm:w-auto">
              <span>Daftar Sekarang</span>
              <i class="fas fa-user-plus ml-2"></i>
            </button>
          </div>
        </div>
      </div>
    </form>
    
    <p class="login-link px-4 sm:px-0">Sudah punya akun? <a href="login.php">Login</a></p>
    <p id="signupError" class="text-red-500 text-center mt-2 hidden mx-4 sm:mx-0 text-sm sm:text-base"></p>
    <p id="signupSuccess" class="text-green-500 text-center mt-2 hidden mx-4 sm:mx-0 text-sm sm:text-base"></p>
  </div>
  <script>
    // Multi-step form navigation
    const form = document.getElementById('signupForm');
    const submitBtn = document.getElementById('submitBtn');
    const progressBar = document.querySelector('.progress-bar');
    const steps = document.querySelectorAll('.step');
    const stepLines = document.querySelectorAll('.step-line');
    const formSections = document.querySelectorAll('.form-section');
    let currentStep = 1;
    
    // Step navigation buttons
    document.getElementById('toStep2').addEventListener('click', () => {
      if (validateStep1()) {
        goToStep(2);
      }
    });
    
    document.getElementById('backToStep1').addEventListener('click', () => {
      goToStep(1);
    });
    
    // Password toggle visibility
    document.querySelector('.toggle-password').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = this.querySelector('i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
      }
    });
    
    // Input focus effects
    const inputs = document.querySelectorAll('.input-group input, .input-group textarea, .input-group select');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.querySelector('i').style.color = '#764ba2';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.querySelector('i').style.color = '#667eea';
        validateField(this.id);
      });
    });
    
    // Function to navigate between steps
    function goToStep(step) {
      // Hide all sections
      formSections.forEach(section => {
        section.classList.remove('active');
      });
      
      // Show the current section
      document.getElementById(`step${step}`).classList.add('active');
      
      // Update progress bar
      progressBar.style.width = `${(step - 1) * 100}%`;
      
      // Update step indicators
      steps.forEach((stepEl, index) => {
        if (index + 1 < step) {
          stepEl.classList.add('completed');
          stepEl.classList.remove('active');
          stepEl.innerHTML = '<i class="fas fa-check"></i>';
        } else if (index + 1 === step) {
          stepEl.classList.add('active');
          stepEl.classList.remove('completed');
          stepEl.textContent = step;
        } else {
          stepEl.classList.remove('active', 'completed');
          stepEl.textContent = index + 1;
        }
      });
      
      // Update step line
      if (step > 1) {
        stepLines[0].classList.add('active');
      } else {
        stepLines[0].classList.remove('active');
      }
      
      currentStep = step;
      
      // Scroll to top of form
      document.querySelector('.signup-container').scrollIntoView({ behavior: 'smooth' });
    }
    
    // Error handling functions
    function showError(fieldId, message) {
      const input = document.getElementById(fieldId);
      const error = document.getElementById(fieldId + 'Error');
      
      if (input && error) {
        input.classList.add('error-input');
        error.textContent = message;
        error.classList.remove('hidden');
        
        // Add shake animation
        input.classList.add('shake');
        setTimeout(() => {
          input.classList.remove('shake');
        }, 600);
      }
    }
    
    function clearError(fieldId) {
      const input = document.getElementById(fieldId);
      const error = document.getElementById(fieldId + 'Error');
      
      if (input && error) {
        input.classList.remove('error-input');
        error.classList.add('hidden');
      }
    }
    
    // Field validation
    function validateField(fieldId) {
      const field = document.getElementById(fieldId);
      
      if (!field) return true;
      
      const value = field.value.trim();
      
      switch(fieldId) {
        case 'nama':
          if (!value) {
            showError(fieldId, 'Nama wajib diisi');
            return false;
          } else if (value.length < 3) {
            showError(fieldId, 'Nama minimal 3 karakter');
            return false;
          }
          break;
          
        case 'email':
          if (!value) {
            showError(fieldId, 'Email wajib diisi');
            return false;
          } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            showError(fieldId, 'Format email tidak valid');
            return false;
          }
          break;
          
        case 'password':
          if (!value) {
            showError(fieldId, 'Password wajib diisi');
            return false;
          } else if (value.length < 6) {
            showError(fieldId, 'Password minimal 6 karakter');
            return false;
          }
          break;
          
        case 'confirmPassword':
          const password = document.getElementById('password').value;
          if (!value) {
            showError(fieldId, 'Konfirmasi password wajib diisi');
            return false;
          } else if (value !== password) {
            showError(fieldId, 'Password tidak cocok');
            return false;
          }
          break;
          
        case 'perusahaan':
          if (!value) {
            showError(fieldId, 'Nama perusahaan wajib diisi');
            return false;
          }
          break;
          
        case 'nohp':
          if (!value) {
            showError(fieldId, 'Nomor telepon wajib diisi');
            return false;
          } else if (!/^[0-9]{10,13}$/.test(value)) {
            showError(fieldId, 'Nomor telepon harus 10-13 digit angka');
            return false;
          }
          break;
          
        case 'alamat':
          if (!value) {
            showError(fieldId, 'Alamat wajib diisi');
            return false;
          }
          break;
      }
      
      clearError(fieldId);
      return true;
    }
    
    // Validate step 1 fields
    function validateStep1() {
      const fields = ['nama', 'email', 'password', 'confirmPassword'];
      let isValid = true;
      
      fields.forEach(field => {
        if (!validateField(field)) {
          isValid = false;
        }
      });
      
      return isValid;
    }
    
    // Validate step 2 fields
    function validateStep2() {
      const fields = ['perusahaan', 'nohp', 'alamat'];
      let isValid = true;
      
      fields.forEach(field => {
        if (!validateField(field)) {
          isValid = false;
        }
      });
      
      return isValid;
    }
    
    // Form submission
    form.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      // Validate all required fields
      const requiredFields = ['nama', 'email', 'password', 'perusahaan', 'nohp', 'alamat'];
      let isValid = true;
      
      requiredFields.forEach(field => {
        if (!validateField(field)) {
          isValid = false;
        }
      });
      
      // Check terms checkbox
      if (!document.getElementById('terms').checked) {
        alert('Anda harus menyetujui Syarat dan Ketentuan serta Kebijakan Privasi');
        isValid = false;
      }
      
      if (!isValid) return;
      
      // Reset messages
      document.getElementById('signupError').classList.add('hidden');
      document.getElementById('signupSuccess').classList.add('hidden');
      
      // Show loading state
      const originalBtnContent = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
      submitBtn.disabled = true;
      
      try {
        // Prepare data for submission
        const formData = {
          nama: document.getElementById('nama').value,
          email: document.getElementById('email').value,
          password: document.getElementById('password').value,
          perusahaan: document.getElementById('perusahaan').value,
          nohp: document.getElementById('nohp').value,
          alamat: document.getElementById('alamat').value
        };
        
        const res = await fetch('api/signup.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(formData)
        });
        
        const data = await res.json();
        
        if (data.success) {
          // Show success animation
          submitBtn.innerHTML = '<i class="fas fa-check"></i> Berhasil!';
          submitBtn.style.backgroundColor = '#48bb78';
          
          // Display success message
          const successMsg = document.getElementById('signupSuccess');
          successMsg.innerHTML = '<div class="success-message"><i class="fas fa-check-circle"></i><span>Pendaftaran berhasil! Anda akan dialihkan ke halaman login.</span></div>';
          successMsg.classList.remove('hidden');
          
          // Reset form
          form.reset();
          
          // Redirect after delay
          setTimeout(() => { 
            window.location.href = 'login.php'; 
          }, 2000);
        } else {
          // Show error
          submitBtn.innerHTML = originalBtnContent;
          submitBtn.disabled = false;
          
          const errorMsg = document.getElementById('signupError');
          errorMsg.textContent = data.message || 'Pendaftaran gagal. Silakan coba lagi.';
          errorMsg.classList.remove('hidden');
          
          // Scroll to error message
          errorMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      } catch (error) {
        // Handle network errors
        submitBtn.innerHTML = originalBtnContent;
        submitBtn.disabled = false;
        
        const errorMsg = document.getElementById('signupError');
        errorMsg.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
        errorMsg.classList.remove('hidden');
        
        // Scroll to error message
        errorMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
    
    // Terms and conditions links (placeholder)
    document.querySelectorAll('a[href="#"]').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Dokumen sedang dalam proses pembuatan.');
      });
    });
  </script>
  
  <style>
    /* Additional animations */
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
      20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .shake {
      animation: shake 0.6s cubic-bezier(.36,.07,.19,.97) both;
    }
  </style>
  
  <!-- Floating WhatsApp Icon -->
  <a href="https://wa.me/6282144471727" class="floating-whatsapp" target="_blank">
    <i class="fa fa-whatsapp"></i>
  </a>
</body>
</html>