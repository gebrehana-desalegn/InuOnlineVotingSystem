<?php
require_once '../config/db.php';

// Check if admin is logged in
$admin = is_logged_in('admin');
if (!$admin) {
    redirect('../admin/admin_login.php');
}

$success = '';
$error = '';

// Get positions and students
$positions = mysqli_query($conn, "SELECT * FROM positions WHERE is_active = TRUE");
$students = mysqli_query($conn, "SELECT * FROM students WHERE student_id NOT IN (SELECT student_id FROM candidates)");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $position_id = intval($_POST['position_id']);
    $student_id = intval($_POST['student_id']);
    $campaign_slogan = clean_input($_POST['campaign_slogan']);
    
    // Check if student is already a candidate for this position
    $check_sql = "SELECT * FROM candidates WHERE student_id = $student_id AND position_id = $position_id";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "This student is already a candidate for this position!";
    } else {
        $sql = "INSERT INTO candidates (position_id, student_id, campaign_slogan) 
                VALUES ($position_id, $student_id, '$campaign_slogan')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Candidate added successfully!";
        } else {
            $error = "Error adding candidate: " . mysqli_error($conn);
        }
    }
}

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Candidate</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <p>Welcome, <?php echo htmlspecialchars($admin['username']); ?></p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="admin_dashboard.php?token=<?php echo $token; ?>&type=admin">Dashboard</a></li>
                    <li><a href="add_position.php?token=<?php echo $token; ?>&type=admin">Add Position</a></li>
                    <li class="active"><a href="add_student.php?token=<?php echo $token; ?>&type=admin">Add Students</a></li>
                    <li class="active"><a href="add_candidate.php?token=<?php echo $token; ?>&type=admin">Add Candidate</a></li>
                    <li><a href="view_results.php?token=<?php echo $token; ?>&type=admin">View Results</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Add New Candidate</h1>
            </header>
            
            <div class="form-container">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="position_id">Position:</label>
                        <select id="position_id" name="position_id" required>
                            <option value="">Select Position</option>
                            <?php while ($position = mysqli_fetch_assoc($positions)): ?>
                                <option value="<?php echo $position['position_id']; ?>">
                                    <?php echo htmlspecialchars($position['position_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_id">Student:</label>
                        <select id="student_id" name="student_id" required>
                            <option value="">Select Student</option>
                            <?php while ($student = mysqli_fetch_assoc($students)): ?>
                                <option value="<?php echo $student['student_id']; ?>">
                                    <?php echo htmlspecialchars($student['full_name'] . ' (' . $student['student_number'] . ')'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="campaign_slogan">Campaign Slogan:</label>
                        <textarea id="campaign_slogan" name="campaign_slogan" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Candidate</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>