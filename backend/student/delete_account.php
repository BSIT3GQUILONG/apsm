<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check authentication
    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error'] = "Authentication required";
        header("Location: /apsm/auth.php");
        exit();
    }

    // Validate required fields
    if (empty($_POST['password'])) {
        $_SESSION['error'] = "Password is required";
        header("Location: /apsm/index.php?main=settings");
        exit();
    }

    $student_id = $_SESSION['student_id'];
    $password   = $_POST['password'];

    try {
        // 1) Verify password
        $stmt = $mysqli->prepare("SELECT password FROM students WHERE student_id = ?");
        $stmt->bind_param("i", $student_id);
        if (!$stmt->execute()) {
            throw new Exception("Database error while verifying password");
        }
        $result  = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();

        if (!$student || !password_verify($password, $student['password'])) {
            $_SESSION['error'] = "Invalid password";
            header("Location: /apsm/index.php?main=settings");
            exit();
        }

        // 2) Begin transaction
        $mysqli->begin_transaction();

        // 3) Delete all subjects for this student
        $delSubj = $mysqli->prepare("DELETE FROM subjects WHERE student_id = ?");
        $delSubj->bind_param("i", $student_id);
        if (!$delSubj->execute()) {
            throw new Exception("Failed to delete related subjects");
        }
        $delSubj->close();

        // 4) Delete the student
        $delStud = $mysqli->prepare("DELETE FROM students WHERE student_id = ?");
        $delStud->bind_param("i", $student_id);
        if (!$delStud->execute()) {
            throw new Exception("Account deletion failed");
        }
        $delStud->close();

        // 5) Commit transaction
        $mysqli->commit();

        // Prepare success message before destroying session
        $successMsg = "Account deleted successfully";

        // 6) Destroy current session
        session_unset();
        session_destroy();

        // 7) Start a fresh session to show success
        session_start();
        $_SESSION['success'] = $successMsg;

        // 8) Redirect to auth page
        header("Location: /apsm/auth.php");
        exit();
    } catch (Exception $e) {
        // Roll back if transaction is active
        if ($mysqli->errno) {
            $mysqli->rollback();
        }
        $_SESSION['error'] = $e->getMessage();
        header("Location: /apsm/index.php?main=settings");
        exit();
    }
}
