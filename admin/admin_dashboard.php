<?php
require_once '../config/db.php';

// Check if admin is logged in
$admin = is_logged_in('admin');
if (!$admin) {
    redirect('../admin/admin_login.php');
}

// Get statistics
$stats = [];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
$stats['total_students'] = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE has_voted = TRUE");
$stats['voted_students'] = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM positions");
$stats['total_positions'] = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM candidates");
$stats['total_candidates'] = mysqli_fetch_assoc($result)['total'];

$voting_percentage = $stats['total_students'] > 0 ? 
    round(($stats['voted_students'] / $stats['total_students']) * 100, 2) : 0;

$token = clean_input($_GET['token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <p>Welcome, <?php echo htmlspecialchars($admin['username']); ?></p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active"><a href="admin_dashboard.php?token=<?php echo $token; ?>&type=admin">Dashboard</a></li>
                    <li><a href="add_students.php?token=<?php echo $token; ?>&type=admin">Add Students</a></li>
                    <li><a href="add_position.php?token=<?php echo $token; ?>&type=admin">Add Position</a></li>
                    <li><a href="add_candidate.php?token=<?php echo $token; ?>&type=admin">Add Candidate</a></li>
                    <li><a href="view_results.php?token=<?php echo $token; ?>&type=admin">View Results</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <header class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <div class="user-info">
                    <span>Admin: <?php echo htmlspecialchars($admin['username']); ?></span>
                </div>
            </header>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Students</h3>
                    <p class="stat-number"><?php echo $stats['total_students']; ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Voted Students</h3>
                    <p class="stat-number"><?php echo $stats['voted_students']; ?></p>
                    <p class="stat-percentage"><?php echo $voting_percentage; ?>%</p>
                </div>
                
                <div class="stat-card">
                    <h3>Positions</h3>
                    <p class="stat-number"><?php echo $stats['total_positions']; ?></p>
                </div>
                
                <div class="stat-card">
                    <h3>Candidates</h3>
                    <p class="stat-number"><?php echo $stats['total_candidates']; ?></p>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h2>Recent Votes</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Position</th>
                            <th>Candidate</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT s.full_name, p.position_name, c.candidate_id, v.voted_at 
                                FROM votes v
                                JOIN students s ON v.student_id = s.student_id
                                JOIN positions p ON v.position_id = p.position_id
                                JOIN candidates c ON v.candidate_id = c.candidate_id
                                ORDER BY v.voted_at DESC LIMIT 10";
                        $result = mysqli_query($conn, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['position_name']) . "</td>";
                                echo "<td>Candidate #" . $row['candidate_id'] . "</td>";
                                echo "<td>" . date('M d, Y H:i', strtotime($row['voted_at'])) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No votes yet</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>