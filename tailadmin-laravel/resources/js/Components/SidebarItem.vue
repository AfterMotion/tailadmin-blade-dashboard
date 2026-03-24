<template>
  <li>
    <a href="#" @click.prevent="$emit('select')"
      class="menu-item group"
      :class="isActive ? 'menu-item-active' : 'menu-item-inactive'">
      <!-- Icon -->
      <svg :class="isActive ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
        width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <slot name="icon" />
      </svg>

      <!-- Label -->
      <span class="menu-item-text" :class="sidebarToggle ? 'xl:hidden' : ''">
        {{ label }}
      </span>

      <!-- Optional badge -->
      <span v-if="badge" :class="sidebarToggle ? 'xl:hidden' : ''" class="absolute right-10 flex items-center gap-1">
        <span class="menu-dropdown-badge" :class="isActive ? 'menu-dropdown-badge-active' : 'menu-dropdown-badge-inactive'">{{ badge }}</span>
      </span>

      <!-- Arrow -->
      <svg class="menu-item-arrow"
        :class="[isOpen ? 'menu-item-arrow-active' : 'menu-item-arrow-inactive', sidebarToggle ? 'xl:hidden' : '']"
        width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>

    <!-- Dropdown -->
    <div class="translate transform overflow-hidden" :class="isOpen ? 'block' : 'hidden'">
      <ul :class="sidebarToggle ? 'xl:hidden' : 'flex'" class="menu-dropdown mt-2 flex flex-col gap-1 pl-9">
        <slot name="dropdown" />
      </ul>
    </div>
  </li>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  label: String,
  groupKey: String,
  selected: String,
  sidebarToggle: Boolean,
  activePages: Array,
  currentPage: String,
  badge: String,
})

defineEmits(['select'])

const isOpen = computed(() => props.selected === props.groupKey)
const isActive = computed(() =>
  props.selected === props.groupKey || (props.activePages || []).includes(props.currentPage)
)
</script>
