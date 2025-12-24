<?php
require_once '../config/db.php';

// Check admin login
$admin = is_logged_in('admin');
if (!$admin) {
    redirect('../admin/admin_dashboard.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_number = clean_input($_POST['id_number']);
     $student_number  = clean_input($_POST['student_number']);
    $user_name  = clean_input($_POST['user_name']);
    $email      = clean_input($_POST['email']);
    $department = clean_input($_POST['department']);
    $year_level = clean_input($_POST['year_level']);
    $password   = clean_input($_POST['password']);

    $sql = "INSERT INTO students (id_number,student_number,user_name, email, department, year_level, password)
            VALUES ('$id_number','$student_number' '$user_name', '$email', '$department', '$year_level', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Student added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Admin Panel</h3>
            <p><?php echo htmlspecialchars($admin['username']); ?></p>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li><a href="admin_dashboard.php?token=<?php echo $token; ?>&type=admin">Dashboard</a></li>
                <li class="active"><a href="#">Add Student</a></li>
                <li><a href="add_position.php?token=<?php echo $token; ?>&type=admin">Add Position</a></li>
                <li class="active"><a href="add_candidate.php?token=<?php echo $token; ?>&type=admin">Add Candidate</a></li>
                <li><a href="view_results.php?token=<?php echo $token; ?>&type=admin">View Results</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main -->
    <div class="main-content">
        <h1>Add Student</h1>

        <?php if ($message): ?>
            <p style="margin:15px 0;color:green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" style="max-width:600px;background:#fff;padding:25px;border-radius:12px;">
            <div class="form-group">
                <label>Student ID Number</label>
                <input type="text" name="id_number" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="user_name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department" required>
            </div>

            <div class="form-group">
                <label>Year Level</label>
                <input type="text" name="year_level" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="text" name="password" required>
            </div>

            <button class="btn btn-primary">Add Student</button>
        </form>
    </div>
</div>
</body>
</html>
