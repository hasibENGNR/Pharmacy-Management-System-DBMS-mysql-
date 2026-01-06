<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}

include "db_connect.php";

// Fetch payments
$payments = [];
$res = $conn->query("SELECT p.Pay_id, c.Cus_name, e.Branch_id, b.Branch_name, p.Pay_date, p.Pay_amount, p.Pay_method, p.Pay_status
                     FROM Payment p
                     JOIN Customer c ON p.Cus_id=c.Cus_id
                     JOIN Buy buy ON buy.Cus_id=c.Cus_id
                     JOIN Employee e ON buy.Employee_id=e.Employee_id
                     JOIN Branch b ON e.Branch_id=b.Branch_id
                     ORDER BY p.Pay_date DESC");
while($row = $res->fetch_assoc()) $payments[] = $row;

// Total revenue
$total_revenue = $conn->query("SELECT SUM(Pay_amount) as total FROM Payment")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Expense & Revenue</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Expense & Revenue</h2>
    <p><strong>Total Revenue:</strong> $<?= number_format($total_revenue,2) ?></p>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Payment ID</th>
                <th>Customer</th>
                <th>Branch</th>
                <th>Pay Date</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($payments as $p): ?>
            <tr>
                <td><?= $p['Pay_id'] ?></td>
                <td><?= htmlspecialchars($p['Cus_name']) ?></td>
                <td><?= htmlspecialchars($p['Branch_name']) ?></td>
                <td><?= $p['Pay_date'] ?></td>
                <td><?= number_format($p['Pay_amount'],2) ?></td>
                <td><?= htmlspecialchars($p['Pay_method']) ?></td>
                <td><?= htmlspecialchars($p['Pay_status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
