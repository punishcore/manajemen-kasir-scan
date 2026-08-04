<script setup lang="ts">
import { useThemeStore } from '@/stores/themeStore';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

const theme = useThemeStore();
</script>

<template>
    <button
        type="button"
        :aria-label="theme.isDark ? 'Switch to light mode' : 'Switch to dark mode'"
        class="relative inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
        @click="theme.toggle()"
    >
        <LucideIcon
        v-if="theme.isDark"
        name="Sun"
        class="h-5 w-5"
        aria-label="Switch to light mode"
    />
    <LucideIcon
        v-else
        name="Moon"
        class="h-5 w-5"
        aria-label="Switch to dark mode"
    />
    </button>
</template>
