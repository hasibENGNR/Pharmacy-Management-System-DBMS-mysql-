<?php
session_start();

// Prevent cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Pms";
$conn = new mysqli($servername, $username, $password, $dbname);

// If connection fails
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST['email']);
  $pass = trim($_POST['password']);
  $role = trim($_POST['role']);

  // check if any field empty
  if ($email == "" || $pass == "" || $role == "") {
    echo "<script>alert('Please fill in all fields');</script>";
  } else {
    // check duplicate email
    $check = $conn->prepare("SELECT * FROM login WHERE Email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
      echo "<script>alert('Account already exists!');</script>";
    } else {
      // insert new record
      $stmt = $conn->prepare("INSERT INTO login (Email, Password, Role) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $email, $pass, $role);

      if ($stmt->execute()) {
        echo "<script>alert('Account created successfully! Redirecting to login...'); window.location='index.php';</script>";
      } else {
        echo "<script>alert('Error creating account. Try again.');</script>";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - Pharmacy Management</title>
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
  <button id="themeToggle">
    <i class="bi bi-moon"></i>
  </button>

  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow-lg" style="width: 380px;">
      <h4 class="text-center mb-3">Create Account</h4>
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
            <option value="Manager">Manager</option>
            <option value="Salesman">Salesman</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        <p class="text-center mt-3">Already have an account? <a href="index.php">Login</a></p>
      </form>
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
