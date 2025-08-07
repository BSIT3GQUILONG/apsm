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
    $required = ['quiz_id', 'quiz_number', 'quiz_date', 'quiz_item', 'quiz_score', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize inputs
    $quiz_id = intval($_POST['quiz_id']);
    $quiz_number = intval($_POST['quiz_number']);
    $quiz_date = $mysqli->real_escape_string(trim($_POST['quiz_date']));
    $quiz_item = intval($_POST['quiz_item']);
    $quiz_score = floatval($_POST['quiz_score']);
    $subject_id = intval($_POST['subject_id']);
    $student_id = $_SESSION['student_id'];

    // Validate quiz number
    if ($quiz_number < 1) {
        $_SESSION['error'] = "Quiz number must be a positive integer";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate score range
    if ($quiz_score < 0 || $quiz_score > $quiz_item) {
        $_SESSION['error'] = "Score must be between 0 and $quiz_item";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate quiz ownership
    $check_stmt = $mysqli->prepare("
        SELECT q.quiz_id 
        FROM quizzes q
        JOIN subjects s ON q.subject_id = s.subject_id
        WHERE q.quiz_id = ? 
          AND s.student_id = ?
    ");
    $check_stmt->bind_param("ii", $quiz_id, $student_id);
    if (!$check_stmt->execute() || $check_stmt->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Attendance record not found or unauthorized";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $check_stmt->close();

    // Update quiz
    try {
        $mysqli->begin_transaction();

        $stmt = $mysqli->prepare("
            UPDATE quizzes q
            JOIN subjects s ON q.subject_id = s.subject_id
            SET 
                q.quiz_number = ?,
                q.quiz_date = ?,
                q.quiz_item = ?,
                q.quiz_score = ?
            WHERE q.quiz_id = ? 
            AND s.student_id = ?
        ");
        
        $stmt->bind_param(
            "isiiii",
            $quiz_number,
            $quiz_date,
            $quiz_item,
            $quiz_score,
            $quiz_id,
            $student_id
        );

        if (!$stmt->execute()) {
            throw new Exception("Update failed: " . $stmt->error);
        }

        $mysqli->commit();
        $_SESSION['success'] = "Quiz #$quiz_number updated successfully!";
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