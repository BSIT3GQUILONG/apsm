<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;

    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Student authentication required";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    // Validate required fields
    $required = ['task_id', 'task_name', 'task_date', 'category_id', 'task_item', 'task_score', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize inputs
    $task_id = intval($_POST['task_id']);
    $task_name = $mysqli->real_escape_string(trim($_POST['task_name']));
    $task_date = $mysqli->real_escape_string(trim($_POST['task_date']));
    $category_id = intval($_POST['category_id']);
    $task_item = intval($_POST['task_item']);
    $task_score = floatval($_POST['task_score']);
    $subject_id = intval($_POST['subject_id']);
    $student_id = $_SESSION['student_id'];

    // Validate category exists
    $category_check = $mysqli->prepare("SELECT category_id FROM task_category WHERE category_id = ?");
    $category_check->bind_param("i", $category_id);
    if (!$category_check->execute() || $category_check->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Invalid task category";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $category_check->close();

    // Validate task ownership
    $check_stmt = $mysqli->prepare("
        SELECT t.task_id 
        FROM tasks t
        JOIN subjects s ON t.subject_id = s.subject_id
        WHERE t.task_id = ?
        AND s.student_id = ? 
    ");
    $check_stmt->bind_param("ii", $task_id, $student_id);
    if (!$check_stmt->execute() || $check_stmt->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Task not found or unauthorized";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $check_stmt->close();

    // Update task
    try {
        $mysqli->begin_transaction();

        $stmt = $mysqli->prepare("
            UPDATE tasks t
            JOIN subjects s ON t.subject_id = s.subject_id
            SET 
                t.task_name = ?,
                t.task_date = ?,
                t.category_id = ?,
                t.task_item = ?,
                t.task_score = ?
            WHERE 
                t.task_id = ?
            AND s.student_id = ?
        ");
        
        $stmt->bind_param(
            "ssiiiii",
            $task_name,
            $task_date,
            $category_id,
            $task_item,
            $task_score,
            $task_id,
            $student_id
        );

        if (!$stmt->execute()) {
            throw new Exception("Update failed: " . $stmt->error);
        }

        $mysqli->commit();
        $_SESSION['success'] = "Task updated successfully!";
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