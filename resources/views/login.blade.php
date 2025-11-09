<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Luzi Health Centre</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #545fbcff, #999eceff);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.2);
      width: 380px;
      padding: 30px;
      animation: slideIn 0.8s ease;
    }

    @keyframes slideIn {
      from { transform: translateY(-20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .login-card h3 {
      text-align: center;
      margin-bottom: 20px;
      color: #00007bff;
      font-weight: 600;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-login {
      background: #3032caff;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px;
      width: 100%;
      transition: 0.3s;
    }

    .btn-login:hover {
      background: #2a23adff;
    }

    .register-link {
      text-align: center;
      margin-top: 15px;
    }

    .register-link a {
      color: #2c2a96ff;
      text-decoration: none;
      font-weight: 500;
    }

    .register-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="booking">Booking</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact">Contact</a></li>
           <li class="nav-item"><a class="nav-link active" href="login">login</a></li>
        </ul>
      </div>
  <div class="login-card">
    <h3><i class="fas fa-user-shield me-2"></i>Admin Login</h3>

    <form id="loginForm">
      <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Enter password" required>
      </div>

      <button type="submit" class="btn-login">Login</button>
     
      <div class="register-link">
        <p>Don’t have an account? <a href="register">Register here</a></p>
      </div>
    </form>
  </div>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      // Simple hardcoded login (you can connect it to a database later)
      if (email === 'admin@luzi.com' && password === '12345') {
        alert('Login successful!');
        localStorage.setItem('isAdminLoggedIn', true);
        
        window.location.href = 'dashboard';
      } else {
        alert('Invalid email or password!');
      }
    });
  </script>
</body>
</html>
