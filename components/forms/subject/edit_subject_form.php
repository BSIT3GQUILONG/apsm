<div class="space-y-2">
    <input type="hidden" name="subject_id" value="<?= $row['subject_id'] ?>">
    <div class="space-y-2">
        <div class="space-y-1">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="subject_name">
                Subject Name
            </label>
            <input type="text" required placeholder="Subject Name" id="subject_name" name="subject_name"
                value="<?= htmlspecialchars($row['subject_name']) ?>"
                class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
        </div>
        <div class="space-y-1">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="subject_code">
                Subject Code
            </label>
            <input type="text" required placeholder="Subject Code" id="subject_code" name="subject_code"
                value="<?= htmlspecialchars($row['subject_code']) ?>"
                class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
        </div>
        <div class="space-y-1 mt-4">
            <p class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                Component Weights
            </p>
            <p class="text-xs text-gray-400 peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                Adjust the percentage weight of each component. Total must be 100%.
            </p>
        </div>
        <div class="grid grid-cols-2 space-y-1 gap-2">
            <!-- Exam Weight -->
            <div>
                <label class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="exam_weight">
                    Exams (%)
                </label>
                <input type="number" min="0" max="100" step="1" required 
                    id="exam_weight" name="exam_weight" 
                    value="<?= $row['exam'] * 100 ?>"
                    class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
            </div>
            <!-- Quiz Weight -->
            <div>
                <label class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_weight">
                    Quizzes (%)
                </label>
                <input type="number" min="0" max="100" step="1" required 
                    id="quiz_weight" name="quiz_weight" 
                    value="<?= $row['quiz'] * 100 ?>"
                    class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
            </div>
            <!-- Attendance Weight -->
            <div>
                <label class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="attendance_weight">
                    Attendance (%)
                </label>
                <input type="number" min="0" max="100" step="1" required 
                    id="attendance_weight" name="attendance_weight" 
                    value="<?= $row['attendance'] * 100 ?>"
                    class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
            </div>
            <!-- Task Weight -->
            <div>
                <label class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="task_weight">
                    Tasks (%)
                </label>
                <input type="number" min="0" max="100" step="1" required 
                    id="task_weight" name="task_weight" 
                    value="<?= $row['task'] * 100 ?>"
                    class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
            </div>
        </div>
    </div>
</div>