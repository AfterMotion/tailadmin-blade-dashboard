<template>
  <AppLayout>
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">eCommerce Dashboard</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Welcome back! Here's what's happening.</p>
      </div>
    </div>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
      <div v-for="card in stats" :key="card.label" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center justify-between">
          <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ card.label }}</span>
          <span :class="card.up ? 'text-green-500' : 'text-red-500'" class="text-sm font-semibold">{{ card.change }}</span>
        </div>
        <p class="mt-3 text-3xl font-bold text-gray-800 dark:text-white/90">{{ card.value }}</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/app.vue'

defineOptions({ layout: null })

const stats = [
  { label: 'Total Revenue', value: '$45,231', change: '+20.1%', up: true },
  { label: 'Active Users', value: '2,350', change: '+15.3%', up: true },
  { label: 'New Orders', value: '1,247', change: '+8.7%', up: true },
  { label: 'Churn Rate', value: '3.2%', change: '-0.4%', up: false },
]
</script>
