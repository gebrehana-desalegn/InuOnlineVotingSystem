<?php
require_once '../config/db.php';

// Check if admin is logged in
$admin = is_logged_in('admin');
if (!$admin) {
    redirect('../admin/admin_login.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $position_name = clean_input($_POST['position_name']);
    $description = clean_input($_POST['description']);
    $max_votes = intval($_POST['max_votes']);
    
    // Check if position already exists
    $check_sql = "SELECT * FROM positions WHERE position_name = '$position_name'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Position already exists!";
    } else {
        $sql = "INSERT INTO positions (position_name, position_description, max_votes) 
                VALUES ('$position_name', '$description', $max_votes)";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Position added successfully!";
        } else {
            $error = "Error adding position: " . mysqli_error($conn);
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
    <title>Add Position</title>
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
                    <li class="active"><a href="add_position.php?token=<?php echo $token; ?>&type=admin">Add Position</a></li>
                    <li class="active"><a href="add_student.php?token=<?php echo $token; ?>&type=admin">Add Students</a></li>
                    <li><a href="add_candidate.php?token=<?php echo $token; ?>&type=admin">Add Candidate</a></li>
                    <li><a href="view_results.php?token=<?php echo $token; ?>&type=admin">View Results</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Add New Position</h1>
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
                        <label for="position_name">Position Name:</label>
                        <input type="text" id="position_name" name="position_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="max_votes">Maximum Votes Per Student:</label>
                        <input type="number" id="max_votes" name="max_votes" value="1" min="1" max="10" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Position</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>