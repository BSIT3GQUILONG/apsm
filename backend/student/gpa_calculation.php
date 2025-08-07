<?php
function calculate_estimated_gpa($student_id, $mysqli) {
    // Get all subjects with their grades
    $stmt = $mysqli->prepare("
        SELECT s.subject_id
        FROM subjects s
        LEFT JOIN component_weight cw ON s.subject_id = cw.subject_id
        GROUP BY s.subject_id
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $total_grade_points = 0;
    $subjects_count = 0;
    
    while ($row = $result->fetch_assoc()) {
        $subject_id = $row['subject_id'];
        $grade = compute_subject_grade($student_id, $subject_id, $mysqli);
        
        if (is_numeric(str_replace('%', '', $grade))) {
            $percentage = (float) str_replace('%', '', $grade);
            $subjects_count++;
            
            // Convert percentage to GPA (4.0 scale)
            if ($percentage >= 96) $gpa = 1.00;
            elseif ($percentage >= 90) $gpa = 1.25;
            elseif ($percentage >= 84) $gpa = 1.50;
            elseif ($percentage >= 78) $gpa = 1.75;
            elseif ($percentage >= 72) $gpa = 2.00;
            elseif ($percentage >= 66) $gpa = 2.25;
            elseif ($percentage >= 60) $gpa = 2.50;
            elseif ($percentage >= 55) $gpa = 2.75;
            elseif ($percentage >= 50) $gpa = 3.00;
            else $gpa = 5.00; // Failing grade
            
            $total_grade_points += $gpa;
        }
    }
    
    return $subjects_count > 0 ? round($total_grade_points / $subjects_count, 2) : null;
}

function get_gpa_color($gpa) {
    if ($gpa === null) return 'text-gray-500';
    
    if ($gpa <= 1.25) return 'text-blue-600';      // Excellent (1.00-1.25)
    if ($gpa <= 1.75) return 'text-green-600';     // Very Good (1.50-1.75)
    if ($gpa <= 2.75) return 'text-orange-600';    // Average (2.00-2.75)
    return 'text-red-600';                         // Needs Improvement (3.00+)
}
?>