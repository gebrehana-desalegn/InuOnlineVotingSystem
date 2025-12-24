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

$success = '';
$error = '';

// Get all positions with their candidates
$positions_sql = "SELECT * FROM positions WHERE is_active = TRUE";
$positions_result = mysqli_query($conn, $positions_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $votes = $_POST['votes'];
    $all_valid = true;
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        foreach ($votes as $position_id => $candidate_id) {
            if (empty($candidate_id)) {
                $all_valid = false;
                $error = "Please vote for all positions!";
                break;
            }
            
            // Insert vote
            $sql = "INSERT INTO votes (student_id, position_id, candidate_id) 
                    VALUES ({$student['student_id']}, $position_id, $candidate_id)";
            if (!mysqli_query($conn, $sql)) {
                throw new Exception("Error recording vote: " . mysqli_error($conn));
            }
            
            // Update candidate votes
            $update_sql = "UPDATE candidates SET votes = votes + 1 WHERE candidate_id = $candidate_id";
            if (!mysqli_query($conn, $update_sql)) {
                throw new Exception("Error updating candidate votes: " . mysqli_error($conn));
            }
        }
        
        if ($all_valid) {
            // Update student voting status
            $update_student = "UPDATE students SET has_voted = TRUE, voted_at = NOW() 
                              WHERE student_id = {$student['student_id']}";
            if (!mysqli_query($conn, $update_student)) {
                throw new Exception("Error updating student status: " . mysqli_error($conn));
            }
            
            mysqli_commit($conn);
            redirect("vote_result.php?token={$_GET['token']}&type=student");
        } else {
            mysqli_rollback($conn);
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "An error occurred: " . $e->getMessage();
    }
}

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Your Vote</title>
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
                    <li class="active"><a href="vote.php?token=<?php echo $token; ?>&type=student">Cast Vote</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Cast Your Vote</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($student['student_number']); ?></span>
                </div>
            </header>
            
            <div class="voting-container">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div style="background: white; padding: 25px; border-radius: 15px; margin-bottom: 30px;">
                    <h2>Voting Instructions</h2>
                    <p>1. Select one candidate for each position</p>
                    <p>2. You can only vote once</p>
                    <p>3. Review your choices before submitting</p>
                </div>
                
                <form method="POST" action="">
                    <?php
                    while ($position = mysqli_fetch_assoc($positions_result)) {
                        $position_id = $position['position_id'];
                        $candidates_sql = "SELECT c.*, s.full_name, s.student_number 
                                          FROM candidates c 
                                          JOIN students s ON c.student_id = s.student_id 
                                          WHERE c.position_id = $position_id AND c.is_active = TRUE";
                        $candidates_result = mysqli_query($conn, $candidates_sql);
                        
                        echo '<div class="position-card">';
                        echo '<h3>' . htmlspecialchars($position['position_name']) . '</h3>';
                        echo '<p style="color: #666; margin-bottom: 20px;">' . htmlspecialchars($position['position_description']) . '</p>';
                        
                        if (mysqli_num_rows($candidates_result) > 0) {
                            echo '<div class="candidate-options">';
                            while ($candidate = mysqli_fetch_assoc($candidates_result)) {
                                echo '<label class="candidate-option">';
                                echo '<div class="candidate-info">';
                                echo '<input type="radio" name="votes[' . $position_id . ']" 
                                          value="' . $candidate['candidate_id'] . '" required>';
                                echo '<div>';
                                echo '<h4>' . htmlspecialchars($candidate['full_name']) . '</h4>';
                                echo '<p style="color: #666;">' . htmlspecialchars($candidate['campaign_slogan']) . '</p>';
                                echo '<small>Student #: ' . htmlspecialchars($candidate['student_number']) . '</small>';
                                echo '</div>';
                                echo '</div>';
                                echo '</label>';
                            }
                            echo '</div>';
                        } else {
                            echo '<p>No candidates available for this position.</p>';
                        }
                        
                        echo '</div>';
                    }
                    ?>
                    
                    <div style="text-align: center; margin-top: 40px;">
                        <button type="submit" class="btn btn-primary btn-large">Submit Your Vote</button>
                        <a href="dashboard.php?token=<?php echo $token; ?>&type=student" 
                           style="margin-left: 15px;" class="btn">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>