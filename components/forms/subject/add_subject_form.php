<div class="space-y-2">
    <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="subject_name"
          >Subject Name</label
        ><input
          type="text"
          required
          placeholder="Subject Name"
          id="subject_name"
          name="subject_name"
          class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
    </div>
    <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="subject_code"
          >Subject Code</label
        ><input
          type="text"
          required
          placeholder="Subject Code"
          id="subject_code"
          name="subject_code"
          class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
    </div>
    <div class="space-y-1 mt-4">
        <p class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            Component Weights
        </p>
        <p class="text-xs text-gray-400 peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            Define the percentage weight of each component in the subject. The total weight should be 100%.
        </p>
    </div>
    <div class="grid grid-cols-2 space-y-1 gap-2">
        <div>
            <label
            class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
            for="exam_weight"
            >Exams (%)</label
            ><input
            type="number"
            min="0"
            max="100"
            step="1"
            required
            placeholder="e.g. 40"
            id="exam_weight"
            name="exam_weight"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
        </div>
        <div>
            <label
            class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
            for="quiz_weight"
            >Quizzes (%)</label
            ><input
            type="number"
            min="0"
            max="100"
            step="1"
            required
            placeholder="e.g. 20"
            id="quiz_weight"
            name="quiz_weight"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
        </div>
    </div>
    <div class="grid grid-cols-2 space-y-1 gap-2">
        <div>
            <label
            class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
            for="attendance_weight"
            >Attendance (%)</label
            ><input
            type="number"
            min="0"
            max="100"
            step="1"
            required
            placeholder="e.g. 10"
            id="attendance_weight"
            name="attendance_weight"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
        </div>
        <div>
            <label
            class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
            for="task_weight"
            >Tasks (%)</label
            ><input
            type="number"
            min="0"
            max="100"
            step="1"
            required
            placeholder="e.g. 30"
            id="task_weight"
            name="task_weight"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
        </div>
    </div>
</div>