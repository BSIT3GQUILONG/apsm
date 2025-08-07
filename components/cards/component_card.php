<?php include 'backend/subject/component_calculations.php'; ?>

<div class="p-6 bg-white border border-gray-200 shadow-lg rounded-lg">
    <h3 class="text-lg font-semibold mb-4">Component Averages</h3>

    <?php
    $summary = get_component_summary($_SESSION['student_id'], $_GET['id'], $mysqli);
    if ($summary['has_records']) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($summary['components'] as $component):
                // Determine color based on average
                $average = $component['average'];
                $colorClass = 'bg-white border border-gray-200 text-gray-800'; // Default for no data

                if (is_numeric($average)) {
                    if ($average < 75) {
                        $colorClass = 'bg-white border border-gray-200 text-red-800';
                    } elseif ($average < 80) {
                        $colorClass = 'bg-white border border-gray-200 text-orange-800';
                    } elseif ($average < 90) {
                        $colorClass = 'bg-white border border-gray-200 text-green-800';
                    } else {
                        $colorClass = 'bg-white border border-gray-200 text-blue-800';
                    }
                }
            ?>
                <div class="p-4 rounded-lg <?= $colorClass ?>">
                    <div class="text-sm font-medium">
                        <?= $component['name'] ?>
                    </div>
                    <div class="text-2xl font-semibold mt-1">
                        <?= is_numeric($component['average']) ? round($component['average'], 1) . '%' : '-' ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-gray-500">No grade records available</p>
    <?php endif; ?>
</div>