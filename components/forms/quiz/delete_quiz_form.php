<div class="space-y-2">
    <input type="hidden" name="quiz_id" value="<?= $row['quiz_id'] ?? '' ?>">
    <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    <div class="space-y-1">
        <h3 class="text-lg font-semibold">Confirm Quiz Deletion</h3>
        <p class="text-sm text-red-500">Warning: This will permanently delete this record and cannot be undone!</p>
    </div>
    <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="exam_date"
          >Quiz Date</label
        >
        <input
          type="date"
          required
          id="quiz_date"
          name="quiz_date"
          class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
        <p class="text-xs text-gray-400">Select <span class="font-bold text-gray-800"><?= htmlspecialchars(date('m/d/Y', strtotime($row['quiz_date']))) ?></span> to confirm deletion</p>
    </div>
</div>