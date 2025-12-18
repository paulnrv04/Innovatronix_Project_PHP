<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        error_log("VALIDATION FAILED: Empty fields detected");
        error_log("  name empty: " . (empty($name) ? 'YES' : 'NO'));
        error_log("  email empty: " . (empty($email) ? 'YES' : 'NO'));
        error_log("  subject empty: " . (empty($subject) ? 'YES' : 'NO'));
        error_log("  message empty: " . (empty($message) ? 'YES' : 'NO'));
        
        header('Location: contact.php?error=empty');
        exit();
    }
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        error_log("VALIDATION FAILED: Invalid email format");
        header('Location: contact.php?error=email');
        exit();
    }
    
    // Sanitize data
    $name = htmlspecialchars($name);
    $email = htmlspecialchars($email);
    $subject = htmlspecialchars($subject);
    $message = htmlspecialchars($message);
    
    // Insert into database
    $stmt = $conn->prepare('INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $name, $email, $subject, $message);
    
    if ($stmt->execute()) {
        error_log("SUCCESS: Data inserted into database");
        header('Location: contact.php?success=true');
        exit();
    } else {
        error_log("DATABASE ERROR: " . $stmt->error);
        header('Location: contact.php?error=db');
        exit();
    }
    
    $stmt->close();
    $conn->close();
} else {
    error_log("ERROR: Not a POST request");
    header('Location: contact.php');
    exit();
}
?>