<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'Manager'){
    header("Location: index.php");
    exit();
}
include "db_connect.php";
$username = ucfirst(strstr($_SESSION['username'], '@', true));

// Fetch all employees
$sql = "SELECT Employee_id, Employee_name, Shift_timing FROM Employee";
$result = $conn->query($sql);

// Update shift
if(isset($_POST['update_shift'])){
    $emp_id = $_POST['emp_id'];
    $new_shift = $_POST['shift_timing'];
    $update_sql = "UPDATE Employee SET Shift_timing = ? WHERE Employee_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_shift, $emp_id);
    $stmt->execute();
    header("Location: work_shifts.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set Work Shifts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Set Work Shifts for Employees</h2>

    <table class="table table-bordered table-striped bg-white mt-3">
        <thead class="table-dark">
            <tr>
                <th>Employee Name</th>
                <th>Current Shift Timing</th>
                <th>Update Shift</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Employee_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['Shift_timing']); ?></td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="emp_id" value="<?php echo $row['Employee_id']; ?>">
                                <input type="text" name="shift_timing" class="form-control" value="<?php echo $row['Shift_timing']; ?>" placeholder="e.g., 9:00-17:00">
                                <button type="submit" name="update_shift" class="btn btn-success">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">No employees found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<!-- Back to Dashboard Button -->
    <div class="text-center mt-3 mb-5">
        <a href="manager_dashboard.php" class="btn btn-secondary btn-lg">⬅ Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
