<?php
function get_component_summary($student_id, $subject_id, $mysqli) {
    $components = [
        1 => ['name' => 'Exam', 'weight' => 0, 'average' => null, 'weighted' => 0],
        2 => ['name' => 'Quiz', 'weight' => 0, 'average' => null, 'weighted' => 0],
        3 => ['name' => 'Attendance', 'weight' => 0, 'average' => null, 'weighted' => 0],
        4 => ['name' => 'Task', 'weight' => 0, 'average' => null, 'weighted' => 0]
    ];

    // Get component weights
    $stmt = $mysqli->prepare("SELECT component_id, weight FROM component_weight WHERE subject_id = ?");
    $stmt->bind_param("i", $subject_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $components[$row['component_id']]['weight'] = $row['weight'] * 100;
    }
    $stmt->close();

    $total_weight = array_sum(array_column($components, 'weight'));
    $has_records = false;

    foreach ($components as $component_id => &$component) {
        if ($component['weight'] === 0) continue;

        switch ($component_id) {
            case 1: // Exam
                $sql = "
                    SELECT AVG((e.exam_score / e.exam_item) * 100) AS average 
                    FROM exams e
                    INNER JOIN subjects s ON e.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND e.subject_id = ?
                ";
                break;
            case 2: // Quiz
                $sql = "
                    SELECT AVG((q.quiz_score / q.quiz_item) * 100) AS average 
                    FROM quizzes q
                    INNER JOIN subjects s ON q.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND q.subject_id = ?
                ";
                break;
            case 3: // Attendance
                $sql = "
                    SELECT AVG((a.status_score / 10) * 100) AS average 
                    FROM attendance att
                    JOIN attendance_status a ON att.status_id = a.status_id
                    INNER JOIN subjects s ON att.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND att.subject_id = ?
                ";
                break;
            case 4: // Task
                $sql = "
                    SELECT AVG((t.task_score / t.task_item) * 100) AS average 
                    FROM tasks t
                    INNER JOIN subjects s ON t.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND t.subject_id = ?
                ";
                break;
        }

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ii", $student_id, $subject_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row && $row['average'] !== null) {
            $component['average'] = round($row['average'], 1);
            $component['weighted'] = round(($component['average'] * $component['weight']) / 100, 1);
            $has_records = true;
        }
    }

    return [
        'components' => array_filter($components, fn($c) => $c['weight'] > 0),
        'total_weight' => $total_weight,
        'has_records' => $has_records
    ];
}
?>