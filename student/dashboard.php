<?php
require_once '../config/db.php';

// Check if student is logged in
$student = is_logged_in('student');
if (!$student) {
    redirect('../student/student_login.php');
}

// Check if student has already voted
if ($student['has_voted']) {
    redirect("vote_result.php?token={$_GET['token']}&type=student");
}

// Get positions
$positions_sql = "SELECT * FROM positions WHERE is_active = TRUE";
$positions_result = mysqli_query($conn, $positions_sql);

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Student Portal</h3>
                <p>Welcome, <?php echo htmlspecialchars($student['full_name']); ?></p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active"><a href="dashboard.php?token=<?php echo $token; ?>&type=student">Dashboard</a></li>
                    <li><a href="vote.php?token=<?php echo $token; ?>&type=student">Cast Vote</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
            
            <div style="margin-top: 20px; padding: 15px; background: #ff6b6b; color: white; border-radius: 8px;">
                <p><strong>✗ Not voted yet</strong></p>
                <small>Please cast your vote</small>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Student Dashboard</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($student['student_number']); ?></span>
                </div>
            </header>
            
            <div class="welcome-message" style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 30px;">
                <h2>Welcome, <?php echo htmlspecialchars($student['full_name']); ?>!</h2>
                <p>Your participation matters. Cast your vote for the Student Union positions.</p>
            </div>
            
            <div class="student-info" style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 30px;">
                <h3>Your Information</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 15px;">
                    <div>
                        <strong>Student Number:</strong>
                        <p><?php echo htmlspecialchars($student['student_number']); ?></p>
                    </div>
                    <div>
                        <strong>Full Name:</strong>
                        <p><?php echo htmlspecialchars($student['full_name']); ?></p>
                    </div>
                    <div>
                        <strong>Email:</strong>
                        <p><?php echo htmlspecialchars($student['email']); ?></p>
                    </div>
                    <div>
                        <strong>Year Level:</strong>
                        <p><?php echo htmlspecialchars($student['year_level']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="positions-list" style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 30px;">
                <h3>Available Positions</h3>
                
                <?php if (mysqli_num_rows($positions_result) > 0): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                        <?php while ($position = mysqli_fetch_assoc($positions_result)): 
                            $position_id = $position['position_id'];
                            $candidate_count = mysqli_fetch_assoc(mysqli_query($conn, 
                                "SELECT COUNT(*) as count FROM candidates WHERE position_id = $position_id"))['count'];
                        ?>
                            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #4a6ee0;">
                                <h4><?php echo htmlspecialchars($position['position_name']); ?></h4>
                                <p style="color: #666; margin: 10px 0;"><?php echo htmlspecialchars($position['position_description']); ?></p>
                                <div style="display: flex; justify-content: space-between; color: #888; font-size: 0.9rem;">
                                    <span>Candidates: <?php echo $candidate_count; ?></span>
                                    <span>Max Votes: <?php echo $position['max_votes']; ?></span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>No positions available at the moment.</p>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center;">
                <a href="vote.php?token=<?php echo $token; ?>&type=student" class="btn btn-primary btn-large">Cast Your Vote Now</a>
            </div>
        </div>
    </div>
</body>
</html>