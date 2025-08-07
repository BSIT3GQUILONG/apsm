<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Authentication required";
        header("Location: /apsm/auth.php");
        exit();
    }

    // Sanitize and validate email
    $new_email = filter_var($_POST['new_email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Validate inputs
    if (empty($new_email) || empty($password)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Check if email exists
    $check_stmt = $mysqli->prepare("SELECT student_id FROM students WHERE email = ? AND student_id != ?");
    $check_stmt->bind_param("si", $new_email, $_SESSION['student_id']);
    
    if (!$check_stmt->execute()) {
        $_SESSION['error'] = "Database error";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }
    
    $check_result = $check_stmt->get_result();
    if ($check_result->num_rows > 0) {
        $_SESSION['error'] = "Email already in use";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }
    $check_stmt->close();

    // Get student data
    $student_id = $_SESSION['student_id'];
    $stmt = $mysqli->prepare("SELECT student_id, password FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);
    
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Database error";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }
    
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    // Verify student exists
    if (!$student) {
        $_SESSION['error'] = "Student not found";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Verify password
    if (!password_verify($password, $student['password'])) {
        $_SESSION['error'] = "Invalid password";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    // Update email
    $update_stmt = $mysqli->prepare("UPDATE students SET email = ? WHERE student_id = ?");
    $update_stmt->bind_param("si", $new_email, $student_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Email updated successfully";
        $_SESSION['student_email'] = $new_email; // Update session email
    } else {
        $_SESSION['error'] = "Update failed: " . $mysqli->error;
    }
    
    $update_stmt->close();
    header("Location: /apsm/index.php?main=settings");
    exit();
}