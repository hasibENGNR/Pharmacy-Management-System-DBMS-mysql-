<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'Admin') {
    header("Location: index.php");
    exit();
}

include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// ADD BRANCH
if(isset($_POST['add_branch'])){
    $stmt = $conn->prepare("INSERT INTO Branch (Branch_id, Branch_name, Ph_num, Address, Email, Number_of_Employee, Location_per_Br, Established_date, status, Open, Close, stock_quantity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "issssissssii",
        $_POST['Branch_id'],
        $_POST['Branch_name'],
        $_POST['Ph_num'],
        $_POST['Address'],
        $_POST['Email'],
        $_POST['Number_of_Employee'],
        $_POST['Location_per_Br'],
        $_POST['Established_date'],
        $_POST['status'],
        $_POST['Open'],
        $_POST['Close'],
        $_POST['stock_quantity']
    );
    $stmt->execute();
    header("Location: admin_manage_branches.php");
}

// UPDATE BRANCH
if(isset($_POST['update_branch'])){
    $stmt = $conn->prepare("UPDATE Branch SET Branch_name=?, Ph_num=?, Address=?, Email=?, Number_of_Employee=?, Location_per_Br=?, Established_date=?, status=?, Open=?, Close=?, stock_quantity=? WHERE Branch_id=?");
    $stmt->bind_param(
        "ssssiissssii",
        $_POST['Branch_name'],
        $_POST['Ph_num'],
        $_POST['Address'],
        $_POST['Email'],
        $_POST['Number_of_Employee'],
        $_POST['Location_per_Br'],
        $_POST['Established_date'],
        $_POST['status'],
        $_POST['Open'],
        $_POST['Close'],
        $_POST['stock_quantity'],
        $_POST['Branch_id']
    );
    $stmt->execute();
    header("Location: admin_manage_branches.php");
}

// DELETE BRANCH
if(isset($_GET['delete_id'])){
    $stmt = $conn->prepare("DELETE FROM Branch WHERE Branch_id=?");
    $stmt->bind_param("i", $_GET['delete_id']);
    $stmt->execute();
    header("Location: admin_manage_branches.php");
}

// FETCH BRANCHES
$result = $conn->query("SELECT * FROM Branch");
$branches = [];
if($result){
    while($row = $result->fetch_assoc()){
        $branches[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Branches - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Branches</h2>

    <!-- Add Branch Form -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addForm">Add New Branch</button>
    <div id="addForm" class="collapse mb-4">
        <form method="POST" class="border p-3 rounded">
            <div class="row g-2">
                <div class="col"><input type="number" name="Branch_id" class="form-control" placeholder="Branch ID" required></div>
                <div class="col"><input type="text" name="Branch_name" class="form-control" placeholder="Branch Name" required></div>
                <div class="col"><input type="text" name="Ph_num" class="form-control" placeholder="Phone" required></div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col"><input type="text" name="Address" class="form-control" placeholder="Address" required></div>
                <div class="col"><input type="email" name="Email" class="form-control" placeholder="Email"></div>
                <div class="col"><input type="number" name="Number_of_Employee" class="form-control" placeholder="Number of Employees" required></div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col"><input type="text" name="Location_per_Br" class="form-control" placeholder="Location"></div>
                <div class="col"><input type="date" name="Established_date" class="form-control" placeholder="Established Date"></div>
                <div class="col"><input type="text" name="status" class="form-control" placeholder="Status" value="Active"></div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col"><input type="time" name="Open" class="form-control" placeholder="Open"></div>
                <div class="col"><input type="time" name="Close" class="form-control" placeholder="Close"></div>
                <div class="col"><input type="number" name="stock_quantity" class="form-control" placeholder="Stock Quantity" value="0"></div>
            </div>
            <button type="submit" name="add_branch" class="btn btn-success mt-3">Add Branch</button>
        </form>
    </div>

    <!-- Branch Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Email</th>
                <th>Employees</th>
                <th>Location</th>
                <th>Status</th>
                <th>Open</th>
                <th>Close</th>
                <th>Stock Qty</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($branches as $br): ?>
            <tr>
                <td><?= $br['Branch_id'] ?></td>
                <td><?= htmlspecialchars($br['Branch_name']) ?></td>
                <td><?= htmlspecialchars($br['Ph_num']) ?></td>
                <td><?= htmlspecialchars($br['Address']) ?></td>
                <td><?= htmlspecialchars($br['Email']) ?></td>
                <td><?= $br['Number_of_Employee'] ?></td>
                <td><?= htmlspecialchars($br['Location_per_Br']) ?></td>
                <td><?= htmlspecialchars($br['status']) ?></td>
                <td><?= $br['Open'] ?></td>
                <td><?= $br['Close'] ?></td>
                <td><?= $br['stock_quantity'] ?></td>
                <td>
                    <a href="admin_manage_branches.php?delete_id=<?= $br['Branch_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit<?= $br['Branch_id'] ?>">Edit</button>
                </td>
            </tr>

            <!-- Edit Form -->
            <tr class="collapse" id="edit<?= $br['Branch_id'] ?>">
                <td colspan="12">
                    <form method="POST" class="border p-2 rounded">
                        <input type="hidden" name="Branch_id" value="<?= $br['Branch_id'] ?>">
                        <div class="row g-2">
                            <div class="col"><input type="text" name="Branch_name" class="form-control" value="<?= htmlspecialchars($br['Branch_name']) ?>"></div>
                            <div class="col"><input type="text" name="Ph_num" class="form-control" value="<?= htmlspecialchars($br['Ph_num']) ?>"></div>
                            <div class="col"><input type="text" name="Address" class="form-control" value="<?= htmlspecialchars($br['Address']) ?>"></div>
                        </div>
                        <div class="row g-2 mt-2">
                            <div class="col"><input type="email" name="Email" class="form-control" value="<?= htmlspecialchars($br['Email']) ?>"></div>
                            <div class="col"><input type="number" name="Number_of_Employee" class="form-control" value="<?= $br['Number_of_Employee'] ?>"></div>
                            <div class="col"><input type="text" name="Location_per_Br" class="form-control" value="<?= htmlspecialchars($br['Location_per_Br']) ?>"></div>
                        </div>
                        <div class="row g-2 mt-2">
                            <div class="col"><input type="text" name="status" class="form-control" value="<?= htmlspecialchars($br['status']) ?>"></div>
                            <div class="col"><input type="time" name="Open" class="form-control" value="<?= $br['Open'] ?>"></div>
                            <div class="col"><input type="time" name="Close" class="form-control" value="<?= $br['Close'] ?>"></div>
                        </div>
                        <div class="row g-2 mt-2">
                            <div class="col"><input type="number" name="stock_quantity" class="form-control" value="<?= $br['stock_quantity'] ?>"></div>
                        </div>
                        <button type="submit" name="update_branch" class="btn btn-success mt-2">Update Branch</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

   <!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
