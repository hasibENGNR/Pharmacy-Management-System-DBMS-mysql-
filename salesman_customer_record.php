<?php
include 'db_connect.php';

// Fetch memberships for dropdown
$memberships = $conn->query("SELECT Mem_id, Mem_type FROM Membership");

// Add Customer
if (isset($_POST['add_customer'])) {
    $mem_id = $_POST['mem_id'] ?: NULL; // optional
    $name = $_POST['cus_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $phone = $_POST['ph_num'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $registration_date = $_POST['registration_date'];
    $last_purchase_date = $_POST['last_purchase_date'];
    $total_purchase = $_POST['total_purchase'] ?: 0;
    $total_point = $_POST['total_point'] ?: 0;

    $stmt = $conn->prepare("INSERT INTO Customer 
        (Mem_id, Cus_name, Dob, Gender, Ph_num, Email, Address, Registration_date, Last_Purchase_date, Total_purchase, Total_Point) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssdi", $mem_id, $name, $dob, $gender, $phone, $email, $address, $registration_date, $last_purchase_date, $total_purchase, $total_point);
    $stmt->execute();
    echo "<script>alert('✅ Customer added successfully');</script>";
}

// Fetch all customers
$customers = $conn->query("SELECT c.*, m.Mem_type FROM Customer c LEFT JOIN Membership m ON c.Mem_id = m.Mem_id ORDER BY Cus_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white shadow rounded">
    <h2 class="text-center mb-4">👤 Customer Records</h2>

    <!-- Add Customer Form -->
    <form method="POST" class="mb-4">
        <div class="row g-2">
            <div class="col-md-2">
                <select name="mem_id" class="form-select">
                    <option value="">-- Membership --</option>
                    <?php while($m = $memberships->fetch_assoc()): ?>
                        <option value="<?= $m['Mem_id'] ?>"><?= $m['Mem_type'] ?> (ID: <?= $m['Mem_id'] ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="cus_name" class="form-control" placeholder="Name" required>
            </div>
            <div class="col-md-2">
                <input type="date" name="dob" class="form-control" placeholder="DOB" required>
            </div>
            <div class="col-md-1">
                <select name="gender" class="form-select" required>
                    <option value="">Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="ph_num" class="form-control" placeholder="Phone" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
        </div>
        <div class="row g-2 mt-2">
            <div class="col-md-4">
                <input type="text" name="address" class="form-control" placeholder="Address" required>
            </div>
            <div class="col-md-2">
                <input type="date" name="registration_date" class="form-control" placeholder="Reg Date" required>
            </div>
            <div class="col-md-2">
                <input type="date" name="last_purchase_date" class="form-control" placeholder="Last Purchase Date" required>
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="total_purchase" class="form-control" placeholder="Total Purchase" value="0">
            </div>
            <div class="col-md-2">
                <input type="number" name="total_point" class="form-control" placeholder="Total Points" value="0">
            </div>
        </div>
        <button type="submit" name="add_customer" class="btn btn-success w-100 mt-2">Add Customer</button>
    </form>

    <!-- Customer Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Membership</th>
                <th>Name</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>
                <th>Registration Date</th>
                <th>Last Purchase</th>
                <th>Total Purchase</th>
                <th>Total Points</th>
            </tr>
        </thead>
        <tbody>
            <?php while($c = $customers->fetch_assoc()): ?>
            <tr>
                <td><?= $c['Cus_id'] ?></td>
                <td><?= $c['Mem_type'] ?? '-' ?></td>
                <td><?= $c['Cus_name'] ?></td>
                <td><?= $c['Dob'] ?></td>
                <td><?= $c['Gender'] ?></td>
                <td><?= $c['Ph_num'] ?></td>
                <td><?= $c['Email'] ?></td>
                <td><?= $c['Address'] ?></td>
                <td><?= $c['Registration_date'] ?></td>
                <td><?= $c['Last_Purchase_date'] ?></td>
                <td><?= $c['Total_purchase'] ?></td>
                <td><?= $c['Total_Point'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>
</div>
</body>
</html>
