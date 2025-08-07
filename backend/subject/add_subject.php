<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $componentMap = [
        'exam_weight' => 1,
        'quiz_weight' => 2,
        'attendance_weight' => 3,
        'task_weight' => 4
    ];

    // Validate required fields
    $required = ['subject_name', 'subject_code', 'exam_weight', 'quiz_weight', 'attendance_weight', 'task_weight'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/index.php?main=dashboard");
            exit();
        }
    }

    // Validate weights sum to 100
    $total = (float)$_POST['exam_weight'] + 
            (float)$_POST['quiz_weight'] + 
            (float)$_POST['attendance_weight'] + 
            (float)$_POST['task_weight'];
    
    if (round($total, 2) !== 100.00) {
        $_SESSION['error'] = "Component weights must add up to 100%";
        header("Location: /apsm/index.php?main=dashboard");
        exit();
    }

    // Sanitize inputs
    $student_id = $_SESSION['student_id'];
    $subject_name = $mysqli->real_escape_string($_POST['subject_name']);
    $subject_code = $mysqli->real_escape_string($_POST['subject_code']);

    // Check for existing subject (scoped to student)
    $check_stmt = $mysqli->prepare("
        SELECT subject_id 
        FROM subjects 
        WHERE (subject_name = ? OR subject_code = ?) 
          AND student_id = ?
        LIMIT 1
    ");
    $check_stmt->bind_param("ssi", $subject_name, $subject_code, $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $_SESSION['error'] = "Subject name or code already exists!";
        header("Location: /apsm/index.php?main=dashboard");
        exit();
    }
    $check_stmt->close();

    // Start transaction
    $mysqli->begin_transaction();

    try {
        // Insert subject with student_id
        $stmt = $mysqli->prepare("
            INSERT INTO subjects (subject_name, subject_code, student_id) 
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("ssi", $subject_name, $subject_code, $student_id);
        $stmt->execute();
        $subject_id = $mysqli->insert_id;
        $stmt->close();

        // Insert component weights
        $weightStmt = $mysqli->prepare("
            INSERT INTO component_weight (subject_id, component_id, weight) 
            VALUES (?, ?, ?)
        ");
        foreach ($componentMap as $field => $component_id) {
            $weight = (float)$_POST[$field] / 100.0;
            $weightStmt->bind_param("iid", $subject_id, $component_id, $weight);
            $weightStmt->execute();
        }
        $weightStmt->close();

        $mysqli->commit();
        $_SESSION['success'] = "Subject added successfully!";
    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }

    header("Location: /apsm/index.php?main=dashboard");
    exit();
} else {
    $_SESSION['error'] = "Invalid request method!";
    header("Location: /apsm/index.php?main=dashboard");
    exit();
}
?>