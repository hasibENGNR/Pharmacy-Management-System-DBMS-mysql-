<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'Admin') {
    header("Location: index.php");
    exit();
}
$username = ucfirst(strstr($_SESSION['username'], '@', true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Pharmacy</title>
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
body.dark { --bg-color:#121212; --sidebar-bg:#1f1f1f; --sidebar-hover:#333; --text-color:#f1f1f1; --card-bg:#1e1e1e; }
body { background-color: var(--bg-color); color: var(--text-color); transition: all 0.3s ease; }
.sidebar { height:100vh; background:var(--sidebar-bg); color:white; position:fixed; width:250px; top:0; left:0; padding-top:60px; }
.sidebar a { color:white; text-decoration:none; display:block; padding:12px 20px; border-radius:8px; transition:0.3s; }
.sidebar a:hover, .sidebar a.active { background: var(--sidebar-hover); }
.content { margin-left:260px; padding:20px; }
.card { border:none; border-radius:1rem; background: var(--card-bg); box-shadow:0 4px 10px rgba(0,0,0,0.1); transition: all 0.3s ease; cursor:pointer; }
.card:hover { transform: scale(1.03); }
.navbar { position:fixed; top:0; left:250px; right:0; z-index:1000; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
  <h4 class="text-center mb-4">👑 Admin</h4>
  <a href="#" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
  <a href="admin_manage_accounts.php"><i class="bi bi-person-lines-fill me-2"></i> Manager & Salesman Accounts</a>
  <a href="admin_manage_branches.php"><i class="bi bi-shop me-2"></i> Manage Branches</a>
  <a href="admin_manage_medicines.php"><i class="bi bi-capsule me-2"></i> Manage Medicines</a>
  <a href="admin_inventory.php"><i class="bi bi-box-seam me-2"></i> Database Inventory Monitoring</a>
  <a href="admin_financial_reports.php"><i class="bi bi-graph-up me-2"></i> View Financial Reports</a>
  <a href="admin_analytics.php"><i class="bi bi-pie-chart-fill me-2"></i> System Analytics Dashboard</a>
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

      <!-- Profile Dropdown -->
      <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="user" width="32" height="32" class="rounded-circle me-2">
          <span><?php echo htmlspecialchars($username); ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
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
      <!-- Cards for Admin Features -->
      <?php
      // Features array: add 'link' for each feature page
      $features = [
        ["icon"=>"bi-person-lines-fill","title"=>"Manager & Salesman Accounts","desc"=>"Manage user accounts","link"=>"admin_manage_accounts.php"],
        ["icon"=>"bi-shop","title"=>"Manage Branches","desc"=>"Add, edit or remove branches","link"=>"admin_manage_branches.php"],
        ["icon"=>"bi-capsule","title"=>"Manage Medicines","desc"=>"Manage medicine records","link"=>"admin_manage_medicines.php"],
        ["icon"=>"bi-box-seam","title"=>"Inventory Monitoring","desc"=>"Track stock & database","link"=>"admin_inventory.php"],
        ["icon"=>"bi-graph-up","title"=>"Financial Reports","desc"=>"View revenues & expenses","link"=>"admin_financial_reports.php"],
        ["icon"=>"bi-pie-chart-fill","title"=>"System Analytics","desc"=>"View system analytics","link"=>"admin_analytics.php"]
      ];

      foreach($features as $f){
        echo '<div class="col-md-4">
                <div class="card text-center p-3" onclick="location.href=\''.$f['link'].'\'">
                  <i class="bi '.$f['icon'].' fs-1 text-primary"></i>
                  <h5 class="mt-2">'.$f['title'].'</h5>
                  <p>'.$f['desc'].'</p>
                </div>
              </div>';
      }
      ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const body = document.body;
const themeBtn = document.getElementById("themeToggle");
if(localStorage.getItem("theme")==="dark"){body.classList.add("dark"); themeBtn.innerHTML='<i class="bi bi-sun"></i>';}
themeBtn.addEventListener("click",()=>{
    body.classList.toggle("dark");
    const isDark = body.classList.contains("dark");
    themeBtn.innerHTML = isDark?'<i class="bi bi-sun"></i>':'<i class="bi bi-moon"></i>';
    localStorage.setItem("theme",isDark?"dark":"light");
});
</script>

</body>
</html>
