<div class="space-y-4">
    <input type="hidden" id="subject_id" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_number">
            Quiz Number
        </label>
        <input type="number" min="1" step="1" required placeholder="Enter Quiz Number" 
            id="quiz_number" name="quiz_number"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_date">
            Quiz Date
        </label>
        <input type="date" required id="quiz_date" name="quiz_date"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_item">
            Total Quiz Items
        </label>
        <input type="number" min="1" step="1" required 
            placeholder="Number of questions/items" 
            id="quiz_item" name="quiz_item"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="quiz_score">
            Score
        </label>
        <input type="number" min="0" step="0.1" required placeholder="Enter score" 
            id="quiz_score" name="quiz_score"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none"
            :max="document.getElementById('quiz_item').value">
    </div>
</div>