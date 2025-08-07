<div class="space-y-4">
    <input type="hidden" name="attendance_id" value="<?= $row['attendance_id'] ?? '' ?>">
    <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
    
    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70" for="attendance_date">
            Date
        </label>
        <input type="date" required name="attendance_date" 
            value="<?= htmlspecialchars($row['attendance_date'] ?? '') ?>"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="space-y-1">
        <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Status</label>
        <select required name="status_id" class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md border-neutral-300 ring-offset-background focus:ring focus:ring-blue-500 focus:outline-none">
            <?php
            $statuses = $mysqli->query("SELECT * FROM attendance_status");
            while($status = $statuses->fetch_assoc()):
                $selected = ($status['status_id'] == ($row['status_id'] ?? '')) ? 'selected' : '';
            ?>
            <option value="<?= $status['status_id'] ?>" <?= $selected ?>>
                <?= htmlspecialchars($status['status_name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>
</div>