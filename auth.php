<?php 
session_start();

// Clear any previous error messages
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// If logged in, redirect to index.php
if (isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Grade Tracker</title>

    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="flex flex-col justify-center items-center">
      <div class="pt-24 pb-4">
        <img src="images/logo.png" alt="Logo" class="w-24 h-24 justify-self-center mb-4" />
        <h1 class="text-4xl font-bold tracking-wide max-w-md text-center">Grade Tracker</h1>
        <p class="font-semibold tracking-wide">Academic Performance Self-monitoring System</p>
      </div>
      <div
        x-data="{
            tabSelected: new URLSearchParams(window.location.search).get('tab') === 'register' ? 2 : 1,
            tabId: $id('tabs'),
            showLoginPassword: false,
            showRegisterPassword: false,
            tabButtonClicked(tabButton){
                this.tabSelected = tabButton.id.replace(this.tabId + '-', '');
                this.tabRepositionMarker(tabButton);
            },
            tabRepositionMarker(tabButton){
                this.$refs.tabMarker.style.width=tabButton.offsetWidth + 'px';
                this.$refs.tabMarker.style.height=tabButton.offsetHeight + 'px';
                this.$refs.tabMarker.style.left=tabButton.offsetLeft + 'px';
            },
            tabContentActive(tabContent){
                return this.tabSelected == tabContent.id.replace(this.tabId + '-content-', '');
            }
        }"
        x-init="() => {
          const initialTabButton = $refs.tabButtons.children[tabSelected - 1];
          tabRepositionMarker(initialTabButton);
        }"
        class="relative w-full max-w-sm">

        <div
          x-ref="tabButtons"
          class="relative inline-grid items-center justify-center w-full h-10 grid-cols-2 p-1 text-gray-500 bg-gray-100 rounded-lg select-none">
          <button
            :id="$id(tabId)"
            @click="tabButtonClicked($el);"
            type="button"
            class="relative z-20 inline-flex items-center justify-center w-full h-8 px-3 text-sm font-medium transition-all rounded-md cursor-pointer whitespace-nowrap">
            Login<!-- Tab Heading 1 -->
          </button>
          <button
            :id="$id(tabId)"
            @click="tabButtonClicked($el);"
            type="button"
            class="relative z-20 inline-flex items-center justify-center w-full h-8 px-3 text-sm font-medium transition-all rounded-md cursor-pointer whitespace-nowrap">
            Register<!-- Tab Heading 2 -->
          </button>
          <div x-ref="tabMarker" class="absolute left-0 z-10 w-1/2 h-full duration-300 ease-out" x-cloak>
            <div class="w-full h-full bg-white rounded-md shadow-sm"></div>
          </div>
        </div>

        <div class="relative w-full mt-2 content">
          <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative">
            <!-- Tab Content 1 -->
            <?php include 'components/forms/authentication/login_form.php' ?>
            <!-- End Tab Content 1 -->
          </div>

          <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative" x-cloak>
            <!-- Tab Content 2 -->
            <?php include 'components/forms/authentication/register_form.php' ?>
            <!-- End Tab Content 2 -->
          </div>
        </div>
      </div>

      <div class="relative w-full max-w-sm pt-4">
        <!-- Error Notification -->
        <?php include 'components/notifications/error_notification.php' ?>
        <!-- Success Notification -->
        <?php 
        include 'components/notifications/success_notification.php';
        $successMessage = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);
         ?>
      </div>
    </div>
  </body>
</html>
