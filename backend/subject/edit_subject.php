<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $componentMap = [
        'exam_weight' => 1,
        'quiz_weight' => 2,
        'attendance_weight' => 3,
        'task_weight' => 4
    ];

    $student_id = $_SESSION['student_id'];
    $subject_id = (int)$_POST['subject_id'];
    $subject_name = $mysqli->real_escape_string($_POST['subject_name']);
    $subject_code = $mysqli->real_escape_string($_POST['subject_code']);

    // Validate weights
    $total = (float)$_POST['exam_weight'] + (float)$_POST['quiz_weight'] + 
            (float)$_POST['attendance_weight'] + (float)$_POST['task_weight'];
    if (round($total, 2) !== 100.00) {
        $_SESSION['error'] = "Weights must sum to 100%";
        header("Location: /apsm/index.php?main=subjects");
        exit();
    }

    // Check subject uniqueness (scoped to student)
    $check_stmt = $mysqli->prepare("
        SELECT subject_id 
        FROM subjects 
        WHERE (subject_name = ? OR subject_code = ?) 
          AND student_id = ? 
          AND subject_id != ?
    ");
    $check_stmt->bind_param("ssii", $subject_name, $subject_code, $student_id, $subject_id);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Subject name/code already exists!";
        header("Location: /apsm/index.php?main=subjects");
        exit();
    }
    $check_stmt->close();

    // Update subject
    $mysqli->begin_transaction();
    try {
        $stmt = $mysqli->prepare("
            UPDATE subjects 
            SET subject_name = ?, subject_code = ? 
            WHERE subject_id = ? AND student_id = ?
        ");
        $stmt->bind_param("ssii", $subject_name, $subject_code, $subject_id, $student_id);
        $stmt->execute();
        $stmt->close();

        // Update weights
        $mysqli->query("DELETE FROM component_weight WHERE subject_id = $subject_id");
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
        $_SESSION['success'] = "Subject updated!";
    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }

    header("Location: /apsm/index.php?main=subjects");
    exit();
} else {
    $_SESSION['error'] = "Invalid request!";
    header("Location: /apsm/index.php?main=subjects");
    exit();
}
?>