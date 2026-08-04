<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue?: string | number;
        error?: boolean;
        class?: string;
        placeholder?: string;
        size?: 'sm' | 'md' | 'lg';
    }>(),
    {
        error: false,
        class: '',
        modelValue: '',
        placeholder: '',
        size: 'md',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const sizeClasses = {
    sm: 'h-8 px-3 text-xs',
    md: 'h-9 px-3 py-2 text-sm',
    lg: 'h-11 px-4 text-base',
};

const computedClass = computed(() => [
    'block w-full rounded-xl border transition-colors duration-150 appearance-none',
    'bg-white dark:bg-gray-800/50',
    'text-gray-900 dark:text-gray-100',
    'pr-9', // space for the dropdown icon
    'focus:outline-none focus:ring-2 focus:ring-offset-0',
    'disabled:cursor-not-allowed disabled:opacity-60',
    sizeClasses[props.size],
    props.error
        ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20 dark:border-red-600'
        : 'border-gray-200 focus:border-violet-500 focus:ring-violet-500/20 dark:border-gray-700 dark:focus:border-violet-500',
    props.class,
]);
</script>

<template>
    <div class="relative">
        <select
            :value="modelValue"
            :class="computedClass"
            v-bind="$attrs"
            @change="emit('update:modelValue', ($event.target as HTMLSelectElement).value)"
        >
            <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
            <slot />
        </select>
        <!-- Dropdown chevron -->
        <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400 dark:text-gray-500">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m6 8 4 4 4-4" />
            </svg>
        </div>
    </div>
</template>
