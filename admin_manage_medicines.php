<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'Admin') {
    header("Location: index.php");
    exit();
}

include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// ADD BOX (for medicine stock)
if(isset($_POST['add_box'])){
    $stmt = $conn->prepare("INSERT INTO Box (Batch_name, Manfac_date, Exp_date, Number_of_strip, Number_of_unit_in_strip, Unit_price, Status, Storage_location) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssiidss",
        $_POST['Batch_name'],
        $_POST['Manfac_date'],
        $_POST['Exp_date'],
        $_POST['Number_of_strip'],
        $_POST['Number_of_unit_in_strip'],
        $_POST['Unit_price'],
        $_POST['Status'],
        $_POST['Storage_location']
    );
    $stmt->execute();
}

// ADD MEDICINE
if(isset($_POST['add_medicine'])){
    $stmt = $conn->prepare("INSERT INTO Medicine (Med_name, B_id, Generic_name, Brand_name, Category, Mg, prescription_required) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sisssss",
        $_POST['Med_name'],
        $_POST['B_id'],
        $_POST['Generic_name'],
        $_POST['Brand_name'],
        $_POST['Category'],
        $_POST['Mg'],
        $_POST['prescription_required']
    );
    $stmt->execute();
}

// UPDATE MEDICINE
if(isset($_POST['update_medicine'])){
    $stmt = $conn->prepare("UPDATE Medicine SET B_id=?, Generic_name=?, Brand_name=?, Category=?, Mg=?, prescription_required=? WHERE Med_name=?");
    $stmt->bind_param(
        "issssss",
        $_POST['B_id'],
        $_POST['Generic_name'],
        $_POST['Brand_name'],
        $_POST['Category'],
        $_POST['Mg'],
        $_POST['prescription_required'],
        $_POST['Med_name']
    );
    $stmt->execute();
}

// DELETE MEDICINE
if(isset($_GET['delete_med'])){
    $stmt = $conn->prepare("DELETE FROM Medicine WHERE Med_name=?");
    $stmt->bind_param("s", $_GET['delete_med']);
    $stmt->execute();
}

// FETCH BOXES
$boxes = [];
$resBox = $conn->query("SELECT * FROM Box");
while($b = $resBox->fetch_assoc()){
    $boxes[] = $b;
}

// FETCH MEDICINES
$medicines = [];
$resMed = $conn->query("SELECT m.*, b.Batch_name FROM Medicine m LEFT JOIN Box b ON m.B_id = b.B_id");
while($m = $resMed->fetch_assoc()){
    $medicines[] = $m;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Medicines - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Medicines</h2>

    <!-- Add Medicine Form -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addMedicineForm">Add New Medicine</button>
    <div id="addMedicineForm" class="collapse mb-4">
        <form method="POST" class="border p-3 rounded">
            <div class="row g-2">
                <div class="col"><input type="text" name="Med_name" class="form-control" placeholder="Medicine Name" required></div>
                <div class="col">
                    <select name="B_id" class="form-select" required>
                        <option value="">Select Box</option>
                        <?php foreach($boxes as $b): ?>
                        <option value="<?= $b['B_id'] ?>"><?= htmlspecialchars($b['Batch_name']) ?> (ID: <?= $b['B_id'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col"><input type="text" name="Generic_name" class="form-control" placeholder="Generic Name"></div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col"><input type="text" name="Brand_name" class="form-control" placeholder="Brand Name"></div>
                <div class="col"><input type="text" name="Category" class="form-control" placeholder="Category"></div>
                <div class="col"><input type="text" name="Mg" class="form-control" placeholder="Mg"></div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col">
                    <select name="prescription_required" class="form-select">
                        <option value="No!">No</option>
                        <option value="Yes">Yes</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="add_medicine" class="btn btn-success mt-3">Add Medicine</button>
        </form>
    </div>

    <!-- Medicine Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Box</th>
                <th>Generic</th>
                <th>Brand</th>
                <th>Category</th>
                <th>Mg</th>
                <th>Prescription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($medicines as $med): ?>
            <tr>
                <td><?= htmlspecialchars($med['Med_name']) ?></td>
                <td><?= htmlspecialchars($med['Batch_name']) ?></td>
                <td><?= htmlspecialchars($med['Generic_name']) ?></td>
                <td><?= htmlspecialchars($med['Brand_name']) ?></td>
                <td><?= htmlspecialchars($med['Category']) ?></td>
                <td><?= htmlspecialchars($med['Mg']) ?></td>
                <td><?= htmlspecialchars($med['prescription_required']) ?></td>
                <td>
                    <a href="admin_manage_medicines.php?delete_med=<?= $med['Med_name'] ?>" class="btn btn-danger btn-sm">Delete</a>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit<?= $med['Med_name'] ?>">Edit</button>
                </td>
            </tr>

            <!-- Edit Form -->
            <tr class="collapse" id="edit<?= $med['Med_name'] ?>">
                <td colspan="8">
                    <form method="POST" class="border p-2 rounded">
                        <input type="hidden" name="Med_name" value="<?= htmlspecialchars($med['Med_name']) ?>">
                        <div class="row g-2">
                            <div class="col">
                                <select name="B_id" class="form-select" required>
                                    <?php foreach($boxes as $b): ?>
                                    <option value="<?= $b['B_id'] ?>" <?= $b['B_id']==$med['B_id'] ? 'selected' : '' ?>><?= htmlspecialchars($b['Batch_name']) ?> (ID: <?= $b['B_id'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col"><input type="text" name="Generic_name" class="form-control" value="<?= htmlspecialchars($med['Generic_name']) ?>"></div>
                            <div class="col"><input type="text" name="Brand_name" class="form-control" value="<?= htmlspecialchars($med['Brand_name']) ?>"></div>
                        </div>
                        <div class="row g-2 mt-2">
                            <div class="col"><input type="text" name="Category" class="form-control" value="<?= htmlspecialchars($med['Category']) ?>"></div>
                            <div class="col"><input type="text" name="Mg" class="form-control" value="<?= htmlspecialchars($med['Mg']) ?>"></div>
                            <div class="col">
                                <select name="prescription_required" class="form-select">
                                    <option value="No!" <?= $med['prescription_required']=="No!"?"selected":"" ?>>No</option>
                                    <option value="Yes" <?= $med['prescription_required']=="Yes"?"selected":"" ?>>Yes</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" name="update_medicine" class="btn btn-success mt-2">Update Medicine</button>
                    </form>
                </td>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
