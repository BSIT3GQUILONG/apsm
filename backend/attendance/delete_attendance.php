<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;
        $student_id = $_SESSION['student_id'] ?? null;

        if (!$student_id) {
            throw new Exception("Authentication required");
        }

        // Validate required fields
        $required = ['attendance_id', 'subject_id', 'attendance_date'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("All fields are required");
            }
        }

        // Sanitize inputs
        $attendance_id = intval($_POST['attendance_id']);
        $subject_id = intval($_POST['subject_id']);
        $input_date = $mysqli->real_escape_string(trim($_POST['attendance_date']));

        // Verify attendance ownership via subject
        $check_stmt = $mysqli->prepare("
            SELECT a.attendance_date 
            FROM attendance a
            JOIN subjects s ON a.subject_id = s.subject_id
            WHERE a.attendance_id = ? 
            AND s.student_id = ?
        ");
        $check_stmt->bind_param("ii", $attendance_id, $student_id);
        
        if (!$check_stmt->execute()) {
            throw new Exception("Database verification error");
        }
        
        $result = $check_stmt->get_result();
        if ($result->num_rows === 0) {
            throw new Exception("Attendance record not found or unauthorized");
        }
        
        $attendance_data = $result->fetch_assoc();
        $check_stmt->close();

        // Verify date confirmation
        $stored_date = date('Y-m-d', strtotime($attendance_data['attendance_date']));
        if ($input_date !== $stored_date) {
            throw new Exception("Date confirmation failed - please enter " . date('M j, Y', strtotime($stored_date)));
        }

        // Start transaction
        if (!$mysqli->begin_transaction()) {
            throw new Exception("Failed to start transaction");
        }

        // Delete attendance with ownership check
        $delete_stmt = $mysqli->prepare("
            DELETE a
            FROM attendance a
            JOIN subjects s ON a.subject_id = s.subject_id
            WHERE a.attendance_id = ?
            AND s.student_id = ?
        ");
        $delete_stmt->bind_param("ii", $attendance_id, $student_id);
        
        if (!$delete_stmt->execute()) {
            throw new Exception("Deletion failed: " . $delete_stmt->error);
        }
        
        if ($delete_stmt->affected_rows === 0) {
            throw new Exception("No matching record found");
        }
        
        $delete_stmt->close();
        $mysqli->commit();

        $_SESSION['success'] = "Attendance record deleted successfully";
    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error'] = $e->getMessage();
    }

    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
} else {
    $_SESSION['error'] = "Invalid request method";
    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
}