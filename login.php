<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="include/css/floating-whatsapp.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .login-container {
      backdrop-filter: blur(10px);
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }
    
    .input-group {
      position: relative;
      margin-bottom: 1.5rem;
    }
    
    .input-group input {
      width: 100%;
      padding: 12px 15px;
      padding-left: 45px;
      border: none;
      border-radius: 8px;
      background-color: #f0f4ff;
      font-size: 15px;
      transition: all 0.3s;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
      -webkit-appearance: none; /* Fix for iOS styling */
      appearance: none;
    }
    
    .input-group input:focus {
      outline: none;
      background-color: #fff;
      box-shadow: 0 3px 10px rgba(103, 126, 234, 0.2);
    }
    
    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #667eea;
      font-size: 18px;
    }
    
    .login-btn {
      background: linear-gradient(to right, #667eea, #764ba2);
      border: none;
      color: white;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(103, 126, 234, 0.4);
      transition: all 0.3s;
    }
    
    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(103, 126, 234, 0.6);
    }
    
    .login-btn:active {
      transform: translateY(0);
    }
    
    .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #667eea;
      cursor: pointer;
    }
    
    .brand-logo {
      width: 80px;
      height: 80px;
      margin: 0 auto 1.5rem;
      background-color: #fff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .brand-logo i {
      font-size: 40px;
      color: #667eea;
    }
    
    .login-title {
      font-weight: 700;
      color: #333;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    
    .login-subtitle {
      color: #666;
      text-align: center;
      margin-bottom: 2rem;
      font-size: 0.95rem;
    }
    
    /* Social login section removed as requested */
    
    .forgot-password {
      text-align: right;
      margin-bottom: 1.5rem;
    }
    
    .forgot-password a {
      color: #667eea;
      font-size: 0.9rem;
      text-decoration: none;
      transition: all 0.3s;
    }
    
    .forgot-password a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    
    .signup-link {
      text-align: center;
      margin-top: 1.5rem;
      color: #666;
      font-size: 0.95rem;
    }
    
    .signup-link a {
      color: #667eea;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s;
    }
    
    .signup-link a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    
    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .login-container {
      animation: fadeIn 0.6s ease-out;
    }
    
    /* Responsive adjustments */
    @media (max-width: 480px) {
      .login-container {
        padding: 1.5rem;
      }
      
      .brand-logo {
        width: 70px;
        height: 70px;
        margin-bottom: 1rem;
      }
      
      .brand-logo i {
        font-size: 32px;
      }
      
      .login-title {
        font-size: 1.5rem;
        margin-bottom: 1rem;
      }
      
      .login-subtitle {
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
      }
      
      .input-group {
        margin-bottom: 1rem;
      }
      
      .input-group input {
        font-size: 14px;
        padding: 10px 12px 10px 40px;
      }
      
      .input-group i {
        font-size: 16px;
        left: 12px;
      }
      
      .toggle-password {
        right: 12px;
      }
      
      .forgot-password {
        margin-bottom: 1rem;
      }
      
      .signup-link {
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen login-page p-4">
  <div class="login-container w-full max-w-md p-8">
    <div class="brand-logo">
      <i class="fas fa-user-shield"></i>
    </div>
    <h1 class="login-title text-2xl">Welcome Back</h1>
    <p class="login-subtitle">Please enter your credentials to continue</p>
    
    <form id="loginForm">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" id="username" name="username" placeholder="Email or Username" required>
      </div>
      
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <span class="toggle-password">
          <i class="far fa-eye"></i>
        </span>
      </div>
      
      <div class="forgot-password">
        <a href="#">Forgot Password?</a>
      </div>
      
      <button type="submit" class="login-btn w-full flex items-center justify-center">
        <span>Login</span>
        <i class="fas fa-arrow-right ml-2"></i>
      </button>
    </form>
    
    <!-- Removed social login options as requested -->
    
    <p class="signup-link">Don't have an account? <a href="signup.php">Sign Up</a></p>
    <p id="loginError" class="text-red-500 text-center mt-2 hidden text-sm sm:text-base px-2"></p>
  </div>
  <script>
    // Toggle password visibility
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

    // Add input focus effects
    const inputs = document.querySelectorAll('.input-group input');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.querySelector('i').style.color = '#764ba2';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.querySelector('i').style.color = '#667eea';
      });
    });

    // Login form submission
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      
      // Show loading state
      const loginBtn = this.querySelector('.login-btn');
      const originalBtnContent = loginBtn.innerHTML;
      loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
      loginBtn.disabled = true;
      
      try {
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        
        const res = await fetch('api/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password })
        });
        
        const data = await res.json();
        
        if (data.success) {
          // Show success message with animation
          loginBtn.innerHTML = '<i class="fas fa-check"></i> Success!';
          loginBtn.style.backgroundColor = '#48bb78';
          
          // Store user data
          localStorage.setItem('token', data.token);
          localStorage.setItem('role', data.role);
          localStorage.setItem('nama', data.nama);
          localStorage.setItem('user_id', data.user_id);
          
          // Redirect after short delay for better UX
          setTimeout(() => {
            // Redirect berdasarkan role pengguna
            if (data.role === 'admin') {
              window.location.href = 'dashboard.php'; // Admin diarahkan ke dashboard
            } else {
              window.location.href = 'billing.php'; // User biasa diarahkan ke billing info
            }
          }, 800);
        } else {
          // Show error with shake animation
          const errorElement = document.getElementById('loginError');
          errorElement.textContent = data.message || 'Login gagal';
          errorElement.classList.remove('hidden');
          
          // Add shake animation
          loginBtn.classList.add('shake');
          setTimeout(() => {
            loginBtn.classList.remove('shake');
            loginBtn.innerHTML = originalBtnContent;
            loginBtn.disabled = false;
          }, 600);
        }
      } catch (error) {
        // Handle network errors
        const errorElement = document.getElementById('loginError');
        errorElement.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
        errorElement.classList.remove('hidden');
        
        loginBtn.innerHTML = originalBtnContent;
        loginBtn.disabled = false;
      }
    });
    
    // Social login buttons removed as requested
    
    // Forgot password link (placeholder functionality)
    document.querySelector('.forgot-password a').addEventListener('click', function(e) {
      e.preventDefault();
      alert('Password recovery feature coming soon!');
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