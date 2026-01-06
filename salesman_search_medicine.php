<?php
session_start();
require_once 'db_connect.php';

// Security check
if (!isset($_SESSION['username']) || strtolower($_SESSION['role']) !== 'salesman') {
    header("Location: index.php");
    exit();
}

$search = $_GET['search'] ?? '';
$result = null;

if (!empty($search)) {
    // Prepared statement to avoid SQL injection
    $stmt = $conn->prepare("
        SELECT * 
        FROM medicine 
        WHERE Med_name LIKE CONCAT('%', ?, '%')
        OR Category LIKE CONCAT('%', ?, '%')
        OR Brand_name LIKE CONCAT('%', ?, '%')
    ");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Medicines - Pharmacy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.container { max-width: 900px; margin-top: 80px; }
.table th { background-color: #007bff; color: white; }
</style>
</head>
<body>

<div class="container">
    <h3 class="text-center mb-4">🔍 Search Medicines</h3>

    <form method="GET" class="d-flex mb-4">
        <input type="text" class="form-control me-2" name="search" placeholder="Search by name, category, or Brand_name" 
               value="<?php echo htmlspecialchars($search); ?>" required>
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <?php if (!empty($search)): ?>
        <h5 class="mb-3">Search Results for: <span class="text-primary"><?php echo htmlspecialchars($search); ?></span></h5>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Med_name</th>
                    <th>B_id</th>
                    <th>Generic_name</th>
                    <th>Brand_name</th>
                    <th>Category</th>
                    <th>Mg</th>
                    <th>prescription_required</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['Med_name']; ?></td>
                        <td><?php echo htmlspecialchars($row['B_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['Generic_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Brand_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Category']); ?></td>
                        <td><?php echo htmlspecialchars($row['Mg']); ?></td>
                        <td><?php echo htmlspecialchars($row['prescription_required']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif (!empty($search)): ?>
        <div class="alert alert-warning text-center">No medicines found for "<?php echo htmlspecialchars($search); ?>"</div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="salesman_dashboard.php" class="btn btn-outline-secondary">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
