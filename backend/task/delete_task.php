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
        $required = ['task_id', 'subject_id', 'task_date'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("All fields are required");
            }
        }

        // Sanitize inputs
        $task_id = intval($_POST['task_id']);
        $subject_id = intval($_POST['subject_id']);
        $input_date = $mysqli->real_escape_string(trim($_POST['task_date']));
        $student_id = $_SESSION['student_id'];

        // Verify task ownership
        $check_stmt = $mysqli->prepare("
            SELECT t.task_date 
            FROM tasks t
            JOIN subjects s ON t.subject_id = s.subject_id
            WHERE t.task_id = ? 
            AND s.student_id = ?
        ");
        $check_stmt->bind_param("ii", $task_id, $student_id);
        
        if (!$check_stmt->execute()) {
            throw new Exception("Database error: Unable to verify task");
        }
        
        $result = $check_stmt->get_result();
        if ($result->num_rows === 0) {
            throw new Exception("Task not found or unauthorized");
        }
        
        $task_data = $result->fetch_assoc();
        $check_stmt->close();

        // Verify date confirmation
        $stored_date = date('Y-m-d', strtotime($task_data['task_date']));
        if ($input_date !== $stored_date) {
            throw new Exception("Date confirmation failed - please enter " . date('M j, Y', strtotime($stored_date)));
        }

        // Start transaction
        if (!$mysqli->begin_transaction()) {
            throw new Exception("Failed to start transaction");
        }

        // Delete task
        $delete_stmt = $mysqli->prepare("
            DELETE t
            FROM tasks t
            JOIN subjects s ON t.subject_id = s.subject_id
            WHERE t.task_id = ? 
            AND s.student_id = ?
        ");
        $delete_stmt->bind_param("ii", $task_id, $student_id);
        
        if (!$delete_stmt->execute()) {
            throw new Exception("Failed to delete task: " . $delete_stmt->error);
        }
        
        if ($delete_stmt->affected_rows === 0) {
            throw new Exception("No task found to delete");
        }
        
        $delete_stmt->close();
        $mysqli->commit();

        $_SESSION['success'] = "Task deleted successfully";
    } catch (Exception $e) {
        if ($mysqli) $mysqli->rollback();
        $_SESSION['error'] = $e->getMessage();
    }

    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
} else {
    $_SESSION['error'] = "Invalid request method";
    header("Location: /apsm/subject.php?id=" . $subject_id);
    exit();
}