<?php
include 'db_connect.php'; // ✅ your mysqli connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cus_id = $_POST['cus_id'];
    $branch_id = $_POST['branch_id'];
    $medicine_name = $_POST['medicine_name'];
    $quantity = intval($_POST['quantity']);
    $payment_method = $_POST['payment_method'];

    // ✅ 1. Fetch medicine info & stock
    $sql = "SELECT m.Med_name, bx.B_id, bx.Unit_price, s.Quantity AS stock
            FROM Medicine m
            JOIN Box bx ON m.B_id = bx.B_id
            JOIN Branch_Medicine_Stock s ON bx.B_id = s.B_id
            WHERE m.Med_name = ? AND s.Branch_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $medicine_name, $branch_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if ($quantity > $row['stock']) {
            echo "<script>alert('❌ Not enough stock available!');</script>";
        } else {
            $total_price = $quantity * $row['Unit_price'];

            // ✅ 2. Insert into Buy table
            $employee_id = 1; // For demo; replace with logged-in salesman ID
            $today = date('Y-m-d');

            $buy_stmt = $conn->prepare("INSERT INTO Buy (Employee_id, Item_id, Item_type, Cus_id, Purchase_date, Quantity)
                                        VALUES (?, ?, 'Medicine', ?, ?, ?)");
            $buy_stmt->bind_param("iiisi", $employee_id, $row['B_id'], $cus_id, $today, $quantity);
            $buy_stmt->execute();

            // ✅ 3. Reduce stock
            $update_stock = $conn->prepare("UPDATE Branch_Medicine_Stock SET Quantity = Quantity - ? WHERE Branch_id = ? AND B_id = ?");
            $update_stock->bind_param("iii", $quantity, $branch_id, $row['B_id']);
            $update_stock->execute();

            // ✅ 4. Insert into Payment table
            $pay_id = rand(10000, 99999);
            $pay_stmt = $conn->prepare("INSERT INTO Payment (Pay_id, Cus_id, Pay_date, Pay_amount, Pay_method, Pay_status)
                                        VALUES (?, ?, ?, ?, ?, 'Completed')");
            $pay_stmt->bind_param("iisds", $pay_id, $cus_id, $today, $total_price, $payment_method);
            $pay_stmt->execute();

            echo "<script>alert('✅ Billing successful! Total: $total_price');</script>";
        }
    } else {
        echo "<script>alert('❌ Medicine not found in stock!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Billing & Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white shadow rounded">
    <h2 class="text-center mb-4">💊 Billing & Payment</h2>

    <form method="POST">
    <div class="mb-3">
        <label>Customer ID</label>
        <input type="number" name="cus_id" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Branch ID</label>
        <input type="number" name="branch_id" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Medicine Name</label>
        <input type="text" name="medicine_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Payment Method</label>
        <select name="payment_method" class="form-select" required>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="Mobile Banking">Mobile Banking</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success w-100 mb-2">Confirm Billing</button>
    <!-- Return to Dashboard Button -->
    <a href="salesman_dashboard.php" class="btn btn-primary w-100">⬅ Return to Dashboard</a>
</form>

