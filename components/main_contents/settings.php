<div class="flex flex-col w-full gap-6">
    <div class=" border-b border-gray-200">
        <div class="flex items-center justify-between px-4 py-2">
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                </svg>
                <div class="border-l border-gray-200 pl-4">
                    <h1 class="text-lg font-semibold">Settings</h1>
                    <p class="w-11/12 lg:w-full text-xs text-gray-600">Update your personal account information.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 z-10">
        <div class="flex flex-col p-6 bg-white rounded-lg border border-gray-200 shadow-lg gap-y-10">
            <div class="flex flex-col gap-y-2">
                <h2 class="text-xl font-semibold">Account Information</h2>
                <div class="flex flex-col w-1/2 gap-y-2">

                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <p class="text-gray-600 font-bold">Name:</p>
                        <div class="flex items-center gap-x-2">
                            <p><?= htmlspecialchars($_SESSION['student_name'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php include 'components/modals/student/name_modal.php'; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <p class="text-gray-600 font-bold">Email:</p>
                        <div class="flex items-center gap-x-2">
                            <p><?= htmlspecialchars($_SESSION['student_email'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php include 'components/modals/student/email_modal.php'; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <p class="text-gray-600 font-bold">Password:</p>
                        <div class="flex items-center gap-x-2">
                            <p>****</p>
                            <?php include 'components/modals/student/password_modal.php'; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col w-4/5">
                <h2 class="text-xl font-semibold text-red-600">Danger Zone</h2>
                <div class="flex flex-col gap-y-4">
                    <p class="text-gray-600">Delete your account. <span class="font-bold">This action cannot be undone.</span></p>
                    <?php include 'components/modals/student/delete_account_modal.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>