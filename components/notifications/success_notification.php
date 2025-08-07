<div 
    x-data="{ showSuccess: <?= isset($_SESSION['success']) ? 'true' : 'false' ?> }" 
    x-show="showSuccess"
    x-init="if (showSuccess) { setTimeout(() => showSuccess = false, 10000) }"
    x-transition
    x-cloak
    class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md"
    >
    <div class="relative rounded-lg border border-green-600 bg-green-50 p-4 text-green-600 shadow-md mx-4">
        <svg
            class="w-5 h-5 absolute left-4 top-4 text-green-600"
            xmlns="http://www.w3.org/2000/svg" 
            fill="none" 
            viewBox="0 0 24 24" 
            stroke-width="1.5" 
            stroke="currentColor">
            <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="pl-11 pr-8">
            <h5 class="mb-1 font-medium leading-none tracking-tight">Success!</h5>
            <div class="text-sm opacity-80"><?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <button 
            @click="showSuccess = false"
            class="absolute right-4 top-4 p-1 hover:bg-green-100 rounded-full transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>