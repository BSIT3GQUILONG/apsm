<div
  x-data="{ showError: <?= $errorMessage ? 'true' : 'false' ?> }"
  x-show="showError"
  x-init="if (showError) { setTimeout(() => showError = false, 10000) }"
  x-transition
  x-cloak
  class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md"
>
  <div class="relative rounded-lg border border-red-600 bg-red-50 p-4 text-red-600 shadow-md mx-4">
    <svg
      class="w-5 h-5 absolute left-4 top-4 text-red-600"
      xmlns="http://www.w3.org/2000/svg"
      fill="none"
      viewBox="0 0 24 24"
      stroke-width="1.5"
      stroke="currentColor">
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
    </svg>
    <div class="pl-11 pr-8">
      <h5 class="mb-1 font-medium leading-none tracking-tight">Error!</h5>
      <div class="text-sm opacity-80"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
    </div>
    <button 
    @click="showError = false" 
    class="absolute right-4 top-4 p-1 hover:bg-red-100 rounded-full transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
</div>