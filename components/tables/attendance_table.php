<?php
require_once 'backend/config.php';
$student_id = $_SESSION['student_id'] ?? null;
?>

<div class="flex flex-col bg-white p-6 border border-gray-200 shadow-lg rounded-lg gap-y-8">
    <div class="flex flex-col w-full gap-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">Attendance</h2>
            <?php include 'components/modals/attendance/add_attendance_modal.php'; ?>
        </div>

        <div class="max-h-46 overflow-y-auto overflow-x-auto rounded-lg border">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    if (isset($_GET['id']) && $student_id) {
                        $subject_id = intval($_GET['id']);

                        $stmt = $mysqli->prepare("
                            SELECT a.attendance_id, a.attendance_date, st.status_name
                            FROM attendance a
                            JOIN attendance_status st ON a.status_id = st.status_id
                            JOIN subjects s ON a.subject_id = s.subject_id
                            WHERE a.subject_id = ? 
                            AND s.student_id = ?
                            ORDER BY a.attendance_date DESC
                        ");
                        $stmt->bind_param('ii', $subject_id, $student_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                    ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?= htmlspecialchars(date('M d, Y', strtotime($row['attendance_date']))) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-sm rounded-full 
                                            <?= $row['status_name'] === 'Present' ? 'bg-green-100 text-green-800' : ($row['status_name'] === 'Absent' ? 'bg-red-100 text-red-800' :
                                                'bg-yellow-100 text-yellow-800') ?>">
                                            <?= htmlspecialchars($row['status_name']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap flex items-center space-x-3">
                                        <?php include 'components/modals/attendance/edit_attendance_modal.php'; ?>
                                        <?php include 'components/modals/attendance/delete_attendance_modal.php'; ?>
                                    </td>
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">No attendance records found for this subject</td>
                            </tr>
                        <?php
                        }
                        $stmt->close();
                    } else {
                        ?>
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">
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