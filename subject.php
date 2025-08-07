<?php
session_start();
require_once 'backend/config.php';
include 'backend/subject/compute_subject_grade.php';

// Clear messages
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: auth.php");
    exit();
}

// Get subject ID from URL
$subject_id = $_GET['id'] ?? null;

if (!$subject_id) {
    $_SESSION['error'] = "Subject not specified";
    header("Location: index.php");
    exit();
}

// Fetch subject details
$stmt = $mysqli->prepare("
    SELECT s.subject_id, s.subject_name, s.subject_code,
           cw.component_id, cw.weight 
    FROM subjects s
    LEFT JOIN component_weight cw ON s.subject_id = cw.subject_id
    WHERE s.subject_id = ?
");
$stmt->bind_param("i", $subject_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Subject not found";
    header("Location: index.php");
    exit();
}

// Process results
$subject = [
    'components' => []
];

while ($row = $result->fetch_assoc()) {
    if (!isset($subject['name'])) {
        $subject['id'] = $row['subject_id'];
        $subject['name'] = $row['subject_name'];
        $subject['code'] = $row['subject_code'];
    }
    if ($row['component_id']) {
        $subject['components'][$row['component_id']] = $row['weight'] * 100;
    }
}
$stmt->close();

// Component labels
$componentNames = [
    1 => 'Exam',
    2 => 'Quiz',
    3 => 'Attendance',
    4 => 'Task'
];

$computedGrade = compute_subject_grade($_SESSION['student_id'], $subject['id'], $mysqli);
$gradeValue    = floatval($computedGrade);
// grade color logic
if ($gradeValue < 75) {
    $gradeColor = 'text-red-600';
} elseif ($gradeValue < 80) {
    $gradeColor = 'text-orange-600';
} elseif ($gradeValue < 90) {
    $gradeColor = 'text-green-500';
} else {
    $gradeColor = 'text-blue-600';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($subject['name']) ?> - Grade Tracker</title>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/htmx.org@2.0.4" integrity="sha384-HGfztofotfshcF7+8n44JQL2oJmowVChPTg48S+jvZoztPfvwD79OC/LTtG6dMp+" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="flex flex-col md:flex-row">
        <!-- Sticky Sidebar -->
        <div class="hidden lg:flex sticky top-0">
            <?php include 'components/sidebar/sidebar.php'; ?>
        </div>
        <!-- Mobile Sidebar -->
        <?php include 'components/sidebar/sidebar_mobile.php'; ?>

        <!-- Main Content -->
        <div class="flex-grow m-2 rounded-xl border border-gray-200 bg-gray-50">
            <div class="flex flex-col w-full">
                <!-- Header Section -->
                <div class="border-b border-gray-200">
                    <div class="flex items-start justify-between px-4 py-2 gap-4">
                        <div>
                            <h1 class="text-lg font-semibold"><?= htmlspecialchars($subject['name']) ?></h1>
                            <p class="text-xs text-gray-600"><?= htmlspecialchars($subject['code']) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="flex flex-col gap-6 px-4 py-2" x-data="{ activeTab: 'exam' }">
                    <!-- Summary Section -->
                    <div class="flex flex-col gap-4">
                        <div class="flex items-end justify-between">
                            <h2 class="text-2xl font-semibold">Summary</h2>
                            <div class="flex flex-col items-center bg-white shadow-lg rounded-xl border border-gray-200 p-4 <?= $gradeColor ?>">
                                <p class="text-sm font-semibold">GRADE:</p>
                                <p class="text-2xl font-bold"><?= $computedGrade ?></p>
                            </div>
                        </div>
                        <?php include 'components/cards/component_card.php'; ?>
                    </div>

                    <!-- Records Section with Tabs -->
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-semibold">Your Records</h2>
                        </div>

                        <!-- Tab Navigation -->
                        <div class="overflow-x-auto">
                            <div class="flex gap-2 border-b border-gray-200">
                                <button
                                    @click="activeTab = 'exam'"
                                    class="px-4 py-2 text-sm font-medium rounded-t-lg"
                                    :class="activeTab === 'exam' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
                                    Exams
                                </button>
                                <button
                                    @click="activeTab = 'quiz'"
                                    class="px-4 py-2 text-sm font-medium rounded-t-lg"
                                    :class="activeTab === 'quiz' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
                                    Quizzes
                                </button>
                                <button
                                    @click="activeTab = 'attendance'"
                                    class="px-4 py-2 text-sm font-medium rounded-t-lg"
                                    :class="activeTab === 'attendance' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
                                    Attendance
                                </button>
                                <button
                                    @click="activeTab = 'task'"
                                    class="px-4 py-2 text-sm font-medium rounded-t-lg"
                                    :class="activeTab === 'task' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
                                    Tasks
                                </button>
                            </div>
                        </div>

                        <!-- Tab Content -->
                        <div class="space-y-4">
                            <div x-show="activeTab === 'exam'">
                                <?php include 'components/tables/exam_table.php'; ?>
                            </div>
                            <div x-show="activeTab === 'quiz'">
                                <?php include 'components/tables/quiz_table.php'; ?>
                            </div>
                            <div x-show="activeTab === 'attendance'">
                                <?php include 'components/tables/attendance_table.php'; ?>
                            </div>
                            <div x-show="activeTab === 'task'">
                                <?php include 'components/tables/task_table.php'; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="relative w-full max-w-sm pt-4">
                        <?php include 'components/notifications/error_notification.php' ?>
                        <?php
                        include 'components/notifications/success_notification.php';
                        $successMessage = $_SESSION['success'] ?? null;
                        unset($_SESSION['success']);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>