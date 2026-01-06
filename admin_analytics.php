<?php
include('db_connect.php');

// Fetch counts
$branch = $conn->query("SELECT COUNT(*) AS total FROM Branch")->fetch_assoc()['total'];
$employee = $conn->query("SELECT COUNT(*) AS total FROM Employee")->fetch_assoc()['total'];
$medicine = $conn->query("SELECT COUNT(*) AS total FROM Medicine")->fetch_assoc()['total'];
$customer = $conn->query("SELECT COUNT(*) AS total FROM Customer")->fetch_assoc()['total'];

// Calculate total sales (from Buy table)
$sales = $conn->query("SELECT COUNT(*) AS total FROM Buy")->fetch_assoc()['total'] ?? 0;

// Calculate total revenue (sum of Payment.Pay_amount)
$revenueResult = $conn->query("SELECT SUM(Pay_amount) AS total FROM Payment")->fetch_assoc();
$revenue = $revenueResult['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>System Analytics Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
  background: linear-gradient(135deg, #74ABE2, #5563DE, #E17CFD);
  background-size: 400% 400%;
  animation: gradientShift 10s ease infinite;
  min-height: 100vh;
  color: #fff;
}
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.card {
  border: none;
  border-radius: 20px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
  transition: transform 0.3s, box-shadow 0.3s;
  color: #fff;
}
.card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}
.bg-branch { background: linear-gradient(135deg, #0d6efd, #6610f2); }
.bg-employee { background: linear-gradient(135deg, #20c997, #0dcaf0); }
.bg-medicine { background: linear-gradient(135deg, #ffc107, #fd7e14); }
.bg-customer { background: linear-gradient(135deg, #e83e8c, #fd7e14); }
.bg-sales { background: linear-gradient(135deg, #6f42c1, #d63384); }
.bg-revenue { background: linear-gradient(135deg, #198754, #20c997); }
canvas {
  background: rgba(255,255,255,0.1);
  border-radius: 20px;
  padding: 15px;
}
/* 🔙 Back button style */
.back-btn {
  position: fixed;
  top: 20px;
  left: 25px;
  font-size: 2rem;
  color: white;
  text-decoration: none;
  transition: transform 0.2s, color 0.2s;
  z-index: 1000;
}
.back-btn:hover {
  color: #ffeb3b;
  transform: scale(1.1);
}
</style>
</head>
<body class="p-4">

<!-- 🔙 Top-left back arrow -->
<a href="admin_dashboard.php" class="back-btn">
  <i class="bi bi-arrow-left-circle"></i>
</a>

<div class="container">
  <div class="text-center mb-4">
    <h1 class="fw-bold mb-3">📊 System Analytics Dashboard</h1>
    <p id="datetime" class="lead"></p>
  </div>

  <div class="row text-center g-4">
    <div class="col-md-4">
      <div class="card bg-branch p-4">
        <i class="bi bi-building fs-1"></i>
        <h5>Branches</h5>
        <h2><?= $branch ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-employee p-4">
        <i class="bi bi-people-fill fs-1"></i>
        <h5>Employees</h5>
        <h2><?= $employee ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-medicine p-4">
        <i class="bi bi-capsule fs-1"></i>
        <h5>Medicines</h5>
        <h2><?= $medicine ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-customer p-4">
        <i class="bi bi-person-heart fs-1"></i>
        <h5>Customers</h5>
        <h2><?= $customer ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-sales p-4">
        <i class="bi bi-receipt-cutoff fs-1"></i>
        <h5>Total Sales</h5>
        <h2><?= $sales ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card bg-revenue p-4">
        <i class="bi bi-currency-dollar fs-1"></i>
        <h5>Total Revenue</h5>
        <h2><?= number_format($revenue, 2) ?></h2>
      </div>
    </div>
  </div>

  <!-- Graph Section -->
  <div class="mt-5">
    <h3 class="text-center mb-4">📈 Data Visualization</h3>
    <div class="row g-4">
      <div class="col-md-6">
        <canvas id="countChart"></canvas>
      </div>
      <div class="col-md-6">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
// DateTime updater
function updateDateTime() {
  const now = new Date();
  document.getElementById("datetime").innerText =
    now.toLocaleString('en-US', { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit' });
}
setInterval(updateDateTime, 1000);
updateDateTime();

// Chart.js data
const countData = {
  labels: ['Branches', 'Employees', 'Medicines', 'Customers', 'Sales'],
  datasets: [{
    label: 'Entity Count',
    data: [<?= $branch ?>, <?= $employee ?>, <?= $medicine ?>, <?= $customer ?>, <?= $sales ?>],
    backgroundColor: ['#0d6efd','#20c997','#ffc107','#e83e8c','#6f42c1'],
    borderWidth: 1
  }]
};

const revenueData = {
  labels: ['Total Revenue', 'Sales Count'],
  datasets: [{
    data: [<?= $revenue ?>, <?= $sales ?>],
    backgroundColor: ['#198754', '#6610f2']
  }]
};

// Render charts
new Chart(document.getElementById('countChart'), {
  type: 'bar',
  data: countData,
  options: { responsive: true, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('revenueChart'), {
  type: 'pie',
  data: revenueData,
  options: { responsive: true }
});
</script>
</body>
</html>
