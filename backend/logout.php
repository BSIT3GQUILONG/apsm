<?php
session_start();

// Destroy session
session_unset();
session_destroy();

// Clear session cookie
setcookie(session_name(), '', 1, '/');

// Return redirect response
header('Location: /apsm/auth.php');
exit();
?>