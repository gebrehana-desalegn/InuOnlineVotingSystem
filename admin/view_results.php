<?php
require_once '../config/db.php';

// Check if admin is logged in
$admin = is_logged_in('admin');
if (!$admin) {
    redirect('../admin/admin_login.php');
}

// Get positions
$positions_result = mysqli_query($conn, "SELECT * FROM positions WHERE is_active = TRUE");

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results</title>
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
                    <li><a href="add_student.php?token=<?php echo $token; ?>&type=admin">Add Students</a></li>
                    <li><a href="add_position.php?token=<?php echo $token; ?>&type=admin">Add Position</a></li>
                    <li><a href="add_candidate.php?token=<?php echo $token; ?>&type=admin">Add Candidate</a></li>
                    <li class="active"><a href="view_results.php?token=<?php echo $token; ?>&type=admin">View Results</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Election Results</h1>
            </header>
            
            <div class="results-container">
                <?php while ($position = mysqli_fetch_assoc($positions_result)): ?>
                    <div class="position-results">
                        <h2><?php echo htmlspecialchars($position['position_name']); ?></h2>
                        
                        <?php
                        $position_id = $position['position_id'];
                        $sql = "SELECT c.candidate_id, s.full_name, s.student_number, 
                                       c.campaign_slogan, c.votes
                                FROM candidates c
                                JOIN students s ON c.student_id = s.student_id
                                WHERE c.position_id = $position_id AND c.is_active = TRUE
                                ORDER BY c.votes DESC";
                        
                        $candidates_result = mysqli_query($conn, $sql);
                        $total_votes = 0;
                        $candidates_data = [];
                        
                        while ($candidate = mysqli_fetch_assoc($candidates_result)) {
                            $candidates_data[] = $candidate;
                            $total_votes += $candidate['votes'];
                        }
                        ?>
                        
                        <div class="results-summary">
                            <p>Total Votes: <?php echo $total_votes; ?></p>
                        </div>
                        
                        <table>
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th>Student Number</th>
                                    <th>Slogan</th>
                                    <th>Votes</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidates_data as $candidate): 
                                    $percentage = $total_votes > 0 ? round(($candidate['votes'] / $total_votes) * 100, 2) : 0;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($candidate['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($candidate['student_number']); ?></td>
                                        <td><?php echo htmlspecialchars($candidate['campaign_slogan']); ?></td>
                                        <td><?php echo $candidate['votes']; ?></td>
                                        <td><?php echo $percentage; ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>