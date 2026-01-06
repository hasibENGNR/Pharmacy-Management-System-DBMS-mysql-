<?php
include 'db_connect.php';

$date_filter = $_GET['date'] ?? date('Y-m-d');

$sales = $conn->prepare("
    SELECT 
        b.Employee_id,
        e.Employee_name,
        b.Cus_id,
        c.Cus_name,
        b.Item_id,
        b.Item_type,
        SUM(b.Quantity) AS Total_Quantity,
        SUM(b.Quantity * COALESCE(med_unit.Unit_price, p.Price)) AS Total_Amount,
        COALESCE(m.Med_name, p.Products_name) AS Item_Name
    FROM Buy b
    LEFT JOIN Employee e ON b.Employee_id = e.Employee_id
    LEFT JOIN Customer c ON b.Cus_id = c.Cus_id
    LEFT JOIN Medicine m ON b.Item_type = 'Medicine' AND m.B_id = b.Item_id
    LEFT JOIN Box med_unit ON m.B_id = med_unit.B_id
    LEFT JOIN Products p ON b.Item_type = 'Product' AND p.Product_id = b.Item_id
    WHERE b.Purchase_date = ?
    GROUP BY b.Employee_id, b.Item_id, b.Item_type, b.Cus_id
    ORDER BY b.Employee_id, b.Item_type, b.Item_id
");
$sales->bind_param("s", $date_filter);
$sales->execute();
$result = $sales->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Sales Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white shadow rounded">
    <h2 class="text-center mb-4">📊 Daily Sales Summary (<?= htmlspecialchars($date_filter) ?>)</h2>

    <!-- Date Filter -->
    <form method="GET" class="mb-3">
        <input type="date" name="date" value="<?= htmlspecialchars($date_filter) ?>" class="form-control w-25 d-inline-block">
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <!-- Sales Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Employee</th>
                <th>Customer</th>
                <th>Item</th>
                <th>Item Type</th>
                <th>Total Quantity</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Employee_name']) ?></td>
                    <td><?= htmlspecialchars($row['Cus_name']) ?></td>
                    <td><?= htmlspecialchars($row['Item_Name']) ?></td>
                    <td><?= htmlspecialchars($row['Item_type']) ?></td>
                    <td><?= htmlspecialchars($row['Total_Quantity']) ?></td>
                    <td><?= number_format($row['Total_Amount'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No sales found for this date.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="salesman_dashboard.php" class="btn btn-primary mt-3">⬅ Return to Dashboard</a>
</div>
</body>
</html>
