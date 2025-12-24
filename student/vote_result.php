<?php
require_once '../config/db.php';

// Check if student is logged in
$student = is_logged_in('student');
if (!$student) {
    redirect('../student/student_login.php');
}

// Check if student has voted
if (!$student['has_voted']) {
    redirect("dashboard.php?token={$_GET['token']}&type=student");
}

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Confirmation</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Student Portal</h3>
                <p>Welcome, <?php echo htmlspecialchars($student['full_name']); ?></p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php?token=<?php echo $token; ?>&type=student">Dashboard</a></li>
                    <li class="active"><a href="vote_result.php?token=<?php echo $token; ?>&type=student">Vote Result</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
            
            <div style="margin-top: 20px; padding: 15px; background: #28a745; color: white; border-radius: 8px;">
                <p><strong>✓ Vote Submitted</strong></p>
                <small><?php echo date('M d, Y H:i', strtotime($student['voted_at'])); ?></small>
            </div>
        </div>
        
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Vote Confirmation</h1>
            </header>
            
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 80px; color: #28a745; margin-bottom: 20px;">✓</div>
                <h2 style="color: #333; margin-bottom: 15px;">Thank You for Voting!</h2>
                <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                    Your vote has been successfully recorded. Thank you for participating in the Student Union elections.
                </p>
                
                <div style="background: white; padding: 30px; border-radius: 15px; max-width: 500px; margin: 0 auto; text-align: left;">
                    <h3 style="margin-bottom: 20px; color: #333;">Voting Summary</h3>
                    
                    <?php
                    // Get student's votes
                    $votes_sql = "SELECT p.position_name, s.full_name as candidate_name 
                                 FROM votes v
                                 JOIN positions p ON v.position_id = p.position_id
                                 JOIN candidates c ON v.candidate_id = c.candidate_id
                                 JOIN students s ON c.student_id = s.student_id
                                 WHERE v.student_id = {$student['student_id']}";
                    $votes_result = mysqli_query($conn, $votes_sql);
                    
                    if (mysqli_num_rows($votes_result) > 0) {
                        echo '<ul style="list-style: none;">';
                        while ($vote = mysqli_fetch_assoc($votes_result)) {
                            echo '<li style="padding: 10px 0; border-bottom: 1px solid #eee;">';
                            echo '<strong>' . htmlspecialchars($vote['position_name']) . ':</strong> ';
                            echo htmlspecialchars($vote['candidate_name']);
                            echo '</li>';
                        }
                        echo '</ul>';
                    }
                    ?>
                </div>
                
                <div style="margin-top: 40px;">
                    <a href="../index.php" class="btn btn-primary">Return to Home</a>
                    <a href="../logout.php" style="margin-left: 15px;" class="btn btn-secondary">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>