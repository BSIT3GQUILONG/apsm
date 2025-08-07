<?php
session_start();

// Clear the error message after displaying it
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// If not logged in, redirect to auth.php
if (!isset($_SESSION['student_id'])) {
  header("Location: auth.php");
  exit();
}

// Determine which main content to show based on the URL parameter
$main = $_GET['main'] ?? 'dashboard';

switch ($main) {
  case 'subjects':
    $mainContent = 'components/main_contents/subjects.php';
    break;
  case 'settings':
    $mainContent = 'components/main_contents/settings.php';
    break;
  case 'dashboard':
  default:
    $mainContent = 'components/main_contents/dashboard.php';
    break;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Grade Tracker</title>
  <script src="https://unpkg.com/alpinejs" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css" />
</head>

<body class="min-w-96">
  <div class="flex">
    <!-- Sticky Sidebar -->
    <div class="hidden lg:flex sticky top-0">
      <?php include 'components/sidebar/sidebar.php'; ?>
    </div>
    <!-- Mobile Sidebar -->
    <?php include 'components/sidebar/sidebar_mobile.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow rounded-xl m-2 border border-gray-200 bg-gray-50">
      <?php include $mainContent; ?>

      <div class="relative w-full max-w-sm pt-4">
        <!-- Error Notification -->
        <?php include 'components/notifications/error_notification.php' ?>
        <!-- Success Notification -->
        <?php
        include 'components/notifications/success_notification.php';
        // Clear the success message after displaying it
        $successMessage = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);
        ?>
      </div>
    </div>
  </div>
</body>

</html>