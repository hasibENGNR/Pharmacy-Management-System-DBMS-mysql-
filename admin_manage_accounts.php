<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Admin'){
    header("Location: index.php");
    exit();
}

include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// ADD EMPLOYEE
if(isset($_POST['add_employee'])){
    $stmt = $conn->prepare("INSERT INTO Employee (Branch_id, Employee_name, Joining_date, Employee_NID, Bank_account_num, Dob, Role, Gender, Ph_num, Email, Address, Salary, Shift_timing, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "isssssssssssss",
        $_POST['Branch_id'],
        $_POST['Employee_name'],
        $_POST['Joining_date'],
        $_POST['Employee_NID'],
        $_POST['Bank_account_num'],
        $_POST['Dob'],
        $_POST['Role'],
        $_POST['Gender'],
        $_POST['Ph_num'],
        $_POST['Email'],
        $_POST['Address'],
        $_POST['Salary'],
        $_POST['Shift_timing'],
        $_POST['Status']
    );
    $stmt->execute();
}

// UPDATE EMPLOYEE
if(isset($_POST['update_employee'])){
    $stmt = $conn->prepare("UPDATE Employee SET Branch_id=?, Employee_name=?, Joining_date=?, Employee_NID=?, Bank_account_num=?, Dob=?, Role=?, Gender=?, Ph_num=?, Email=?, Address=?, Salary=?, Shift_timing=?, Status=? WHERE Employee_id=?");
    $stmt->bind_param(
        "isssssssssssssi",
        $_POST['Branch_id'],
        $_POST['Employee_name'],
        $_POST['Joining_date'],
        $_POST['Employee_NID'],
        $_POST['Bank_account_num'],
        $_POST['Dob'],
        $_POST['Role'],
        $_POST['Gender'],
        $_POST['Ph_num'],
        $_POST['Email'],
        $_POST['Address'],
        $_POST['Salary'],
        $_POST['Shift_timing'],
        $_POST['Status'],
        $_POST['Employee_id']
    );
    $stmt->execute();
}

// DELETE EMPLOYEE
if (isset($_GET['delete_emp'])) {
    $empId = $_GET['delete_emp'];

    // Check if employee has sales
    $check = $conn->prepare("SELECT COUNT(*) AS cnt FROM Buy WHERE Employee_id = ?");
    $check->bind_param("i", $empId);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();

    if ($result['cnt'] > 0) {
        echo "<script>alert('❌ Cannot delete this employee. They have existing sales records.');</script>";
    } else {
        $stmt = $conn->prepare("DELETE FROM Employee WHERE Employee_id=?");
        $stmt->bind_param("i", $empId);
        $stmt->execute();
        echo "<script>alert('✅ Employee deleted successfully.');</script>";
    }
}


// FETCH BRANCHES
$branches = [];
$resBranch = $conn->query("SELECT * FROM Branch");
while($b = $resBranch->fetch_assoc()){
    $branches[] = $b;
}

