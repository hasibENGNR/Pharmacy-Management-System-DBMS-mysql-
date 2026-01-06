<?php
session_start();
if (!isset($_SESSION['username']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'db_connect.php'; // Make sure this file exists in the same folder

// --- Financial Summaries ---
$total_income = 0;
$total_salary = 0;
$net_profit = 0;

// Total income from payments
$incomeQuery = "SELECT SUM(Pay_amount) AS total_income FROM Payment WHERE Pay_status = 'Completed'";
$incomeResult = $conn->query($incomeQuery);
if ($incomeResult && $incomeResult->num_rows > 0) {
    $total_income = $incomeResult->fetch_assoc()['total_income'] ?? 0;
}

// Total salary expenses from employees
$salaryQuery = "SELECT SUM(Salary) AS total_salary FROM Employee";
$salaryResult = $conn->query($salaryQuery);
if ($salaryResult && $salaryResult->num_rows > 0) {
    $total_salary = $salaryResult->fetch_assoc()['total_salary'] ?? 0;
}

// Net profit (basic estimate)
$net_profit = $total_income - $total_salary;

// All payment records
$paymentQuery = "SELECT Pay_id, Cus_id, Pay_date, Pay_amount, Pay_method, Pay_status FROM Payment ORDER BY Pay_date DESC";
$paymentResult = $conn->query($paymentQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Financial Reports - Pharmacy Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

  <h2 class="text-center mb-4">📊 Financial Reports</h2>

  <!-- Summary Cards -->
  <div class="row text-center mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm p-3 bg-success text-white">
        <h5>Total Income</h5>
        <h3>৳ <?= number_format($total_income, 2) ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm p-3 bg-danger text-white">
        <h5>Total Salary (Expenses)</h5>
        <h3>৳ <?= number_format($total_salary, 2) ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm p-3 bg-primary text-white">
        <h5>Net Profit</h5>
        <h3>৳ <?= number_format($net_profit, 2) ?></h3>
      </div>
    </div>
  </div>

  <!-- Payment Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-info text-white">
      <h5 class="mb-0">Payment History</h5>
    </div>
    <div class="card-body p-0">
      <?php if ($paymentResult && $paymentResult->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Customer ID</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Method</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $paymentResult->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['Pay_id']) ?></td>
              <td><?= htmlspecialchars($row['Cus_id']) ?></td>
              <td><?= htmlspecialchars($row['Pay_date']) ?></td>
              <td>৳ <?= number_format($row['Pay_amount'], 2) ?></td>
              <td><?= htmlspecialchars($row['Pay_method']) ?></td>
              <td>
                <?php if ($row['Pay_status'] === 'Completed'): ?>
                  <span class="badge bg-success">Completed</span>
                <?php elseif ($row['Pay_status'] === 'Pending'): ?>
                  <span class="badge bg-warning text-dark">Pending</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?= htmlspecialchars($row['Pay_status']) ?></span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <div class="p-3 text-center text-muted">No payment data available.</div>
      <?php endif; ?>
    </div>
  </div>
 <!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>

</div>

</div>
</body>
</html>
