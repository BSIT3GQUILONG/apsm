<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: /apsm/auth.php");
        exit();
    }

    $stmt = $mysqli->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true); // Prevent session fixation
        $_SESSION['student_id'] = $user['student_id'];
        $_SESSION['student_name'] = htmlspecialchars($user['student_name'], ENT_QUOTES, 'UTF-8');
        $_SESSION['student_email'] = htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8');
        header("Location: /apsm/index.php?main=dashboard");
        exit();
    } else {
        $_SESSION['error'] = "Invalid email or password";
        header("Location: /apsm/auth.php");
        $stmt->close();
        exit();
    }
}
