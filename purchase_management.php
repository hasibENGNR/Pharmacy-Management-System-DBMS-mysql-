<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}
include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Add new purchase
if(isset($_POST['add_purchase'])){
    $employee_id = $_POST['employee_id'];
    $item_id = $_POST['item_id'];
    $item_type = $_POST['item_type'];
    $cus_id = $_POST['cus_id'];
    $purchase_date = $_POST['purchase_date'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO Buy (Employee_id, Item_id, Item_type, Cus_id, Purchase_date, Quantity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisiis", $employee_id, $item_id, $item_type, $cus_id, $purchase_date, $quantity);
    $stmt->execute();
    $stmt->close();
    header("Location: purchase_management.php");
}

// Fetch all purchases
$sql = "SELECT b.Employee_id, e.Employee_name, b.Item_id, b.Item_type, c.Cus_name, b.Purchase_date, b.Quantity
        FROM Buy b
        JOIN Employee e ON b.Employee_id = e.Employee_id
        JOIN Customer c ON b.Cus_id = c.Cus_id
        ORDER BY b.Purchase_date DESC";
$result = $conn->query($sql);

// Fetch employees and customers for dropdown
$employees = $conn->query("SELECT Employee_id, Employee_name FROM Employee");
$customers = $conn->query("SELECT Cus_id, Cus_name FROM Customer");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Purchase Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Purchase Management</h2>

    <!-- Add Purchase Form -->
    <div class="card p-3 mb-4">
        <h5>Add New Purchase</h5>
        <form method="POST">
            <div class="row">
                <div class="col-md-2 mb-2">
                    <select name="employee_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        <?php while($row = $employees->fetch_assoc()){
                            echo "<option value='{$row['Employee_id']}'>{$row['Employee_name']}</option>";
                        } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2"><input type="number" name="item_id" class="form-control" placeholder="Item ID" required></div>
                <div class="col-md-2 mb-2">
                    <select name="item_type" class="form-control" required>
                        <option value="Medicine">Medicine</option>
                        <option value="Product">Product</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select name="cus_id" class="form-control" required>
                        <option value="">Select Customer</option>
                        <?php while($row = $customers->fetch_assoc()){
                            echo "<option value='{$row['Cus_id']}'>{$row['Cus_name']}</option>";
                        } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2"><input type="date" name="purchase_date" class="form-control" required></div>
                <div class="col-md-2 mb-2"><input type="number" name="quantity" class="form-control" placeholder="Quantity" required></div>
            </div>
            <button type="submit" name="add_purchase" class="btn btn-primary mt-2">Add Purchase</button>
        </form>
    </div>

    <!-- Purchases Table -->
    <div class="card p-3">
        <h5>All Purchases</h5>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Employee</th>
                    <th>Item ID</th>
                    <th>Type</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>{$row['Employee_name']}</td>
                        <td>{$row['Item_id']}</td>
                        <td>{$row['Item_type']}</td>
                        <td>{$row['Cus_name']}</td>
                        <td>{$row['Purchase_date']}</td>
                        <td>{$row['Quantity']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No purchases found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
