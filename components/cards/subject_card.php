<?php
require_once 'backend/config.php';
include 'backend/subject/component_calculations.php';

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: /apsm/auth.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$componentNames = [
    1 => 'Exam',
    2 => 'Quiz',
    3 => 'Attendance',
    4 => 'Task'
];

// Fetch only this student’s subjects + weights
$stmt = $mysqli->prepare("
    SELECT 
        s.subject_id, 
        s.subject_name, 
        s.subject_code, 
        cw.component_id, 
        cw.weight 
    FROM subjects s
    LEFT JOIN component_weight cw 
      ON s.subject_id = cw.subject_id
    WHERE s.student_id = ?
    ORDER BY s.subject_name, cw.component_id
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjectId = $row['subject_id'];
    if (!isset($subjects[$subjectId])) {
        $subjects[$subjectId] = [
            'id'         => $subjectId,
            'name'       => $row['subject_name'],
            'code'       => $row['subject_code'],
            'components' => []
        ];
    }
    if ($row['component_id']) {
        $subjects[$subjectId]['components'][$row['component_id']] = $row['weight'];
    }
}
$stmt->close();
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <?php if (empty($subjects)): ?>
        <div class="col-span-4 py-6 text-center text-gray-500">
            No subjects found. Please add subjects to start tracking your grades.
        </div>
    <?php else: ?>
        <?php foreach ($subjects as $subject): ?>
            <?php
            $summary       = get_component_summary($student_id, $subject['id'], $mysqli);
            $computedGrade = compute_subject_grade($student_id, $subject['id'], $mysqli);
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
            <div class="p-4 bg-white border border-gray-200 shadow-lg rounded-lg">
                <div class="flex justify-between mb-2 space-x-4">
                    <div class="flex gap-4 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 text-blue-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                        </svg>
                        <div class="-space-y-1">
                            <h4 class="text-lg font-bold">
                                <?= htmlspecialchars($subject['name'], ENT_QUOTES, 'UTF-8') ?>
                            </h4>
                            <p class="text-gray-400">
                                <?= htmlspecialchars($subject['code'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                    </div>

                    <p class="text-3xl font-bold <?= $gradeColor ?>">
                        <?= $computedGrade ?>
                    </p>
                </div>

                <div class="space-y-1">
                    <?php foreach ([1, 2, 3, 4] as $cid):
                        $comp     = $summary['components'][$cid] ?? null;
                        $avg      = $comp['average'] ?? null;
                        $pct      = is_numeric($avg) ? $avg : 0;
                        $barColor = 'bg-gray-200';
                        if (is_numeric($avg)) {
                            if ($avg < 75) {
                                $barColor = 'bg-red-600';
                            } elseif ($avg < 80) {
                                $barColor = 'bg-orange-500';
                            } elseif ($avg < 90) {
                                $barColor = 'bg-green-500';
                            } else {
                                $barColor = 'bg-blue-600';
                            }
                        }
                    ?>
                        <div class="flex justify-between text-sm space-x-4 items-center">
                            <span class="w-20"><?= $componentNames[$cid] ?></span>
                            <div class="flex items-center gap-2 flex-1">
                                <div class="relative w-full h-2 overflow-hidden bg-gray-100 rounded-full">
                                    <div
                                        class="absolute h-full <?= $barColor ?> transition-all duration-500"
                                        style="width: <?= $pct ?>%"></div>
                                </div>
                                <span class="text-xs w-8 text-right">
                                    <?= $avg !== null ? round($avg, 1) . '%' : '--' ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex justify-center">
                    <a
                        href="subject.php?id=<?= $subject['id'] ?>"
                        class="mt-4 text-blue-500 hover:text-blue-700 hover:underline transition duration-200">
                        View Details ↗
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>