<template>
  <div class="relative flex h-screen w-full flex-col justify-center sm:p-0 lg:flex-row dark:bg-gray-900">

    <!-- Form Side -->
    <div class="flex w-full flex-1 flex-col lg:w-1/2">
      <div class="mx-auto w-full max-w-md pt-10">
        <a href="/vue/login" class="inline-flex items-center text-sm text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
          <svg class="stroke-current" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M12.7083 5L7.5 10.2083L12.7083 15.4167" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Back to login
        </a>
      </div>

      <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center">
        <div class="mb-5 sm:mb-8">
          <h1 class="text-title-sm sm:text-title-md mb-2 font-semibold text-gray-800 dark:text-white/90">Reset Password</h1>
          <p class="text-sm text-gray-500 dark:text-gray-400">Enter your email and we'll send you a reset link.</p>
        </div>

        <!-- Status -->
        <div v-if="status" class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-600 dark:bg-green-900/20 dark:text-green-400">
          {{ status }}
        </div>

        <!-- Errors -->
        <div v-if="Object.keys(form.errors).length" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-600 dark:bg-red-900/20 dark:text-red-400">
          <div v-for="(error, key) in form.errors" :key="key">{{ error }}</div>
        </div>

        <form @submit.prevent="submit">
          <div class="space-y-5">
            <div>
              <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                Email<span class="text-error-500">*</span>
              </label>
              <input
                v-model="form.email"
                type="email"
                placeholder="info@gmail.com"
                required
                autofocus
                class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
              />
            </div>

            <button type="submit" :disabled="form.processing" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium text-white transition disabled:opacity-60">
              <svg v-if="form.processing" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
              </svg>
              Send Reset Link
            </button>
          </div>
        </form>

        <div class="mt-5">
          <p class="text-center text-sm font-normal text-gray-700 sm:text-start dark:text-gray-400">
            Remembered your password?
            <a href="/vue/login" class="text-brand-500 hover:text-brand-600 dark:text-brand-400">Sign In</a>
          </p>
        </div>
      </div>
    </div>

    <!-- Branding Side -->
    <div class="bg-brand-950 relative hidden h-full w-full items-center lg:grid lg:w-1/2 dark:bg-white/5">
      <div class="z-1 flex items-center justify-center">
        <div class="absolute right-0 top-0 -z-1 w-full max-w-[250px] xl:max-w-[450px]">
          <img src="/src/images/shape/grid-01.svg" alt="grid" />
        </div>
        <div class="absolute bottom-0 left-0 -z-1 w-full max-w-[250px] rotate-180 xl:max-w-[450px]">
          <img src="/src/images/shape/grid-01.svg" alt="grid" />
        </div>
        <div class="flex max-w-xs flex-col items-center">
          <a href="/vue" class="mb-4 block">
            <img src="/src/images/logo/auth-logo.svg" alt="Logo" />
          </a>
          <p class="text-center text-gray-400 dark:text-white/60">
            TailAdmin — Your Premium Dashboard Starter
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  status: String,
})

const form = useForm({
  email: '',
})

function submit() {
  form.post('/vue/forgot-password')
}
</script>
