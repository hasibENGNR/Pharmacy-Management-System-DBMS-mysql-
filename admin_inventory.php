<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Admin'){
    header("Location: index.php");
    exit();
}

include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// ADD STOCK
if(isset($_POST['add_stock'])){
    $table = $_POST['item_type']=='Medicine' ? 'Branch_Medicine_Stock' : 'Branch_Product_Stock';
    $item_id_col = $_POST['item_type']=='Medicine' ? 'B_id' : 'Product_id';
    $stmt = $conn->prepare("INSERT INTO $table (Branch_id, $item_id_col, Quantity) VALUES (?,?,?)");
    $stmt->bind_param("iii", $_POST['Branch_id'], $_POST['item_id'], $_POST['Quantity']);
    $stmt->execute();
}

// UPDATE STOCK
if(isset($_POST['update_stock'])){
    $table = $_POST['item_type']=='Medicine' ? 'Branch_Medicine_Stock' : 'Branch_Product_Stock';
    $stmt = $conn->prepare("UPDATE $table SET Branch_id=?, Quantity=? WHERE Stock_id=?");
    $stmt->bind_param("iii", $_POST['Branch_id'], $_POST['Quantity'], $_POST['Stock_id']);
    $stmt->execute();
}

// DELETE STOCK
if(isset($_GET['delete_stock'])){
    $table = $_GET['type']=='Medicine' ? 'Branch_Medicine_Stock' : 'Branch_Product_Stock';
    $stmt = $conn->prepare("DELETE FROM $table WHERE Stock_id=?");
    $stmt->bind_param("i", $_GET['delete_stock']);
    $stmt->execute();
}

// FETCH BRANCHES
$branches = [];
$resBranch = $conn->query("SELECT * FROM Branch");
while($b=$resBranch->fetch_assoc()) $branches[]=$b;

// FETCH MEDICINES
$medicines = [];
$resMed = $conn->query("SELECT * FROM Box b JOIN Medicine m ON b.B_id=m.B_id");
while($m=$resMed->fetch_assoc()) $medicines[]=$m;

// FETCH PRODUCTS
$products = [];
$resProd = $conn->query("SELECT * FROM Products");
while($p=$resProd->fetch_assoc()) $products[]=$p;

// FETCH STOCKS
$med_stock=[];
$resMedStock=$conn->query("SELECT s.Stock_id,s.Branch_id,s.B_id,s.Quantity,b.Branch_name,box.Batch_name,m.Med_name 
                            FROM Branch_Medicine_Stock s
                            JOIN Branch b ON s.Branch_id=b.Branch_id
                            JOIN Box box ON s.B_id=box.B_id
                            JOIN Medicine m ON box.B_id=m.B_id");
while($row=$resMedStock->fetch_assoc()) $med_stock[]=$row;

$prod_stock=[];
$resProdStock=$conn->query("SELECT s.Stock_id,s.Branch_id,s.Product_id,s.Quantity,b.Branch_name,p.Products_name 
                            FROM Branch_Product_Stock s
                            JOIN Branch b ON s.Branch_id=b.Branch_id
                            JOIN Products p ON s.Product_id=p.Product_id");
while($row=$resProdStock->fetch_assoc()) $prod_stock[]=$row;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Inventory Management</h2>

    <!-- Add Stock Form -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addStockForm">Add Stock</button>
    <div id="addStockForm" class="collapse mb-3">
        <form method="POST" class="border p-3 rounded">
            <div class="row g-2">
                <div class="col">
                    <select name="Branch_id" class="form-select" required>
                        <option value="">Select Branch</option>
                        <?php foreach($branches as $b): ?>
                            <option value="<?= $b['Branch_id'] ?>"><?= htmlspecialchars($b['Branch_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col">
                    <select name="item_type" class="form-select" required>
                        <option value="Medicine">Medicine</option>
                        <option value="Product">Product</option>
                    </select>
                </div>
                <div class="col">
                    <select name="item_id" class="form-select" required>
                        <optgroup label="Medicines">
                        <?php foreach($medicines as $m): ?>
                            <option value="<?= $m['B_id'] ?>"><?= htmlspecialchars($m['Med_name']) ?></option>
                        <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Products">
                        <?php foreach($products as $p): ?>
                            <option value="<?= $p['Product_id'] ?>"><?= htmlspecialchars($p['Products_name']) ?></option>
                        <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                <div class="col"><input type="number" name="Quantity" class="form-control" placeholder="Quantity" required></div>
            </div>
            <button type="submit" name="add_stock" class="btn btn-success mt-2">Add Stock</button>
        </form>
    </div>

    <!-- Medicine Stock Table -->
    <h4>Medicine Stock</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>Branch</th><th>Medicine</th><th>Batch</th><th>Quantity</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach($med_stock as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['Branch_name']) ?></td>
                <td><?= htmlspecialchars($s['Med_name']) ?></td>
                <td><?= htmlspecialchars($s['Batch_name']) ?></td>
                <td><?= $s['Quantity'] ?></td>
                <td>
                    <a href="admin_inventory.php?delete_stock=<?= $s['Stock_id'] ?>&type=Medicine" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Product Stock Table -->
    <h4>Product Stock</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>Branch</th><th>Product</th><th>Quantity</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach($prod_stock as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['Branch_name']) ?></td>
                <td><?= htmlspecialchars($s['Products_name']) ?></td>
                <td><?= $s['Quantity'] ?></td>
                <td>
                    <a href="admin_inventory.php?delete_stock=<?= $s['Stock_id'] ?>&type=Product" class="btn btn-danger btn-sm">Delete</a>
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
