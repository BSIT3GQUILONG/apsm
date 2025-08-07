<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Authentication required";
        header("Location: /apsm/auth.php");
        exit();
    }

    // Validate required fields
    $required = ['new_password', 'confirm_password', 'old_password'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required";
            header("Location: /apsm/index.php?main=settings");
            exit();
        }
    }

    // Get inputs
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $old_password = $_POST['old_password'];
    $student_id = $_SESSION['student_id'];

    // Validate password match
    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = "New passwords do not match";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Validate password complexity
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $new_password)) {
        $_SESSION['error'] = "Password must be 8 characters long with at least one capital letter and a number";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Get current password
    $stmt = $mysqli->prepare("SELECT password FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);
    
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Database error";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }
    
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    // Verify old password
    if (!password_verify($old_password, $student['password'])) {
        $_SESSION['error'] = "Invalid old password";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Check if new password is different
    if (password_verify($new_password, $student['password'])) {
        $_SESSION['error'] = "New password must be different from old password";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Update password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $update_stmt = $mysqli->prepare("UPDATE students SET password = ? WHERE student_id = ?");
    $update_stmt->bind_param("si", $hashed_password, $student_id);

    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Password updated successfully";
        // Update session if needed
        $_SESSION['student_password'] = $hashed_password; // Optional
    } else {
        $_SESSION['error'] = "Password update failed: " . $mysqli->error;
    }
    
    $update_stmt->close();
    header("Location: /apsm/index.php?main=settings");
    exit();
}