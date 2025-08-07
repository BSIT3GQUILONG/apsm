<?php
require_once 'backend/config.php';
?>
<div class="flex flex-col w-full gap-6">
    <!-- Header -->
    <div class="border-b border-gray-200">
        <div class="flex items-center justify-between px-4 py-2">
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                <div class="border-l border-gray-200 pl-4">
                    <h1 class="text-lg font-semibold">Subjects</h1>
                    <p class="w-11/12 lg:w-full text-xs text-gray-600">Manage and update all your subjects.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Subjects Table -->
    <div class="px-4 z-10">
        <div class="flex mb-4 justify-end">
            <?php include 'components/modals/subject/add_subject_modal.php'; ?>
        </div>
        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-100 text-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Subject</th>
                        <th class="hidden sm:table-cell px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Code</th>
                        <th class="hidden md:table-cell px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Exam</th>
                        <th class="hidden md:table-cell px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Quiz</th>
                        <th class="hidden lg:table-cell px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Attendance</th>
                        <th class="hidden lg:table-cell px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Task</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    $stmt = $mysqli->prepare("SELECT s.subject_id, s.subject_name, s.subject_code,
                MAX(CASE WHEN cw.component_id = 1 THEN cw.weight ELSE 0 END) as exam,
                MAX(CASE WHEN cw.component_id = 2 THEN cw.weight ELSE 0 END) as quiz,
                MAX(CASE WHEN cw.component_id = 3 THEN cw.weight ELSE 0 END) as attendance,
                MAX(CASE WHEN cw.component_id = 4 THEN cw.weight ELSE 0 END) as task
              FROM subjects s
              LEFT JOIN component_weight cw ON s.subject_id = cw.subject_id
              GROUP BY s.subject_id
              ORDER BY s.subject_name");
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a href="subject.php?id=<?= $row['subject_id'] ?>" class="text-blue-500 hover:text-blue-700 hover:underline transition">
                                        <?= htmlspecialchars($row['subject_name']) ?>
                                    </a>
                                </td>
                                <td class="hidden sm:table-cell px-4 py-3 whitespace-nowrap"><?= htmlspecialchars($row['subject_code']) ?></td>
                                <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap"><?= $row['exam'] * 100 ?>%</td>
                                <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap"><?= $row['quiz'] * 100 ?>%</td>
                                <td class="hidden lg:table-cell px-4 py-3 whitespace-nowrap"><?= $row['attendance'] * 100 ?>%</td>
                                <td class="hidden lg:table-cell px-4 py-3 whitespace-nowrap"><?= $row['task'] * 100 ?>%</td>
                                <td class="px-4 py-3 whitespace-nowrap flex space-x-2">
                                    <?php include 'components/modals/subject/edit_subject_modal.php'; ?>
                                    <?php include 'components/modals/subject/delete_subject_modal.php'; ?>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No subjects found</td>
                        </tr>
                    <?php
                    }
                    $stmt->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>