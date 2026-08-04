<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        error?: boolean;
        class?: string;
        modelValue?: string | number;
        size?: 'sm' | 'md' | 'lg';
    }>(),
    {
        error: false,
        class: '',
        modelValue: '',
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
    'block w-full rounded-xl border transition-colors duration-150',
    'placeholder:text-gray-400 dark:placeholder:text-gray-600',
    'focus:outline-none focus:ring-2 focus:ring-offset-0',
    'disabled:cursor-not-allowed disabled:opacity-60',
    'bg-white dark:bg-gray-800/50',
    'text-gray-900 dark:text-gray-100',
    sizeClasses[props.size],
    props.error
        ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20 dark:border-red-600 dark:focus:ring-red-500/20'
        : 'border-gray-200 focus:border-violet-500 focus:ring-violet-500/20 dark:border-gray-700 dark:focus:border-violet-500 dark:focus:ring-violet-500/20',
    props.class,
]);
</script>

<template>
    <input
        :value="modelValue"
        :class="computedClass"
        v-bind="$attrs"
        @input="emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />
</template>
