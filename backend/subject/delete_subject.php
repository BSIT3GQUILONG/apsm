<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Authentication required";
        header("Location: /apsm/auth.php");
        exit();
    }

    $student_id = $_SESSION['student_id'];
    $subject_id = $_POST['subject_id'];
    $subject_code = $_POST['subject_code'];

    // Verify subject belongs to student
    $stmt = $mysqli->prepare("
        SELECT subject_code 
        FROM subjects 
        WHERE subject_id = ? AND student_id = ?
    ");
    $stmt->bind_param("ii", $subject_id, $student_id);
    $stmt->execute();
    $subject = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$subject || $subject['subject_code'] !== $subject_code) {
        $_SESSION['error'] = "Invalid subject code";
        header("Location: /apsm/index.php?main=subjects");
        exit();
    }

    // Delete subject
    $delete_stmt = $mysqli->prepare("
        DELETE FROM subjects 
        WHERE subject_id = ? AND student_id = ?
    ");
    $delete_stmt->bind_param("ii", $subject_id, $student_id);
    $delete_stmt->execute();

    if ($delete_stmt->affected_rows === 0) {
        $_SESSION['error'] = "Deletion failed";
    } else {
        $_SESSION['success'] = "Subject deleted";
    }

    $delete_stmt->close();
    header("Location: /apsm/index.php?main=subjects");
    exit();
}

header("Location: /apsm/index.php?main=subjects");
exit();
?>