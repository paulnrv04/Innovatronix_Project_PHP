<?php
include 'db_connect.php';
session_start();

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $visit_date = trim($_POST['visit_date'] ?? '');
    $visit_time = trim($_POST['visit_time'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');
    
    // Store form data in session (in case of error)
    $_SESSION['schedule_form'] = [
        'full_name' => $full_name,
        'email' => $email,
        'visit_date' => $visit_date,
        'visit_time' => $visit_time,
        'purpose' => $purpose
    ];
    
    // Validate required fields
    $errors = [];
    
    if (empty($full_name)) {
        $errors[] = 'Full name is required.';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    if (empty($visit_date)) {
        $errors[] = 'Visit date is required.';
    } else {
        // Check if date is in the future
        $selected_date = new DateTime($visit_date);
        $today = new DateTime();
        if ($selected_date < $today) {
            $errors[] = 'Visit date must be in the future.';
        }
    }
    
    if (empty($visit_time)) {
        $errors[] = 'Visit time is required.';
    }
    
    if (empty($purpose)) {
        $errors[] = 'Purpose of visit is required.';
    }
    
    if (!empty($errors)) {
        $_SESSION['schedule_errors'] = $errors;
        header('Location: contact.php?schedule_error=true');
        exit();
    }
    
    $stmt = $conn->prepare('INSERT INTO schedule (full_name, email, visit_date, visit_time, purpose) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssss', $full_name, $email, $visit_date, $visit_time, $purpose);
    
    // Execute the statement
    if ($stmt->execute()) {
        unset($_SESSION['schedule_form']);
        unset($_SESSION['schedule_errors']);
        
        header('Location: contact.php?schedule_success=true');
        exit();
    } else {
        $_SESSION['schedule_errors'] = ['Sorry, there was a database error. Please try again.'];
        header('Location: contact.php?schedule_error=true');
        exit();
    }
    
    $stmt->close();
    $conn->close();
} else {
    header('Location: contact.php');
    exit();
}
?>