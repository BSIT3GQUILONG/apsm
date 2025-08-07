<div class="space-y-2">
    <input type="hidden" name="subject_id" value="<?= $row['subject_id'] ?>">
    <div class="space-y-1">
        <h3 class="text-lg font-semibold">Confirm Subject Deletion</h3>
        <p class="text-sm text-red-500">Warning: This will permanently delete the subject and all associated data!</p>
    </div>
    <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="subject_code"
          >Subject Code</label
        >
        <input
          type="text"
          required
          placeholder="Enter subject code"
          id="subject_code"
          name="subject_code"
          class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
        <p class="text-xs text-gray-400">Enter <span class="font-bold text-gray-800"><?= $row['subject_code'] ?></span> to confirm deletion</p>
    </div>
</div>