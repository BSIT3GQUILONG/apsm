<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Authentication required";
        header("Location: /apsm/auth.php");
        exit();
    }

    // Sanitize inputs
    $new_name = htmlspecialchars($_POST['new_name'], ENT_QUOTES, 'UTF-8');
    $password = $_POST['password'];

    // Validate inputs
    if (empty($new_name) || empty($password)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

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

    // Update name
    $update_stmt = $mysqli->prepare("UPDATE students SET student_name = ? WHERE student_id = ?");
    $update_stmt->bind_param("si", $new_name, $student_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Name updated successfully";
        $_SESSION['student_name'] = $new_name; // Update session name
    } else {
        $_SESSION['error'] = "Update failed: " . $mysqli->error;
    }
    
    $update_stmt->close();
    header("Location: /apsm/index.php?main=settings");
    exit();
}