<div class="space-y-4">
    <input type="hidden" name="task_id" value="<?= $row['task_id'] ?? '' ?>">
    <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="task_name">
            Task Name
        </label>
        <input type="text" required value="<?= htmlspecialchars($row['task_name'] ?? '') ?>" 
            id="task_name" name="task_name"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="task_date">
            Task Date
        </label>
        <input type="date" required name="task_date" 
            value="<?= htmlspecialchars($row['task_date'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Category</label>
        <select required name="category_id" class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background focus:ring focus:ring-blue-500 focus:outline-none">
            <?php
            $categories = $mysqli->query("SELECT * FROM task_category");
            while($cat = $categories->fetch_assoc()):
                $selected = ($cat['category_id'] == ($row['category_id'] ?? '')) ? 'selected' : '';
            ?>
            <option value="<?= $cat['category_id'] ?>" <?= $selected ?>>
                <?= htmlspecialchars($cat['category_name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="task_item">
            Total Items
        </label>
        <input type="number" min="1" step="1" required 
            value="<?= htmlspecialchars($row['task_item'] ?? '') ?>"
            id="task_item" name="task_item"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="task_score">
            Score
        </label>
        <input type="number" min="0" step="1" required 
            value="<?= htmlspecialchars($row['task_score'] ?? '') ?>"
            id="task_score" name="task_score"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>
</div>