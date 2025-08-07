<?php
function compute_subject_grade($student_id, $subject_id, $mysqli) {
    // Get component weights for this subject
    $weights = [];
    $stmt = $mysqli->prepare("SELECT component_id, weight FROM component_weight WHERE subject_id = ?");
    $stmt->bind_param("i", $subject_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $weights[$row['component_id']] = $row['weight'];
    }
    $stmt->close();

    $total = 0;
    $has_records = false;
    $total_weight = array_sum($weights);

    foreach ([1, 2, 3, 4] as $component_id) {
        $weight = $weights[$component_id] ?? 0;
        if ($weight === 0) continue;

        $percentage = 0;
        $has_component_records = false;

        switch ($component_id) {
            case 1: // Exam
                $stmt = $mysqli->prepare("
                    SELECT AVG((e.exam_score / e.exam_item) * 100) AS avg 
                    FROM exams e
                    INNER JOIN subjects s ON e.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND e.subject_id = ?
                ");
                break;
            case 2: // Quiz
                $stmt = $mysqli->prepare("
                    SELECT AVG((q.quiz_score / q.quiz_item) * 100) AS avg 
                    FROM quizzes q
                    INNER JOIN subjects s ON q.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND q.subject_id = ?
                ");
                break;
            case 3: // Attendance
                $stmt = $mysqli->prepare("
                    SELECT AVG((a.status_score / 10) * 100) AS avg 
                    FROM attendance att
                    JOIN attendance_status a ON att.status_id = a.status_id
                    INNER JOIN subjects s ON att.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND att.subject_id = ?
                ");
                break;
            case 4: // Task
                $stmt = $mysqli->prepare("
                    SELECT AVG((t.task_score / t.task_item) * 100) AS avg 
                    FROM tasks t
                    INNER JOIN subjects s ON t.subject_id = s.subject_id 
                    WHERE s.student_id = ? AND t.subject_id = ?
                ");
                break;
        }

        $stmt->bind_param("ii", $student_id, $subject_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row && $row['avg'] !== null) {
            $percentage = $row['avg'];
            $has_records = true;
            $has_component_records = true;
        } else {
            $percentage = 100; // Assume perfect score if no records
        }

        // Add weighted percentage to total
        $total += ($percentage * $weight);
    }

    if (!$has_records) return '--';
    
    // Calculate final grade based on total weights
    return round($total / $total_weight, 1) . '%';
}
?>