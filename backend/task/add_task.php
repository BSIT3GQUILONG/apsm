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
    $required = ['task_name', 'task_date', 'category_id', 'task_score', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize inputs
    $task_name = $mysqli->real_escape_string(trim($_POST['task_name']));
    $task_date = $mysqli->real_escape_string(trim($_POST['task_date']));
    $category_id = intval($_POST['category_id']);
    $task_item = intval($_POST['task_item']);
    $task_score = intval($_POST['task_score']);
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
        // Insert task record
        $stmt = $mysqli->prepare("
            INSERT INTO tasks 
                (task_name, task_date, category_id, task_item, task_score, subject_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
    
        
        if (!$stmt) throw new Exception("Prepare failed: " . $mysqli->error);
        
        $stmt->bind_param(
            "ssiiii",
            $task_name,
            $task_date,
            $category_id,
            $task_item,
            $task_score,
            $subject_id
        );

        if (!$stmt->execute()) throw new Exception("Execution failed: " . $stmt->error);
        
        $stmt->close();
        $mysqli->commit();
        
        $_SESSION['success'] = "Task '$task_name' added successfully!";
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