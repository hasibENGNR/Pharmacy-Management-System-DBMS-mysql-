<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}
include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Get Salesman ID
if(!isset($_GET['id'])){
    header("Location: manage_salesmen.php");
    exit();
}
$id = $_GET['id'];

// Fetch salesman details
$stmt = $conn->prepare("SELECT * FROM Employee WHERE Employee_id=? AND Role='Salesman'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows === 0){
    header("Location: manage_salesmen.php");
    exit();
}
$salesman = $result->fetch_assoc();
$stmt->close();

// Fetch branches
$branches = $conn->query("SELECT Branch_id, Branch_name FROM Branch");

// Update salesman
if(isset($_POST['update_salesman'])){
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

    $stmt = $conn->prepare("UPDATE Employee SET Branch_id=?, Employee_name=?, Dob=?, Employee_NID=?, Bank_account_num=?, Gender=?, Ph_num=?, Email=?, Address=?, Salary=?, Shift_timing=?, Status=? WHERE Employee_id=? AND Role='Salesman'");
    $stmt->bind_param("issssssssdssi", $branch_id, $name, $dob, $nid, $bank_acc, $gender, $ph_num, $email, $address, $salary, $shift, $status, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_salesmen.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Salesman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Edit Salesman</h2>
    <form method="POST" class="card p-3">
        <div class="row">
            <div class="col-md-3 mb-2">
                <select name="branch_id" class="form-control" required>
                    <?php while($row = $branches->fetch_assoc()){
                        $selected = $row['Branch_id'] == $salesman['Branch_id'] ? 'selected' : '';
                        echo "<option value='{$row['Branch_id']}' $selected>{$row['Branch_name']}</option>";
                    } ?>
                </select>
            </div>
            <div class="col-md-3 mb-2"><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($salesman['Employee_name']); ?>" required></div>
            <div class="col-md-2 mb-2"><input type="date" name="dob" class="form-control" value="<?php echo $salesman['Dob']; ?>" required></div>
            <div class="col-md-2 mb-2"><input type="text" name="nid" class="form-control" value="<?php echo htmlspecialchars($salesman['Employee_NID']); ?>" required></div>
            <div class="col-md-2 mb-2"><input type="text" name="bank_acc" class="form-control" value="<?php echo htmlspecialchars($salesman['Bank_account_num']); ?>" required></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-2 mb-2">
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php if($salesman['Gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($salesman['Gender']=='Female') echo 'selected'; ?>>Female</option>
                </select>
            </div>
            <div class="col-md-2 mb-2"><input type="text" name="ph_num" class="form-control" value="<?php echo htmlspecialchars($salesman['Ph_num']); ?>" required></div>
            <div class="col-md-2 mb-2"><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($salesman['Email']); ?>"></div>
            <div class="col-md-3 mb-2"><input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($salesman['Address']); ?>" required></div>
            <div class="col-md-1 mb-2"><input type="number" step="0.01" name="salary" class="form-control" value="<?php echo $salesman['Salary']; ?>" required></div>
            <div class="col-md-2 mb-2"><input type="text" name="shift" class="form-control" value="<?php echo htmlspecialchars($salesman['Shift_timing']); ?>" required></div>
            <div class="col-md-2 mb-2">
                <select name="status" class="form-control" required>
                    <option value="Active" <?php if($salesman['Status']=='Active') echo 'selected'; ?>>Active</option>
                    <option value="Inactive" <?php if($salesman['Status']=='Inactive') echo 'selected'; ?>>Inactive</option>
                </select>
            </div>
        </div>
        <button type="submit" name="update_salesman" class="btn btn-success mt-3">Update Salesman</button>
        <a href="manage_salesmen.php" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
