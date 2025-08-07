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
        $required = ['exam_id', 'subject_id', 'exam_date'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("All fields are required");
            }
        }

        // Sanitize inputs
        $exam_id = intval($_POST['exam_id']);
        $subject_id = intval($_POST['subject_id']);
        $input_date = $mysqli->real_escape_string(trim($_POST['exam_date']));

        // Verify exam ownership via subject
        $check_stmt = $mysqli->prepare("
            SELECT e.exam_date 
            FROM exams e
            JOIN subjects s ON e.subject_id = s.subject_id
            WHERE e.exam_id = ? 
            AND s.student_id = ?
        ");
        $check_stmt->bind_param("ii", $exam_id, $student_id);
        
        if (!$check_stmt->execute()) {
            throw new Exception("Database error: Unable to verify exam");
        }
        
        $result = $check_stmt->get_result();
        if ($result->num_rows === 0) {
            throw new Exception("Exam not found or unauthorized");
        }
        
        $exam_data = $result->fetch_assoc();
        $check_stmt->close();

        // Verify date confirmation
        $stored_date = date('Y-m-d', strtotime($exam_data['exam_date']));
        if ($input_date !== $stored_date) {
            throw new Exception("Date confirmation failed - please enter " . date('M j, Y', strtotime($stored_date)));
        }

        // Start transaction
        if (!$mysqli->begin_transaction()) {
            throw new Exception("Failed to start transaction");
        }

        // Delete exam
        $delete_stmt = $mysqli->prepare("
            DELETE e
            FROM exams e
            JOIN subjects s ON e.subject_id = s.subject_id
            WHERE e.exam_id = ?
            AND s.student_id = ?
        ");
        $delete_stmt->bind_param("ii", $exam_id, $student_id);
        
        if (!$delete_stmt->execute()) {
            throw new Exception("Failed to delete exam: " . $delete_stmt->error);
        }
        
        if ($delete_stmt->affected_rows === 0) {
            throw new Exception("No exam found to delete");
        }
        
        $delete_stmt->close();
        $mysqli->commit();

        $_SESSION['success'] = "Exam deleted successfully";
    } catch (Exception $e) {
        if ($mysqli) $mysqli->rollback();
        $_SESSION['error'] = $e->getMessage();
    }

    // Redirect back to subject page
    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
} else {
    $_SESSION['error'] = "Invalid request method";
    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
}