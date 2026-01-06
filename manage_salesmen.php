<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}
include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Add new Salesman
if(isset($_POST['add_salesman'])){
    $branch_id = $_POST['branch_id'];
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $nid = $_POST['nid'];
    $bank_acc = $_POST['bank_acc'];
    $gender = $_POST['gender'];
    $ph_num = $_POST['ph_num'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $salary = $_POST['salary'];
    $shift = $_POST['shift'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO Employee (Branch_id, Employee_name, Dob, Employee_NID, Bank_account_num, Role, Gender, Ph_num, Email, Address, Salary, Shift_timing, Status) VALUES (?, ?, ?, ?, ?, 'Salesman', ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssssssdss", $branch_id, $name, $dob, $nid, $bank_acc, $gender, $ph_num, $email, $address, $salary, $shift, $status);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_salesmen.php");
}

// Delete Salesman
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Employee WHERE Employee_id=$id AND Role='Salesman'");
    header("Location: manage_salesmen.php");
}

// Fetch Salesmen
$salesmen = $conn->query("SELECT * FROM Employee WHERE Role='Salesman' ORDER BY Employee_id ASC");

// Fetch Branches for dropdown
$branches = $conn->query("SELECT Branch_id, Branch_name FROM Branch");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Salesmen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Manage Salesmen</h2>

    <!-- Add Salesman Form -->
    <div class="card p-3 mb-4">
        <h5>Add New Salesman</h5>
        <form method="POST">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <select name="branch_id" class="form-control" required>
                        <option value="">Select Branch</option>
                        <?php while($row = $branches->fetch_assoc()){
                            echo "<option value='{$row['Branch_id']}'>{$row['Branch_name']}</option>";
                        } ?>
                    </select>
                </div>
                <div class="col-md-3 mb-2"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
                <div class="col-md-2 mb-2"><input type="date" name="dob" class="form-control" required></div>
                <div class="col-md-2 mb-2"><input type="text" name="nid" class="form-control" placeholder="NID" required></div>
                <div class="col-md-2 mb-2"><input type="text" name="bank_acc" class="form-control" placeholder="Bank Account" required></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-2 mb-2">
                    <select name="gender" class="form-control" required>
                        <option value="">Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2"><input type="text" name="ph_num" class="form-control" placeholder="Phone" required></div>
                <div class="col-md-2 mb-2"><input type="email" name="email" class="form-control" placeholder="Email"></div>
                <div class="col-md-3 mb-2"><input type="text" name="address" class="form-control" placeholder="Address" required></div>
                <div class="col-md-1 mb-2"><input type="number" step="0.01" name="salary" class="form-control" placeholder="Salary" required></div>
                <div class="col-md-2 mb-2"><input type="text" name="shift" class="form-control" placeholder="Shift" required></div>
                <div class="col-md-2 mb-2">
                    <select name="status" class="form-control" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="add_salesman" class="btn btn-primary mt-2">Add Salesman</button>
        </form>
    </div>

    <!-- Salesmen Table -->
    <div class="card p-3 mb-4">
        <h5>All Salesmen</h5>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Branch</th>
                    <th>Name</th>
                    <th>DOB</th>
                    <th>NID</th>
                    <th>Bank Acc</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Salary</th>
                    <th>Shift</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($salesmen->num_rows > 0){
                while($row = $salesmen->fetch_assoc()){
                    echo "<tr>
                        <td>{$row['Employee_id']}</td>
                        <td>{$row['Branch_id']}</td>
                        <td>{$row['Employee_name']}</td>
                        <td>{$row['Dob']}</td>
                        <td>{$row['Employee_NID']}</td>
                        <td>{$row['Bank_account_num']}</td>
                        <td>{$row['Gender']}</td>
                        <td>{$row['Ph_num']}</td>
                        <td>{$row['Email']}</td>
                        <td>{$row['Address']}</td>
                        <td>{$row['Salary']}</td>
                        <td>{$row['Shift_timing']}</td>
                        <td>{$row['Status']}</td>
                        <td>
                            <a href='edit_salesman.php?id={$row['Employee_id']}' class='btn btn-sm btn-warning mb-1'>Edit</a>
                            <a href='manage_salesmen.php?delete={$row['Employee_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this salesman?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='14' class='text-center'>No salesmen found.</td></tr>";
            }
            ?>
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