// FETCH EMPLOYEES
$employees = [];
$resEmp = $conn->query("SELECT e.*, b.Branch_name FROM Employee e LEFT JOIN Branch b ON e.Branch_id=b.Branch_id");
while($e = $resEmp->fetch_assoc()){
    $employees[] = $e;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Accounts - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Manage Employee Accounts</h2>

    <!-- Add Employee Form -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addEmployeeForm">Add New Employee</button>
    <div id="addEmployeeForm" class="collapse mb-4">
        <form method="POST" class="border p-3 rounded">
            <div class="row g-2">
                <div class="col"><input type="text" name="Employee_name" class="form-control" placeholder="Employee Name" required></div>
                <div class="col">
                    <select name="Branch_id" class="form-select" required>
                        <option value="">Select Branch</option>
                        <?php foreach($branches as $b): ?>
                        <option value="<?= $b['Branch_id'] ?>"><?= htmlspecialchars($b['Branch_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col"><input type="date" name="Joining_date" class="form-control" required></div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col"><input type="text" name="Employee_NID" class="form-control" placeholder="NID"></div>
                <div class="col"><input type="text" name="Bank_account_num" class="form-control" placeholder="Bank Account"></div>
                <div class="col"><input type="date" name="Dob" class="form-control" placeholder="DOB"></div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col">
                    <select name="Role" class="form-select" required>
                        <option value="Manager">Manager</option>
                        <option value="Salesman">Salesman</option>
                    </select>
                </div>
                <div class="col">
                    <select name="Gender" class="form-select" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="col"><input type="text" name="Ph_num" class="form-control" placeholder="Phone"></div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col"><input type="email" name="Email" class="form-control" placeholder="Email"></div>
                <div class="col"><input type="text" name="Address" class="form-control" placeholder="Address"></div>
                <div class="col"><input type="number" step="0.01" name="Salary" class="form-control" placeholder="Salary"></div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col"><input type="text" name="Shift_timing" class="form-control" placeholder="Shift Timing"></div>
                <div class="col">
                    <select name="Status" class="form-select">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="add_employee" class="btn btn-success mt-3">Add Employee</button>
        </form>
    </div>

    <!-- Employee Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Branch</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($employees as $emp): ?>
            <tr>
                <td><?= htmlspecialchars($emp['Employee_name']) ?></td>
                <td><?= htmlspecialchars($emp['Branch_name']) ?></td>
                <td><?= htmlspecialchars($emp['Role']) ?></td>
                <td><?= htmlspecialchars($emp['Ph_num']) ?></td>
                <td><?= htmlspecialchars($emp['Email']) ?></td>
                <td><?= htmlspecialchars($emp['Status']) ?></td>
                <td>
                    <a href="admin_manage_accounts.php?delete_emp=<?= $emp['Employee_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit<?= $emp['Employee_id'] ?>">Edit</button>
                </td>
            </tr>

            <!-- Edit Form -->
            <tr class="collapse" id="edit<?= $emp['Employee_id'] ?>">
                <td colspan="7">
                    <form method="POST" class="border p-2 rounded">
                        <input type="hidden" name="Employee_id" value="<?= $emp['Employee_id'] ?>">
                        <div class="row g-2">
                            <div class="col"><input type="text" name="Employee_name" value="<?= htmlspecialchars($emp['Employee_name']) ?>" class="form-control"></div>
                            <div class="col">
                                <select name="Branch_id" class="form-select">
                                    <?php foreach($branches as $b): ?>
                                    <option value="<?= $b['Branch_id'] ?>" <?= $b['Branch_id']==$emp['Branch_id']?'selected':'' ?>><?= htmlspecialchars($b['Branch_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col"><input type="date" name="Joining_date" value="<?= $emp['Joining_date'] ?>" class="form-control"></div>
                        </div>

                        <div class="row g-2 mt-2">
                            <div class="col"><input type="text" name="Employee_NID" value="<?= htmlspecialchars($emp['Employee_NID']) ?>" class="form-control"></div>
                            <div class="col"><input type="text" name="Bank_account_num" value="<?= htmlspecialchars($emp['Bank_account_num']) ?>" class="form-control"></div>
                            <div class="col"><input type="date" name="Dob" value="<?= $emp['Dob'] ?>" class="form-control"></div>
                        </div>

                        <div class="row g-2 mt-2">
                            <div class="col">
                                <select name="Role" class="form-select">
                                    <option value="Manager" <?= $emp['Role']=='Manager'?'selected':'' ?>>Manager</option>
                                    <option value="Salesman" <?= $emp['Role']=='Salesman'?'selected':'' ?>>Salesman</option>
                                </select>
                            </div>
                            <div class="col">
                                <select name="Gender" class="form-select">
                                    <option value="Male" <?= $emp['Gender']=='Male'?'selected':'' ?>>Male</option>
                                    <option value="Female" <?= $emp['Gender']=='Female'?'selected':'' ?>>Female</option>
                                </select>
                            </div>
                            <div class="col"><input type="text" name="Ph_num" value="<?= htmlspecialchars($emp['Ph_num']) ?>" class="form-control"></div>
                        </div>

                        <div class="row g-2 mt-2">
                            <div class="col"><input type="email" name="Email" value="<?= htmlspecialchars($emp['Email']) ?>" class="form-control"></div>
                            <div class="col"><input type="text" name="Address" value="<?= htmlspecialchars($emp['Address']) ?>" class="form-control"></div>
                            <div class="col"><input type="number" step="0.01" name="Salary" value="<?= $emp['Salary'] ?>" class="form-control"></div>
                        </div>

                        <div class="row g-2 mt-2">
                            <div class="col"><input type="text" name="Shift_timing" value="<?= htmlspecialchars($emp['Shift_timing']) ?>" class="form-control"></div>
                            <div class="col">
                                <select name="Status" class="form-select">
                                    <option value="Active" <?= $emp['Status']=='Active'?'selected':'' ?>>Active</option>
                                    <option value="Inactive" <?= $emp['Status']=='Inactive'?'selected':'' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" name="update_employee" class="btn btn-success mt-2">Update Employee</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Back to Dashboard Button -->
    <div class="text-center mt-4 mb-5">
        <a href="admin_dashboard.php" class="btn btn-secondary btn-lg">
            ⬅ Back to Dashboard
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
