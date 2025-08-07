<?php
// Only start a session if one isn't active
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 0,
        'cookie_secure' => false,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict'
    ]);
}

$host = 'localhost';
$db   = 'apsm_db';
$user = 'root';
$pass = '';

// Create connection
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>