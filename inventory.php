<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}
include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Add / Update Inventory
if(isset($_POST['save'])){
    $branch_id = $_POST['branch_id'];
    $item_type = $_POST['item_type'];
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];

    if($item_type === 'Medicine'){
        // Check if entry exists
        $check = $conn->prepare("SELECT * FROM Branch_Medicine_Stock WHERE Branch_id=? AND B_id=?");
        $check->bind_param("ii", $branch_id, $item_id);
        $check->execute();
        $res = $check->get_result();
        if($res->num_rows > 0){
            // Update
            $stmt = $conn->prepare("UPDATE Branch_Medicine_Stock SET Quantity=? WHERE Branch_id=? AND B_id=?");
            $stmt->bind_param("iii", $quantity, $branch_id, $item_id);
            $stmt->execute();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO Branch_Medicine_Stock (Branch_id, B_id, Quantity) VALUES(?,?,?)");
            $stmt->bind_param("iii", $branch_id, $item_id, $quantity);
            $stmt->execute();
        }
    } else {
        // Product stock
        $check = $conn->prepare("SELECT * FROM Branch_Product_Stock WHERE Branch_id=? AND Product_id=?");
        $check->bind_param("ii", $branch_id, $item_id);
        $check->execute();
        $res = $check->get_result();
        if($res->num_rows > 0){
            $stmt = $conn->prepare("UPDATE Branch_Product_Stock SET Quantity=? WHERE Branch_id=? AND Product_id=?");
            $stmt->bind_param("iii", $quantity, $branch_id, $item_id);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("INSERT INTO Branch_Product_Stock (Branch_id, Product_id, Quantity) VALUES(?,?,?)");
            $stmt->bind_param("iii", $branch_id, $item_id, $quantity);
            $stmt->execute();
        }
    }
    header("Location: inventory.php");
    exit();
}

// Delete inventory
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $type = $_GET['type'];
    if($type==='Medicine'){
        $stmt = $conn->prepare("DELETE FROM Branch_Medicine_Stock WHERE Stock_id=?");
    } else {
        $stmt = $conn->prepare("DELETE FROM Branch_Product_Stock WHERE Stock_id=?");
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: inventory.php");
    exit();
}

// Fetch stocks
$med_stock = $conn->query("SELECT s.Stock_id, b.Branch_name, m.Med_name, s.Quantity 
                           FROM Branch_Medicine_Stock s
                           JOIN Branch b ON s.Branch_id = b.Branch_id
                           JOIN Box box ON s.B_id = box.B_id
                           JOIN Medicine m ON box.B_id = m.B_id");

$prod_stock = $conn->query("SELECT s.Stock_id, b.Branch_name, p.Products_name, s.Quantity
                            FROM Branch_Product_Stock s
                            JOIN Branch b ON s.Branch_id = b.Branch_id
                            JOIN Products p ON s.Product_id = p.Product_id");

// Fetch branches, medicines, products for form
$branches = $conn->query("SELECT Branch_id, Branch_name FROM Branch");
$medicines = $conn->query("SELECT Med_name, B_id FROM Medicine");
$products = $conn->query("SELECT Product_id, Products_name FROM Products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory Control</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Inventory Control (Medicines & Products)</h2>

    <!-- Add / Update Form -->
    <div class="card p-3 mb-4">
        <form method="POST" class="row g-2">
            <div class="col-md-3">
                <select name="branch_id" class="form-select" required>
                    <option value="">Select Branch</option>
                    <?php while($b = $branches->fetch_assoc()): ?>
                        <option value="<?= $b['Branch_id'] ?>"><?= $b['Branch_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="item_type" id="item_type" class="form-select" required>
                    <option value="">Select Type</option>
                    <option value="Medicine">Medicine</option>
                    <option value="Product">Product</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="item_id" id="item_id" class="form-select" required>
                    <option value="">Select Item</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
            </div>
            <div class="col-md-1">
                <button type="submit" name="save" class="btn btn-success w-100">Save</button>
            </div>
        </form>
    </div>

    <!-- Medicine Stock Table -->
    <h4>Medicine Stock</h4>
    <table class="table table-bordered bg-white mb-4">
        <thead class="table-dark">
            <tr><th>Branch</th><th>Medicine</th><th>Quantity</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php while($row = $med_stock->fetch_assoc()): ?>
            <tr>
                <td><?= $row['Branch_name'] ?></td>
                <td><?= $row['Med_name'] ?></td>
                <td><?= $row['Quantity'] ?></td>
                <td>
                    <a href="inventory.php?delete=<?= $row['Stock_id'] ?>&type=Medicine" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Product Stock Table -->
    <h4>Product Stock</h4>
    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr><th>Branch</th><th>Product</th><th>Quantity</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php while($row = $prod_stock->fetch_assoc()): ?>
            <tr>
                <td><?= $row['Branch_name'] ?></td>
                <td><?= $row['Products_name'] ?></td>
                <td><?= $row['Quantity'] ?></td>
                <td>
                    <a href="inventory.php?delete=<?= $row['Stock_id'] ?>&type=Product" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Dynamic item select based on type
const itemType = document.getElementById('item_type');
const itemSelect = document.getElementById('item_id');

const medicines = <?php
    $med_arr = [];
    $medicines->data_seek(0);
    while($m = $medicines->fetch_assoc()){ $med_arr[] = $m; }
    echo json_encode($med_arr);
?>;
const products = <?php
    $prod_arr = [];
    $products->data_seek(0);
    while($p = $products->fetch_assoc()){ $prod_arr[] = $p; }
    echo json_encode($prod_arr);
?>;

itemType.addEventListener('change', ()=>{
    const type = itemType.value;
    itemSelect.innerHTML = '<option value="">Select Item</option>';
    const arr = type==='Medicine' ? medicines : products;
    arr.forEach(i => {
        itemSelect.innerHTML += `<option value="${i.B_id ?? i.Product_id}">${i.Med_name ?? i.Products_name}</option>`;
    });
});
</script>
<!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>

</div>
</body>
</html>
