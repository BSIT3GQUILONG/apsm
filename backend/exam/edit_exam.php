<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check student authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Student authentication required";
        header("Location: auth.php");
        exit();
    }

    // Validate required fields
    $required = ['exam_id', 'exam_date', 'type_id', 'exam_item', 'exam_score', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize inputs
    $exam_id = intval($_POST['exam_id']);
    $exam_date = $mysqli->real_escape_string($_POST['exam_date']);
    $type_id = intval($_POST['type_id']);
    $exam_item = intval($_POST['exam_item']);
    $exam_score = intval($_POST['exam_score']);
    $subject_id = intval($_POST['subject_id']);
    $student_id = $_SESSION['student_id'];

    // Validate score range
    if ($exam_score < 0 || $exam_score > $exam_item) {
        $_SESSION['error'] = "Score must be between 0 and $exam_item";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate exam ownership
    $check_stmt = $mysqli->prepare("
        SELECT e.exam_id 
        FROM exams e
        JOIN subjects s ON e.subject_id = s.subject_id
        WHERE e.exam_id = ? 
        AND s.student_id = ?
    ");
    $check_stmt->bind_param("ii", $exam_id, $student_id);
    if (!$check_stmt->execute() || $check_stmt->get_result()->num_rows === 0) {
        $_SESSION['error'] = "Exam record not found or unauthorized";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }
    $check_stmt->close();

    // Update exam
    try {
        $mysqli->begin_transaction();

        $stmt = $mysqli->prepare("
            UPDATE exams SET 
                exam_date = ?,
                type_id = ?,
                exam_item = ?,
                exam_score = ?
            WHERE exam_id = ? 
            AND subject_id IN (SELECT subject_id FROM subjects WHERE student_id = ?)
        ");
        
        $stmt->bind_param(
            "siidii",
            $exam_date,
            $type_id,
            $exam_item,
            $exam_score,
            $exam_id,
            $student_id
        );

        if (!$stmt->execute()) {
            throw new Exception("Update failed: " . $stmt->error);
        }

        $mysqli->commit();
        $_SESSION['success'] = "Exam updated successfully!";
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