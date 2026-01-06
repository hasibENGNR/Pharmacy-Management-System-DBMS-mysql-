<?php
session_start();

// Prevent caching old sessions
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Pms";
$conn = new mysqli($servername, $username, $password, $dbname);

// ✅ Auto-login using cookies if session expired
if (!isset($_SESSION['username']) && isset($_COOKIE['username']) && isset($_COOKIE['role'])) {
  $_SESSION['username'] = $_COOKIE['username'];
  $_SESSION['role'] = $_COOKIE['role'];
}

// ✅ Redirect logged-in users to their dashboard
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
  $role = strtolower($_SESSION['role']);
  if ($role === 'manager') {
    header("Location: manager_dashboard.php");
    exit();
  } elseif ($role === 'salesman') {
    header("Location: salesman_dashboard.php");
    exit();
  } else {
    header("Location: admin_dashboard.php"); // Admin
    exit();
  }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $role = $_POST['role'];

  $stmt = $conn->prepare("SELECT * FROM login WHERE Email=? AND Password=? AND Role=?");
  $stmt->bind_param("sss", $email, $pass, $role);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['username'] = $row['Email'];
    $_SESSION['role'] = $row['Role'];

    // ✅ Remember Me functionality
    if (isset($_POST['remember'])) {
      setcookie("username", $row['Email'], time() + (86400 * 7), "/"); // 7 days
      setcookie("role", $row['Role'], time() + (86400 * 7), "/"); // 7 days
    }

    $roleLower = strtolower($row['Role']);
    if ($roleLower === 'manager') {
      header("Location: manager_dashboard.php");
      exit();
    } elseif ($roleLower === 'salesman') {
      header("Location: salesman_dashboard.php");
      exit();
    } else {
      header("Location: admin_dashboard.php");
      exit();
    }
  } else {
    $errorMessage = "Invalid email, password, or role. Please try again or sign up below.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Pharmacy Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --bg-color: #f8f9fa;
      --card-bg: #fff;
      --text-color: #000;
      --input-bg: #fff;
      --input-text: #000;
      --btn-bg: #0d6efd;
      --btn-text: #fff;
    }
    body.dark {
      --bg-color: #121212;
      --card-bg: #1e1e1e;
      --text-color: #f1f1f1;
      --input-bg: #2c2c2c;
      --input-text: #f1f1f1;
      --btn-bg: #0d6efd;
      --btn-text: #fff;
    }
    body {
      background-color: var(--bg-color);
      color: var(--text-color);
      transition: all 0.3s ease;
    }
    .card {
      background-color: var(--card-bg);
      color: var(--text-color);
      transition: all 0.3s ease;
    }
    input.form-control, select.form-select {
      background-color: var(--input-bg);
      color: var(--input-text);
      border: 1px solid #ccc;
    }
    button.btn-primary {
      background-color: var(--btn-bg);
      color: var(--btn-text);
      border: none;
    }
    #themeToggle {
      position: absolute;
      top: 10px;
      right: 10px;
      background: none;
      border: none;
      font-size: 1.3rem;
      cursor: pointer;
      color: var(--text-color);
    }
  </style>
</head>
<body>
  <!-- Theme Toggle -->
  <button id="themeToggle"><i class="bi bi-moon"></i></button>

  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow-lg" style="width: 360px; position: relative;">
      <h4 class="text-center mb-3">Login</h4>

      <!-- ✅ Show Bootstrap Alert -->
      <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= $errorMessage ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form action="" method="POST">
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Role</label>
          <select name="role" class="form-select" required>
            <option value="">Select Role</option>
            <option value="Admin">Admin</option>
            <option value="Salesman">Salesman</option>
            <option value="Manager">Manager</option>
          </select>
        </div>
        <div class="mb-3 form-check">
          <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Remember Me</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <!-- ✅ Signup message -->
      <div class="text-center mt-3">
        <p>Don’t have an account? <a href="signup.php" class="text-decoration-none">Sign up here</a>.</p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const body = document.body;
    const themeBtn = document.getElementById("themeToggle");

    if (localStorage.getItem("theme") === "dark") {
      body.classList.add("dark");
      themeBtn.innerHTML = '<i class="bi bi-sun"></i>';
    }

    themeBtn.addEventListener("click", () => {
      body.classList.toggle("dark");
      const isDark = body.classList.contains("dark");
      themeBtn.innerHTML = isDark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon"></i>';
      localStorage.setItem("theme", isDark ? "dark" : "light");
    });
  </script>
</body>
</html>
