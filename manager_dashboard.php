<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager') {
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
<title>Manager Dashboard - Pharmacy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
  --bg-color: #f8f9fa;
  --sidebar-bg: #198754;
  --sidebar-hover: #157347;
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
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.navbar {
  position: fixed;
  top: 0;
  left: 250px;
  right: 0;
  z-index: 1000;
  transition: background 0.3s ease;
}
a.card-link {
  text-decoration: none;
  color: inherit;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
  <h4 class="text-center mb-4">👔 Manager</h4>
  <a href="#" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
  <a href="manage_medicines.php"><i class="bi bi-capsule me-2"></i> Manage Medicines</a>
  <a href="inventory.php"><i class="bi bi-box-seam me-2"></i> Inventory Control</a>
  <a href="purchase_management.php"><i class="bi bi-bag-plus me-2"></i> Purchase Management</a>
  <a href="manage_salesmen.php"><i class="bi bi-people-fill me-2"></i> Manage Salesmen</a>
  <a href="sales_report.php"><i class="bi bi-graph-up me-2"></i> Sales Report (Branch Wise)</a>
  <a href="expense_revenue.php"><i class="bi bi-currency-dollar me-2"></i> Expense & Revenue</a>
  <a href="work_shifts.php"><i class="bi bi-clock me-2"></i> Set Work Shifts</a>
  <a href="logout.php" class="mt-auto text-center"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm p-3">
  <div class="container-fluid d-flex justify-content-between align-items-center">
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

      <!-- Feature Cards -->
      <div class="col-md-4">
        <a href="manage_medicines.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-capsule fs-1 text-success"></i>
            <h5 class="mt-2">Manage Medicines</h5>
            <p>Manage medicines in branch</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="inventory.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-box-seam fs-1 text-primary"></i>
            <h5 class="mt-2">Inventory Control</h5>
            <p>Track stock levels & availability</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="purchase_management.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-bag-plus fs-1 text-warning"></i>
            <h5 class="mt-2">Purchase Management</h5>
            <p>Handle branch purchases</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="manage_salesmen.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-people-fill fs-1 text-info"></i>
            <h5 class="mt-2">Manage Salesmen</h5>
            <p>Assign & track salesmen</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="sales_report.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-graph-up fs-1 text-danger"></i>
            <h5 class="mt-2">Sales Report</h5>
            <p>Branch-wise sales report</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="expense_revenue.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-currency-dollar fs-1 text-success"></i>
            <h5 class="mt-2">Expense & Revenue</h5>
            <p>Track expenses & revenue</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="work_shifts.php" class="card-link">
          <div class="card text-center p-3">
            <i class="bi bi-clock fs-1 text-secondary"></i>
            <h5 class="mt-2">Set Work Shifts</h5>
            <p>Manage employee schedules</p>
          </div>
        </a>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const body = document.body;
const themeBtn = document.getElementById("themeToggle");

// Load saved theme
if(localStorage.getItem("theme") === "dark") {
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
