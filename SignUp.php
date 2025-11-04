<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method not allowed";
}
    // Get form data
    $fullname = trim($_POST['Fullname']);
    $email = trim($_POST['email']);
    $gender = $_POST['gender'];
    $role = $_POST['role'];
    $password = $_POST['Password'];

    // ----------------------------
    // Validate Email
    // ----------------------------
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // ----------------------------
    // Validate Password Strength
    // Example: min 6 chars, 1 number, 1 uppercase
    // ----------------------------
    if (strlen($password) < 6 || 
        !preg_match("/[0-9]/", $password) || 
        !preg_match("/[A-Z]/", $password)) {
        die("Password must be at least 6 characters, include a number and an uppercase letter.");
    }

    // ----------------------------
    // Check for Duplicate Email
    // ----------------------------
    $stmt = $conn->prepare("SELECT Email FROM Users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Email already registered!");
    }
    $stmt->close();

    // ----------------------------
    // Hash Password
    // ----------------------------
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ----------------------------
    // Generate Custom UserID
    // ----------------------------
    $prefix = ($role === 'Client') ? 'CL' : 'OW';

    $stmt = $conn->prepare("SELECT UserID FROM Users WHERE UserID LIKE ? ORDER BY UserID DESC LIMIT 1");
    $likePattern = $prefix . '%';
    $stmt->bind_param("s", $likePattern);
    $stmt->execute();
    $stmt->bind_result($lastID);
    $stmt->fetch();
    $stmt->close();

    $number = ($lastID) ? intval(substr($lastID, 2)) + 1 : 1;
    $userID = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);

    // ----------------------------
    // Insert into Database
    // ----------------------------
    $stmt = $conn->prepare("INSERT INTO Users (UserID, Fullname, Email, Gender, Role, Password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $userID, $fullname, $email, $gender, $role, $hashedPassword);

    if ($stmt->execute()) {
        // ----------------------------
        // Redirect After Successful Registration
        // ----------------------------
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

?>
