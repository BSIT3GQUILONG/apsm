<?php
$old     = $_SESSION['old']   ?? [];
$error   = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
// Clear flashes
unset($_SESSION['old'], $_SESSION['error'], $_SESSION['success']);
?>

<script>
  function passwordValidator() {
    return {
      password: '',

      // Rule 1: Minimum length 8
      get lengthValid() {
        return this.password.length >= 8;
      },

      // Rule 2: At least one uppercase letter
      get uppercaseValid() {
        return /[A-Z]/.test(this.password);
      },

      // Rule 3: At least one digit
      get numberValid() {
        return /\d/.test(this.password);
      },

      // Overall form validity
      get formValid() {
        return this.lengthValid && this.uppercaseValid && this.numberValid;
      }
    }
  }
</script>


<div class="border rounded-lg shadow-sm bg-card text-neutral-900">
  <div class="flex flex-col space-y-1.5 p-6">
    <h3 class="text-lg font-semibold leading-none tracking-tight">Register</h3>
    <p class="text-sm text-neutral-500">Please fill up all information to create a new account.</p>
  </div>
  <form method="POST" action="backend/authentication/register.php">
    <div class="p-6 pt-0 space-y-2">
      <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="student_name">Full Name</label><input
          type="text"
          required
          placeholder="Full Name"
          value="<?= htmlspecialchars($old['student_name'] ?? '', ENT_QUOTES) ?>"
          id="student_name"
          name="student_name"
          class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
      </div>
      <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="email">Email</label><input
          type="email"
          required
          placeholder="Email"
          value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES) ?>"
          id="email"
          name="email"
          class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
      </div>
      <div
        class="space-y-1"
        x-data="passwordValidator()">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="register_password">Password</label>
        <div class="relative">
          <input
            x-model="password"
            :type="showRegisterPassword ? 'text' : 'password'"
            required
            placeholder="Password"
            id="password"
            name="password"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
          <button
            type="button"
            @click="showRegisterPassword = !showRegisterPassword"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-600">
            <svg
              x-show="!showRegisterPassword"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-5 h-5">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <svg
              x-show="showRegisterPassword"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-5 h-5">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
          </button>
        </div>
        <!-- Helper text -->
        <ul class="space-y-1 text-xs">
          <li
            :class="lengthValid ? 'text-green-600 font-semibold' : 'text-gray-400'"
            class="flex items-center">
            <span class="mr-0.5" x-text="lengthValid ? '✔' : '*'"></span>
            At least 8 characters
          </li>
          <li
            :class="uppercaseValid ? 'text-green-600 font-semibold' : 'text-gray-400'"
            class="flex items-center">
            <span class="mr-0.5" x-text="uppercaseValid ? '✔' : '*'"></span>
            At least one uppercase letter
          </li>
          <li
            :class="numberValid ? 'text-green-600 font-semibold' : 'text-gray-400'"
            class="flex items-center">
            <span class="mr-0.5" x-text="numberValid ? '✔' : '*'"></span>
            At least one number
          </li>
        </ul>
      </div>
      <div class="space-y-1">
        <label
          class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
          for="password_confirm">Confirm Password</label>
        <div class="relative">
          <input
            :type="showRegisterPassword ? 'text' : 'password'"
            required
            placeholder="Confirm Password"
            id="password_confirm"
            name="password_confirm"
            class="flex w-full h-10 px-3 py-2 text-sm bg-white border rounded-md peer border-neutral-300 ring-offset-background placeholder:text-neutral-400 focus:ring focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
          <button
            type="button"
            @click="showRegisterPassword = !showRegisterPassword"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-600">
            <svg
              x-show="!showRegisterPassword"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-5 h-5">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <svg
              x-show="showRegisterPassword"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="w-5 h-5">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div class="flex items-center p-6 pt-0">
      <button
        type="submit"
        :disabled="!formValid"
        class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 rounded-md bg-blue-500 hover:bg-blue-700 focus:ring focus:ring-blue-500 focus:outline-none">
        Register
      </button>
    </div>
  </form>
</div>