<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Method not allowed");
}

// Get form data
$email = trim($_POST['email']);
$password = $_POST['Password'];

// ----------------------------
// Validate Input
// ----------------------------
if (empty($email) || empty($password)) {
    die("Email and password are required");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

// ----------------------------
// Check Login Credentials
// ----------------------------
// IMPORTANT: Passwords should be hashed in the database using password_hash()
$stmt = $conn->prepare("SELECT UserID, email, password FROM Users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password (assumes passwords are hashed in database)
    if (password_verify($password, $user['password'])) {
        // Login successful - create session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        
        // Redirect to index page
        header("Location: index.html");
        exit();
    } else {
        die("Invalid email or password");
    }
} else {
    die("Invalid email or password");
}

$stmt->close();
$conn->close();
?>