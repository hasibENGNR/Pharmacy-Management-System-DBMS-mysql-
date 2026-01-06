<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}
include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Handle Add Medicine Form Submission
if(isset($_POST['add_medicine'])){
    $med_name = $_POST['med_name'];
    $b_id = $_POST['b_id'];
    $generic = $_POST['generic'];
    $brand = $_POST['brand'];
    $category = $_POST['category'];
    $mg = $_POST['mg'];
    $prescription = $_POST['prescription'];

    $stmt = $conn->prepare("INSERT INTO Medicine (Med_name, B_id, Generic_name, Brand_name, Category, Mg, prescription_required) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssss", $med_name, $b_id, $generic, $brand, $category, $mg, $prescription);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_medicines.php");
}

// Fetch all medicines
$sql = "SELECT m.Med_name, m.Generic_name, m.Brand_name, m.Category, m.Mg, m.prescription_required,
               b.Batch_name, b.Manfac_date, b.Exp_date, b.Unit_price
        FROM Medicine m
        JOIN Box b ON m.B_id = b.B_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Medicines</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Manage Medicines</h2>

    <!-- Add Medicine Form -->
    <div class="card p-3 mb-4">
        <h5>Add New Medicine</h5>
        <form method="POST">
            <div class="row">
                <div class="col-md-3 mb-2"><input type="text" name="med_name" class="form-control" placeholder="Medicine Name" required></div>
                <div class="col-md-2 mb-2"><input type="number" name="b_id" class="form-control" placeholder="Box ID" required></div>
                <div class="col-md-2 mb-2"><input type="text" name="generic" class="form-control" placeholder="Generic Name" required></div>
                <div class="col-md-2 mb-2"><input type="text" name="brand" class="form-control" placeholder="Brand Name" required></div>
                <div class="col-md-1 mb-2"><input type="text" name="category" class="form-control" placeholder="Category" required></div>
                <div class="col-md-1 mb-2"><input type="text" name="mg" class="form-control" placeholder="Mg" required></div>
                <div class="col-md-1 mb-2">
                    <select name="prescription" class="form-control">
                        <option value="No">No</option>
                        <option value="Yes">Yes</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="add_medicine" class="btn btn-primary mt-2">Add Medicine</button>
        </form>
    </div>

    <!-- Medicine Table -->
    <div class="card p-3">
        <h5>All Medicines</h5>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Medicine</th>
                    <th>Generic</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Mg</th>
                    <th>Prescription</th>
                    <th>Batch</th>
                    <th>Manufacture</th>
                    <th>Expiry</th>
                    <th>Unit Price</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>{$row['Med_name']}</td>
                        <td>{$row['Generic_name']}</td>
                        <td>{$row['Brand_name']}</td>
                        <td>{$row['Category']}</td>
                        <td>{$row['Mg']}</td>
                        <td>{$row['prescription_required']}</td>
                        <td>{$row['Batch_name']}</td>
                        <td>{$row['Manfac_date']}</td>
                        <td>{$row['Exp_date']}</td>
                        <td>{$row['Unit_price']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='10' class='text-center'>No medicines found.</td></tr>";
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
