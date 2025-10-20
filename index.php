<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PASADA - Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/plugins/nprogress/nprogress.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .container {
      display: flex;
      width: 100%;
      max-width: 1200px;
      background: white;
      border-radius: 30px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      min-height: 600px;
    }

    /* LEFT SECTION */
    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
      overflow: hidden;
    }

    .decorative-circle-top {
      position: absolute;
      top: -100px;
      left: -100px;
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .decorative-circle-bottom {
      position: absolute;
      bottom: -150px;
      right: -150px;
      width: 400px;
      height: 400px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .left-content {
      position: relative;
      z-index: 2;
      text-align: center;
      color: white;
    }

    .ride-illustration {
      width: 100%;
      max-width: 400px;
      margin-bottom: 30px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    .left-content h2 {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 15px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .left-content p {
      font-size: 16px;
      opacity: 0.95;
      line-height: 1.6;
    }

    /* RIGHT SECTION */
    .right-section {
      flex: 1;
      padding: 60px 50px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      width: 100%;
      max-width: 400px;
    }

    .back-arrow {
      font-size: 28px;
      color: #666;
      cursor: pointer;
      margin-bottom: 20px;
      display: inline-block;
      transition: transform 0.3s ease;
    }

    .back-arrow:hover {
      transform: translateX(-5px);
      color: #4CAF50;
    }

    .logo {
      font-size: 42px;
      font-weight: 700;
      margin-bottom: 10px;
      text-align: center;
    }

    .logo .pa {
      color: #4CAF50;
    }

    .logo .sada {
      color: #667eea;
    }

    .welcome-title {
      font-size: 28px;
      font-weight: 600;
      color: #333;
      text-align: center;
      margin-bottom: 10px;
    }

    .welcome-subtitle {
      font-size: 14px;
      color: #666;
      text-align: center;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    .form-group {
      margin-bottom: 25px;
    }

    .form-label {
      display: block;
      font-size: 14px;
      font-weight: 500;
      color: #333;
      margin-bottom: 8px;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 15px;
      font-size: 20px;
      pointer-events: none;
    }

    .form-control {
      width: 100%;
      padding: 15px 15px 15px 50px;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s ease;
      font-family: 'Poppins', sans-serif;
    }

    .form-control:focus {
      outline: none;
      border-color: #4CAF50;
      box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      background: none;
      border: none;
      font-size: 20px;
      cursor: pointer;
      padding: 5px;
    }

    .text-danger {
      color: #f44336;
      font-size: 12px;
      display: block;
      margin-top: 5px;
    }

    .forgot-password {
      text-align: right;
      margin-top: 8px;
    }

    .forgot-password a {
      color: #4CAF50;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .forgot-password a:hover {
      color: #45a049;
      text-decoration: underline;
    }

    .btn-login {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
      border: none;
      border-radius: 12px;
      color: white;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
      margin-top: 10px;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .signup-link {
      text-align: center;
      margin-top: 25px;
      font-size: 14px;
      color: #666;
    }

    .signup-link a {
      color: #4CAF50;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .signup-link a:hover {
      color: #45a049;
      text-decoration: underline;
    }



    /* SweetAlert2 Styles */
    .swal2-popup {
      font-family: 'Poppins', sans-serif !important;
      border-radius: 20px !important;
      padding: 30px !important;
    }

    .swal2-title {
      font-size: 24px !important;
      font-weight: 600 !important;
      color: #333 !important;
    }

    .swal2-html-container {
      font-size: 16px !important;
      color: #666 !important;
    }

    .swal2-confirm {
      background-color: #4CAF50 !important;
      border-radius: 12px !important;
      padding: 12px 30px !important;
      font-weight: 500 !important;
    }

    /* RESPONSIVE */
    @media (max-width: 968px) {
      .left-section {
        display: none;
      }

      .container {
        max-width: 500px;
      }

      .right-section {
        padding: 40px 30px;
      }
    }

    @media (max-width: 480px) {
      .right-section {
        padding: 30px 20px;
      }

      .logo {
        font-size: 36px;
      }

      .welcome-title {
        font-size: 24px;
      }
    }
  </style>
  <script src="assets/plugins/nprogress/nprogress.js"></script>
</head>
<body>
  <div class="container">
    <!-- LEFT SECTION -->
    <div class="left-section">
      <div class="decorative-circle-top"></div>
      <div class="decorative-circle-bottom"></div>
      
      <div class="left-content">
        <!-- Animated LOGO1 Image -->
        <img src="assets/images/user/LOGO1.png" alt="PASADA Logo" class="ride-illustration">
        
        <h2>Ride with Comfort</h2>
        <p>Book your ride in seconds.<br>Safe, reliable, and affordable transportation<br>anytime, anywhere.</p>
      </div>
    </div>

    <!-- RIGHT SECTION -->
    <div class="right-section">
      <div class="login-container">
        <div class="back-arrow" onclick="window.history.back()">←</div>
        
        <div class="logo">
          <span class="pa">PA</span><span class="sada">SADA</span>
        </div>

        <h1 class="welcome-title">Welcome Back!</h1>
        <p class="welcome-subtitle">Login to continue your ride-sharing journey</p>

        <form id="signinForm" autocomplete="off">
          <div class="form-group">
            <label class="form-label" for="username">Username or Email</label>
            <div class="input-wrapper">
              <span class="input-icon">👤</span>
              <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                placeholder="Enter username or email"
                required
              />
            </div>
            <span id="usernameError" class="text-danger"></span>
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <div class="input-wrapper">
              <span class="input-icon">🔒</span>
              <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
              />
              <button type="button" class="toggle-password" id="togglePassword">👁️</button>
            </div>
            <span id="passwordError" class="text-danger"></span>
            <div class="forgot-password">
              <a href="forgot-password.php">Forgot Password?</a>
            </div>
          </div>

          <button type="submit" class="btn-login" id="BtnLogin">
            Login
          </button>
        </form>

        <div class="signup-link">
          Don't have an account? 
          <a href="signup_commuter.php">Sign up as Commuter</a> | 
          <a href="signup_driver.php">Sign up as Driver</a>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/plugins/jquery/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js"></script>
  
  <script>
    // NProgress
    if (typeof NProgress !== 'undefined') {
      NProgress.configure({ showSpinner: false });
      NProgress.start();
      document.addEventListener('DOMContentLoaded', function() {
        NProgress.done();
      });
    }

    // Toggle Password
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordField = document.getElementById('password');
      const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField.setAttribute('type', type);
      this.textContent = type === 'password' ? '👁️' : '🙈';
    });

    // Login Form Submit
    document.getElementById('signinForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const username = document.getElementById('username').value;
      const password = document.getElementById('password').value;
      
      // Clear previous errors
      document.getElementById('usernameError').textContent = '';
      document.getElementById('passwordError').textContent = '';
      
      // Show loading
      const submitBtn = document.getElementById('BtnLogin');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = 'Logging in...';
      submitBtn.disabled = true;
      
      // AJAX Login Request
      $.ajax({
        url: 'model/login_api.php',
        method: 'POST',
        data: {
          username: username,
          password: password
        },
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            Swal.fire({
              icon: 'success',
              title: 'Login Successful!',
              text: response.message,
              showConfirmButton: false,
              timer: 1500
            }).then(() => {
              window.location.href = response.redirect;
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Login Failed',
              text: response.message
            });
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
          }
        },
        error: function() {
          Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: 'Unable to connect to server. Please try again.'
          });
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
        }
      });
    });
  </script>
</body>
</html>