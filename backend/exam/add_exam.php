<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize subject_id first
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;

    // Check student authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Student authentication required";
        header("Location: auth.php");
        exit();
    }

    // Validate required fields
    $required = ['exam_date', 'type_id', 'exam_item', 'exam_score', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize and validate inputs
    $exam_date = $mysqli->real_escape_string(trim($_POST['exam_date']));
    $type_id = intval($_POST['type_id']);
    $exam_item = intval($_POST['exam_item']);
    $exam_score = floatval($_POST['exam_score']);
    $student_id = $_SESSION['student_id'];

    // Validate exam items (total questions)
    $exam_item = filter_var($_POST['exam_item'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    if (!$exam_item) {
        $_SESSION['error'] = "Total items must be a positive whole number";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate exam score (absolute points)
    $exam_score = filter_var($_POST['exam_score'], FILTER_VALIDATE_FLOAT, [
        'options' => ['min_range' => 0, 'max_range' => $exam_item]
    ]);
    if ($exam_score === false) {
        $_SESSION['error'] = "Score must be between 0 and $exam_item";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate exam type exists
    $type_check = $mysqli->prepare("SELECT type_id FROM exam_type WHERE type_id = ?");
    $type_check->bind_param("i", $type_id);
    if (!$type_check->execute() || $type_check->get_result()->num_rows === 0) {
        $type_check->close();
        $_SESSION['error'] = "Invalid exam type";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $type_check->close();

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
        // Insert exam record
        $stmt = $mysqli->prepare("
            INSERT INTO exams 
                (exam_date, type_id, exam_item, exam_score, subject_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        if (!$stmt) throw new Exception("Prepare failed: " . $mysqli->error);
        
        $stmt->bind_param("siidi", $exam_date, $type_id, $exam_item, $exam_score, $subject_id);

        if (!$stmt->execute()) throw new Exception("Execution failed: " . $stmt->error);
        
        $stmt->close();
        $mysqli->commit();
        
        $_SESSION['success'] = "Exam recorded successfully! Score: $exam_score/$exam_item";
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