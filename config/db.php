<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_union_voting');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Helper functions
function redirect($url) {
    header("Location: $url");
    exit();
}

function clean_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function is_logged_in($type) {
    if (!isset($_GET['token']) || !isset($_GET['type'])) {
        return false;
    }
    
    $token = clean_input($_GET['token']);
    $user_type = clean_input($_GET['type']);
    
    if ($user_type !== $type) {
        return false;
    }
    
    global $conn;
    
    if ($type === 'student') {
        $sql = "SELECT * FROM students WHERE student_number = '$token'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
    } elseif ($type === 'admin') {
        $sql = "SELECT * FROM admins WHERE username = '$token'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
    }
    
    return false;
}
?>