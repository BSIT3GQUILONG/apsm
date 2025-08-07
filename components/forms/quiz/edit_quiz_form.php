<div class="space-y-4">
    <input type="hidden" name="quiz_id" value="<?= $row['quiz_id'] ?? '' ?>">
    <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_number">
            Quiz Number
        </label>
        <input type="number" min="1" step="1" required value="<?= htmlspecialchars($row['quiz_number'] ?? '') ?>" 
            id="quiz_number" name="quiz_number"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_date">
            Quiz Date
        </label>
        <input type="date" required name="quiz_date" 
            value="<?= htmlspecialchars($row['quiz_date'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_item">Total Items</label>
        <input type="number" min="1" required name="quiz_item" id="quiz_item"
            value="<?= htmlspecialchars($row['quiz_item'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="block text-sm font-medium">Score</label>
        <input type="number" min="0" step="0.1" required name="quiz_score"
            value="<?= htmlspecialchars($row['quiz_score'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>
</div>