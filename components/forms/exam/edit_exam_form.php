<div class="space-y-4">
    <input type="hidden" name="exam_id" value="<?= $row['exam_id'] ?? '' ?>">
    <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="exam_date">
            Exam Date
        </label>
        <input type="date" required name="exam_date" 
            value="<?= htmlspecialchars($row['exam_date'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Exam Type</label>
        <select required name="type_id" class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background focus:ring focus:ring-blue-500 focus:outline-none">
            <?php
            $types = $mysqli->query("SELECT * FROM exam_type");
            while($type = $types->fetch_assoc()):
                $selected = ($type['type_id'] == ($row['type_id'] ?? '')) ? 'selected' : '';
            ?>
            <option value="<?= $type['type_id'] ?>" <?= $selected ?>>
                <?= htmlspecialchars($type['type_name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="exam_item">Total Items</label>
        <input type="number" min="1" required name="exam_item" id="exam_item"
            value="<?= htmlspecialchars($row['exam_item'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="block text-sm font-medium">Score</label>
        <input type="number" min="0" step="0.1" required name="exam_score"
            value="<?= htmlspecialchars($row['exam_score'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>
</div>