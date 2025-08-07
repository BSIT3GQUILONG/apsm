<?php
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and collect
    $student_id       = htmlspecialchars($_POST['student_id'] ?? '', ENT_QUOTES, 'UTF-8');
    $student_name     = htmlspecialchars($_POST['student_name'] ?? '', ENT_QUOTES, 'UTF-8');
    $email            = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['password_confirm'] ?? '';

    // Flash old inputs for sticky form (except passwords)
    $_SESSION['old'] = [
        'student_id'   => $student_id,
        'student_name' => $student_name,
        'email'        => $email,
    ];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: /apsm/auth.php?tab=register");
        exit();
    }

    // Validate password match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: /apsm/auth.php?tab=register");
        exit();
    }

    // Validate strength: min 8 chars, at least one uppercase and one digit
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        $_SESSION['error'] = "Password must be 8 characters long with at least one capital letter and a number";
        header("Location: /apsm/auth.php?tab=register");
        exit();
    }

    // Check for existing email
    $stmt = $mysqli->prepare("SELECT 1 FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Email already exists";
        $stmt->close();
        header("Location: /apsm/auth.php?tab=register");
        exit();
    }
    $stmt->close();

    // All good — hash and insert
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare(
        "INSERT INTO students (student_id, student_name, email, password) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $student_id, $student_name, $email, $hashed);

    if ($stmt->execute()) {
        unset($_SESSION['old']);
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: /apsm/auth.php");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed: " . $mysqli->error;
        header("Location: /apsm/auth.php?tab=register");
        exit();
    }
}
$stmt->close();
