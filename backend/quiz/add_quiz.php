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
    $required = ['quiz_number', 'quiz_date', 'quiz_item', 'quiz_score', 'subject_id'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /apsm/subject.php?id=" . $subject_id);
            exit();
        }
    }

    // Sanitize inputs
    $quiz_number = intval($_POST['quiz_number']);
    $quiz_date = $mysqli->real_escape_string(trim($_POST['quiz_date']));
    $subject_id = intval($_POST['subject_id']);
    $student_id = $_SESSION['student_id'];

    // Validate quiz number
    if ($quiz_number < 1) {
        $_SESSION['error'] = "Quiz number must be a positive integer";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate quiz items (total questions)
    $quiz_item = filter_var($_POST['quiz_item'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    if (!$quiz_item) {
        $_SESSION['error'] = "Total items must be a positive whole number";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

    // Validate quiz score
    $quiz_score = filter_var($_POST['quiz_score'], FILTER_VALIDATE_FLOAT, [
        'options' => ['min_range' => 0, 'max_range' => $quiz_item]
    ]);
    if ($quiz_score === false) {
        $_SESSION['error'] = "Score must be between 0 and $quiz_item";
        header("Location: /apsm/subject.php?id=" . $subject_id);
        exit();
    }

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
        // Insert quiz record
        $stmt = $mysqli->prepare("
            INSERT INTO quizzes 
                (quiz_number, quiz_date, quiz_item, quiz_score, subject_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        if (!$stmt) throw new Exception("Prepare failed: " . $mysqli->error);
        
        $stmt->bind_param(
            "isiii",
            $quiz_number,
            $quiz_date,
            $quiz_item,
            $quiz_score,
            $subject_id
        );

        if (!$stmt->execute()) throw new Exception("Execution failed: " . $stmt->error);
        
        $stmt->close();
        $mysqli->commit();
        
        $_SESSION['success'] = "Quiz #$quiz_number recorded! Score: $quiz_score/$quiz_item";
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