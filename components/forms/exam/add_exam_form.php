<div class="space-y-4">
    <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="exam_date">
            Exam Date
        </label>
        <input type="date" required id="exam_date" name="exam_date"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="type_id">
            Exam Type
        </label>
        <select required id="type_id" name="type_id"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background focus:ring focus:ring-blue-500 focus:outline-none">
            <option value="">Select Exam Type</option>
            <?php
            $types = $mysqli->query("SELECT * FROM exam_type");
            while($type = $types->fetch_assoc()):
            ?>
            <option value="<?= $type['type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="exam_item">
            Total Exam Items
        </label>
        <input type="number" min="1" step="1" required 
            placeholder="Number of questions/items" 
            id="exam_item" name="exam_item"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="exam_score">
            Score
        </label>
        <input type="number" min="0" step="0.1" required placeholder="Enter score" 
            id="exam_score" name="exam_score"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none"
            :max="document.getElementById('exam_item').value">
    </div>
</div>