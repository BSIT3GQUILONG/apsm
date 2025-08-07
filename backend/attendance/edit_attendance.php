<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;

    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Student authentication required";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    $required = ['attendance_id', 'attendance_date', 'status_id', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    $attendance_id = intval($_POST['attendance_id']);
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

    // Validate attendance ownership
    $check_stmt = $mysqli->prepare("
        SELECT a.attendance_id 
        FROM attendance a
        JOIN subjects s ON a.subject_id = s.subject_id
        WHERE a.attendance_id = ? 
          AND s.student_id = ?
    ");
    $check_stmt->bind_param("ii", $attendance_id, $student_id);
    if (!$check_stmt->execute() || $check_stmt->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Attendance record not found or unauthorized";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $check_stmt->close();

    // Update attendance
    try {
        $mysqli->begin_transaction();

        $stmt = $mysqli->prepare("
            UPDATE attendance a
            JOIN subjects s ON a.subject_id = s.subject_id
            SET 
                a.attendance_date = ?,
                a.status_id = ?
            WHERE a.attendance_id = ? 
              AND s.student_id = ?
        ");
        
        $stmt->bind_param("siii", $attendance_date, $status_id, $attendance_id, $student_id);

        if (!$stmt->execute()) {
            throw new Exception("Update failed: " . $stmt->error);
        }

        $mysqli->commit();
        $_SESSION['success'] = "Attendance updated successfully!";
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