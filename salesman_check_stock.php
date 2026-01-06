<?php
session_start();
require_once 'db_connect.php';

// ✅ Allow only logged-in salesman or admin
if (!isset($_SESSION['username']) || !in_array(strtolower($_SESSION['role']), ['salesman', 'admin'])) {
    header("Location: index.php");
    exit();
}

$search = $_GET['search'] ?? '';
$result = null;
$message = '';

if (!empty($search)) {
    // ✅ Join Medicine, Box, Branch_Medicine_Stock, and Branch tables
    $stmt = $conn->prepare("
        SELECT 
            m.Med_name,
            m.Generic_name,
            m.Brand_name,
            m.Category,
            b.Batch_name,
            b.Manfac_date,
            b.Exp_date,
            br.Branch_name,
            br.Address,
            s.Quantity
        FROM Medicine AS m
        JOIN Box AS b ON m.B_id = b.B_id
        JOIN Branch_Medicine_Stock AS s ON b.B_id = s.B_id
        JOIN Branch AS br ON s.Branch_id = br.Branch_id
        WHERE m.Med_name LIKE CONCAT('%', ?, '%')
           OR m.Brand_name LIKE CONCAT('%', ?, '%')
           OR m.Generic_name LIKE CONCAT('%', ?, '%')
        ORDER BY br.Branch_name, m.Med_name
    ");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $message = "⚠️ No medicines found matching: " . htmlspecialchars($search);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Check Medicine Stock Availability</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.container { max-width: 1100px; margin-top: 80px; }
.table th { background-color: #007bff; color: white; }
.badge { font-size: 0.9rem; }
</style>
</head>
<body>

<div class="container">
    <h3 class="text-center mb-4">💊 Check Medicine Stock Availability</h3>

    <form method="GET" class="d-flex mb-4">
        <input type="text" name="search" class="form-control me-2" placeholder="Search medicine name, brand or generic" 
               value="<?php echo htmlspecialchars($search); ?>" required>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php if (!empty($message)): ?>
        <div class="alert alert-warning text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped text-center align-middle">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Medicine Name</th>
                    <th>Generic</th>
                    <th>Brand</th>
                    <th>Batch</th>
                    <th>Manufacture Date</th>
                    <th>Expiry Date</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($row['Branch_name']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['Address']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['Med_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Generic_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Brand_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Batch_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Manfac_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['Exp_date']); ?></td>
                        <td><?php echo (int)$row['Quantity']; ?></td>
                        <td>
                            <?php
                            $qty = (int)$row['Quantity'];
                            $exp = strtotime($row['Exp_date']);
                            $today = strtotime(date('Y-m-d'));

                            if ($exp < $today) {
                                echo '<span class="badge bg-danger">Expired</span>';
                            } elseif ($qty <= 0) {
                                echo '<span class="badge bg-secondary">Out of Stock</span>';
                            } elseif ($qty < 10) {
                                echo '<span class="badge bg-warning text-dark">Low Stock</span>';
                            } else {
                                echo '<span class="badge bg-success">Available</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="salesman_dashboard.php" class="btn btn-outline-secondary">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
