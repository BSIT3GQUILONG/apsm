<?php
require_once 'backend/config.php';
$student_id = $_SESSION['student_id'] ?? null;
?>

<div class="flex flex-col bg-white p-6 border border-gray-200 shadow-lg rounded-lg gap-y-8">
    <div class="flex flex-col w-full gap-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">Tasks</h2>
            <?php include 'components/modals/task/add_task_modal.php'; ?>
        </div>

        <div class="max-h-46 overflow-y-auto overflow-x-auto rounded-lg border">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    if (isset($_GET['id']) && $student_id) {
                        $subject_id = intval($_GET['id']);

                        $stmt = $mysqli->prepare("
                            SELECT t.task_id, t.task_name, t.task_date, t.task_item, t.task_score, 
                                tc.category_name
                            FROM tasks t
                            JOIN task_category tc ON t.category_id = tc.category_id
                            JOIN subjects s ON t.subject_id = s.subject_id
                            WHERE t.subject_id = ? 
                            AND s.student_id = ?
                            ORDER BY t.task_date DESC
                        ");
                        $stmt->bind_param('ii', $subject_id, $student_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                    ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars(date('M d, Y', strtotime($row['task_date']))) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-sm rounded-full bg-blue-100 text-blue-800">
                                            <?= htmlspecialchars($row['category_name']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['task_item']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['task_score']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap flex items-center space-x-3">
                                        <?php include 'components/modals/task/edit_task_modal.php'; ?>
                                        <?php include 'components/modals/task/delete_task_modal.php'; ?>
                                    </td>
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">No tasks found for this subject</td>
                            </tr>
                        <?php
                        }
                        $stmt->close();
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                <?= $student_id ? 'Please select a subject' : 'Please login as student' ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>