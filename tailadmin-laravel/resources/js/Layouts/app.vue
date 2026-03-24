<template>
  <div
    :class="{ 'dark bg-gray-900': darkMode }"
    class="min-h-screen"
  >
    <!-- Preloader -->
    <div
      v-if="loaded"
      class="fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black"
    >
      <div class="h-16 w-16 animate-spin rounded-full border-4 border-solid border-brand-500 border-t-transparent"></div>
    </div>

    <!-- Page Wrapper -->
    <div class="flex h-screen overflow-hidden">

      <!-- Sidebar -->
      <AppSidebar :sidebar-toggle="sidebarToggle" @toggle-sidebar="sidebarToggle = !sidebarToggle" />

      <!-- Content Area -->
      <div class="relative flex flex-1 flex-col overflow-x-hidden overflow-y-auto">

        <!-- Mobile Overlay -->
        <div
          :class="sidebarToggle ? 'block xl:hidden' : 'hidden'"
          class="fixed z-50 h-screen w-full bg-gray-900/50"
          @click="sidebarToggle = false"
        ></div>

        <!-- Main Content -->
        <main>
          <!-- Header -->
          <AppHeader
            :sidebar-toggle="sidebarToggle"
            :dark-mode="darkMode"
            @toggle-sidebar="sidebarToggle = !sidebarToggle"
            @toggle-dark="darkMode = !darkMode"
          />

          <!-- Page Content -->
          <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
            <slot />
          </div>
        </main>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import AppSidebar from '@/Components/AppSidebar.vue'
import AppHeader from '@/Components/AppHeader.vue'

const loaded = ref(true)
const darkMode = ref(false)
const sidebarToggle = ref(false)

onMounted(() => {
  // Dark mode from localStorage
  const stored = localStorage.getItem('darkMode')
  if (stored !== null) {
    darkMode.value = JSON.parse(stored)
  }

  // Watch for dark mode changes and persist
  // Done via vue watch below

  // Hide preloader after 500ms
  setTimeout(() => {
    loaded.value = false
  }, 500)
})

import { watch } from 'vue'
watch(darkMode, (val) => {
  localStorage.setItem('darkMode', JSON.stringify(val))
})
</script>