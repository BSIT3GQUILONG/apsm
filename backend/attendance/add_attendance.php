<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize subject_id first
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;

    // Check student authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Student authentication required";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate required fields
    $required = ['attendance_date', 'status_id', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize inputs
    $attendance_date = $mysqli->real_escape_string(trim($_POST['attendance_date']));
    $status_id = intval($_POST['status_id']);
    $subject_id = intval($_POST['subject_id']);
    $student_id = $_SESSION['student_id'];

    // Validate status exists
    $status_check = $mysqli->prepare("SELECT status_id FROM attendance_status WHERE status_id = ?");
    $status_check->bind_param("i", $status_id);
    if (!$status_check->execute() || $status_check->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Invalid attendance status";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $status_check->close();

    // Validate subject exists
    $subject_check = $mysqli->prepare("
        SELECT subject_id 
        FROM subjects 
        WHERE subject_id = ? 
        AND student_id = ?
    ");
    $subject_check->bind_param("ii", $subject_id, $student_id);
    if (!$subject_check->execute() || $subject_check->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Invalid subject";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $subject_check->close();

    // Start transaction
    if (!$mysqli->begin_transaction()) {
        $_SESSION['error'] = "Transaction failed to start";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    try {
        // Insert attendance record
        $stmt = $mysqli->prepare("
            INSERT INTO attendance 
                (attendance_date, status_id, subject_id)
            VALUES (?, ?, ?)
        ");
        
        if (!$stmt) throw new Exception("Prepare failed: " . $mysqli->error);
        
        $stmt->bind_param("sii", $attendance_date, $status_id, $subject_id);

        if (!$stmt->execute()) throw new Exception("Execution failed: " . $stmt->error);
        
        $stmt->close();
        $mysqli->commit();
        
        $_SESSION['success'] = "Attendance recorded successfully!";
    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }

    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
} else {
    $_SESSION['error'] = "Invalid request method";
    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
}