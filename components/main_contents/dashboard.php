<?php
require_once 'backend/config.php';
include 'backend/subject/compute_subject_grade.php';
include 'backend/student/gpa_calculation.php';

$estimated_gpa = calculate_estimated_gpa($_SESSION['student_id'], $mysqli);
?>

<div class="flex flex-col w-full gap-6">
    <!-- Header -->
    <div class="border-b border-gray-200 z-10">
        <div class="flex items-center justify-between px-4 py-2">
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
                <div class="border-l border-gray-200 pl-4">
                    <h1 class="text-lg font-semibold">Dashboard</h1>
                    <p class="w-11/12 lg:w-full text-xs text-gray-600">Track and monitor your academic progress.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="px-4 z-10">
        <div class="flex flex-col md:flex-row justify-between items-center p-6 bg-white border border-gray-200 shadow-lg rounded-xl h-auto md:h-64">
            <div class="flex flex-col md:flex-row items-center md:space-x-6 space-y-4 md:space-y-0">
                <img src="images/vector.png" class="h-32 w-32 md:h-52 md:w-52" alt="Welcome illustration" />
                <div class="text-center md:text-left">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold">Hi <?= htmlspecialchars($_SESSION['student_name'], ENT_QUOTES, 'UTF-8') ?>!</h2>
                    <p class="mt-2 font-medium">Welcome to Academic Performance Self-monitoring System!</p>
                    <p class="text-sm text-gray-500">Add a record on a subject to update your progress.</p>
                </div>
            </div>

            <div class="mt-6 md:mt-0 flex flex-col items-end justify-center">
                <?php
                $gpa = calculate_estimated_gpa($_SESSION['student_id'], $mysqli);
                $textColor = get_gpa_color($gpa);
                ?>
                <p class="text-5xl sm:text-6xl md:text-7xl font-bold <?= $textColor ?>">
                    <?= $gpa ?? 'N/A' ?>
                </p>
                <p class="mt-1 font-medium text-gray-500">Estimated GPA*</p>
            </div>
        </div>
    </div>

    <!-- Subjects List -->
    <div class="flex flex-col gap-4 mt-4 px-4 z-10">
        <div class="flex items-center justify-between">
            <h3 class="text-xl sm:text-2xl font-semibold mb-2">Your Subjects</h3>

            <?php include 'components/modals/subject/add_subject_modal.php'; ?>

        </div>
        <?php include 'components/cards/subject_card.php'; ?>
    </div>

</div>