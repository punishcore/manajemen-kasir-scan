<script setup lang="ts">
const props = withDefaults(
    defineProps<{
        modelValue: number;
        min?: number;
        max?: number;
        disabled?: boolean;
    }>(),
    {
        min: 1,
        max: undefined,
        disabled: false,
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: number];
}>();

function decrement() {
    if (props.modelValue > props.min) {
        emit('update:modelValue', props.modelValue - 1);
    }
}

function increment() {
    if (props.max === undefined || props.modelValue < props.max) {
        emit('update:modelValue', props.modelValue + 1);
    }
}
</script>

<template>
    <div class="flex items-center gap-0.5">
        <button
            type="button"
            :disabled="disabled || modelValue <= min"
            class="flex h-7 w-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 transition-colors hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 disabled:cursor-not-allowed disabled:opacity-40 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:border-violet-600 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
            aria-label="Kurangi"
            @click="decrement"
        >
            <svg class="h-3 w-3" fill="none" viewBox="0 0 12 12" aria-hidden="true">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M2 6h8" />
            </svg>
        </button>
        <span class="min-w-[2rem] text-center text-sm font-bold tabular-nums text-gray-900 dark:text-white">
            {{ modelValue }}
        </span>
        <button
            type="button"
            :disabled="disabled || (max !== undefined && modelValue >= max)"
            class="flex h-7 w-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 transition-colors hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 disabled:cursor-not-allowed disabled:opacity-40 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:border-violet-600 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
            aria-label="Tambah"
            @click="increment"
        >
            <svg class="h-3 w-3" fill="none" viewBox="0 0 12 12" aria-hidden="true">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M6 2v8M2 6h8" />
            </svg>
        </button>
    </div>
</template>
