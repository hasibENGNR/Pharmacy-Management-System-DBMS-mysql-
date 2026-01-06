<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
$username = $_SESSION['username'];
$username = strstr($username, '@', true);   
$username = ucfirst($username); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pharmacy Management Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --bg-color: #f8f9fa;
      --sidebar-bg: #0d6efd;
      --sidebar-hover: #0b5ed7;
      --text-color: #000;
      --card-bg: #fff;
    }
    body.dark {
      --bg-color: #121212;
      --sidebar-bg: #1f1f1f;
      --sidebar-hover: #333;
      --text-color: #f1f1f1;
      --card-bg: #1e1e1e;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-color);
      transition: all 0.3s ease;
    }

    .sidebar {
      height: 100vh;
      background: var(--sidebar-bg);
      color: white;
      position: fixed;
      width: 250px;
      top: 0;
      left: 0;
      padding-top: 60px;
      transition: background 0.3s ease;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background: var(--sidebar-hover);
    }

    .content {
      margin-left: 260px;
      padding: 20px;
    }

    .card {
      border: none;
      border-radius: 1rem;
      background: var(--card-bg);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: background 0.3s ease, color 0.3s ease;
    }

    .navbar {
      position: fixed;
      top: 0;
      left: 250px;
      right: 0;
      z-index: 1000;
      transition: background 0.3s ease;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column">
    <h4 class="text-center mb-4">💊 Pharmacy</h4>
    <a href="#" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-shop me-2"></i> Branch</a>
    <a href="#"><i class="bi bi-people-fill me-2"></i> Employee</a>
    <a href="#"><i class="bi bi-person-vcard me-2"></i> Membership</a>
    <a href="#"><i class="bi bi-person-lines-fill me-2"></i> Customer</a>
    <a href="#"><i class="bi bi-bag-check me-2"></i> Buy</a>
    <a href="#"><i class="bi bi-credit-card-2-front me-2"></i> Payment</a>
    <a href="#"><i class="bi bi-capsule me-2"></i> Medicine Box</a>
    <a href="#"><i class="bi bi-person-gear me-2"></i> Admin</a>
    <a href="#"><i class="bi bi-truck me-2"></i> Suppliers</a>
    <a href="#"><i class="bi bi-box-seam me-2"></i> Supplies</a>
    <a href="#"><i class="bi bi-basket2 me-2"></i> Products</a>
    <a href="#"><i class="bi bi-percent me-2"></i> Discount</a>
    <a href="logout.php" class="mt-auto text-center"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-light bg-white shadow-sm p-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Greeting -->
        <h5 class="mb-0">Welcome, <?php echo htmlspecialchars($username); ?> 👋</h5>

        <div class="d-flex align-items-center gap-3">
            <!-- Dark Mode Toggle -->
            <button id="themeToggle" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-moon"></i>
            </button>

            <!-- User Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="user" width="32" height="32" class="rounded-circle me-2">
                    <span><?php echo htmlspecialchars($username); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

  <!-- Main Content -->
  <div class="content mt-5 pt-4">
    <div class="container-fluid">
      <div class="row g-4">

        <!-- Quick Stats Cards -->
        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="bi bi-people fs-1 text-primary"></i>
            <h5 class="mt-2">Customers</h5>
            <h3>1,240</h3>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="bi bi-capsule fs-1 text-success"></i>
            <h5 class="mt-2">Medicines</h5>
            <h3>530</h3>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="bi bi-truck fs-1 text-warning"></i>
            <h5 class="mt-2">Suppliers</h5>
            <h3>42</h3>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="bi bi-currency-dollar fs-1 text-danger"></i>
            <h5 class="mt-2">Total Sales</h5>
            <h3>$18,920</h3>
          </div>
        </div>

      </div>

      <!-- Table Section -->
      <div class="card mt-5">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="bi bi-basket2-fill me-2"></i>Recent Purchases</h5>
        </div>
        <div class="card-body">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Medicine</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>John Doe</td>
                <td>Paracetamol</td>
                <td>10</td>
                <td>$15</td>
                <td><span class="badge bg-success">Paid</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>Jane Smith</td>
                <td>Vitamin C</td>
                <td>5</td>
                <td>$10</td>
                <td><span class="badge bg-warning">Pending</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td>Alex Lee</td>
                <td>Insulin</td>
                <td>2</td>
                <td>$25</td>
                <td><span class="badge bg-success">Paid</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Dark mode toggle
    const body = document.body;
    const themeBtn = document.getElementById("themeToggle");

    // Load saved theme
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
