<?php
session_start();

// 🧠 Security check: ensure only salesman can access
if (!isset($_SESSION['username']) || strtolower($_SESSION['role']) !== 'salesman') {
    header("Location: index.php");
    exit();
}

// ✅ Prevent undefined key warning
$emp_id = $_SESSION['emp_id'] ?? null; // Get employee ID if available

require_once 'db_connect.php'; // Connect to your database

$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? '';
    $type = $_POST['type'] ?? '';
    $item_id = $_POST['item_id'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    if ($emp_id && $customer_id && $type && $item_id && $quantity) {
        // Insert sale into the database
        $stmt = $conn->prepare("INSERT INTO sales (emp_id, customer_id, type, item_id, quantity, sale_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issii", $emp_id, $customer_id, $type, $item_id, $quantity);
        
        if ($stmt->execute()) {
            $message = "✅ Sale added successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please fill all fields properly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create New Sale - Pharmacy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.container { max-width: 700px; margin-top: 100px; }
.card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<div class="container">
  <div class="card p-4">
    <h3 class="text-center mb-4">🛒 Create New Sale</h3>

    <?php if (!empty($message)): ?>
      <div class="alert alert-info text-center"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="customer_id" class="form-label">Select Customer</label>
        <select class="form-select" name="customer_id" id="customer_id" required>
          <option value="">Select Customer</option>
          <?php
          $result = $conn->query("SELECT customer_id, customer_name FROM customers");
          while ($row = $result->fetch_assoc()) {
              echo "<option value='{$row['customer_id']}'>{$row['customer_name']}</option>";
          }
          ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="type" class="form-label">Select Type</label>
        <select class="form-select" name="type" id="type" required>
          <option value="">Select Type</option>
          <option value="retail">Retail</option>
          <option value="wholesale">Wholesale</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="item_id" class="form-label">Select Item</label>
        <select class="form-select" name="item_id" id="item_id" required>
          <option value="">Select Item</option>
          <?php
          $result = $conn->query("SELECT medicine_id, medicine_name FROM medicines");
          while ($row = $result->fetch_assoc()) {
              echo "<option value='{$row['medicine_id']}'>{$row['medicine_name']}</option>";
          }
          ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="quantity" class="form-label">Quantity</label>
        <input type="number" class="form-control" name="quantity" id="quantity" placeholder="Enter quantity" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Add Sale</button>
    </form>

    <div class="text-center mt-3">
      <a href="salesman_dashboard.php" class="btn btn-outline-secondary">⬅ Back to Dashboard</a>
    </div>
  </div>
</div>

</body>
</html>
