<div x-data="{ isMobileOpen: false }" x-ref="mobileSidebar">
  <!-- Mobile Menu Button -->
  <button
    @click="isMobileOpen = true"
    class="md:hidden fixed right-6 top-5 p-2 bg-gray-800 text-white rounded-lg z-40"
    x-show="!isMobileOpen">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
      <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>
  </button>

  <!-- Mobile Sidebar -->
  <div
    class="fixed flex flex-col h-screen justify-between bg-white transition-transform duration-300 z-50 w-64"
    :class="{ '-translate-x-full': !isMobileOpen, 'translate-x-0': isMobileOpen }">
    <!-- Close Button -->
    <div class="lg:hidden flex justify-end p-4">
      <button @click="isMobileOpen = false" class="p-2 hover:bg-gray-100 rounded-lg">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Mobile Menu Items -->
    <?php include 'sidebar.php'; // Reuse desktop menu items 
    ?>

  </div>

  <!-- Mobile Backdrop -->
  <div
    x-show="isMobileOpen"
    @click="isMobileOpen = false"
    class="md:hidden fixed inset-0 bg-black/50 z-40"
    x-transition.opacity></div>
</div>