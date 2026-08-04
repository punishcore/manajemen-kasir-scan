<script setup lang="ts">
import { computed } from 'vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

type Variant = 'primary' | 'secondary' | 'danger' | 'ghost' | 'outline' | 'success' | 'warning';
type Size = 'xs' | 'sm' | 'md' | 'lg' | 'icon';

const props = withDefaults(
    defineProps<{
        variant?: Variant;
        size?: Size;
        loading?: boolean;
        disabled?: boolean;
        type?: 'button' | 'submit' | 'reset';
        class?: string;
        iconLeft?: string;
        iconRight?: string;
    }>(),
    {
        variant: 'primary',
        size: 'md',
        loading: false,
        disabled: false,
        type: 'button',
        class: '',
    },
);

const variantClasses: Record<Variant, string> = {
    primary:
        'bg-violet-600 text-white hover:bg-violet-700 active:bg-violet-800 focus-visible:ring-violet-500 disabled:bg-violet-300 shadow-sm shadow-violet-200/50 dark:shadow-violet-900/30',
    secondary:
        'bg-gray-100 text-gray-800 hover:bg-gray-200 active:bg-gray-300 focus-visible:ring-gray-400 disabled:bg-gray-50 disabled:text-gray-400 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700',
    danger:
        'bg-red-600 text-white hover:bg-red-700 active:bg-red-800 focus-visible:ring-red-500 disabled:bg-red-300 shadow-sm shadow-red-200/50 dark:shadow-red-900/30',
    success:
        'bg-emerald-600 text-white hover:bg-emerald-700 active:bg-emerald-800 focus-visible:ring-emerald-500 disabled:bg-emerald-300 shadow-sm',
    warning:
        'bg-amber-500 text-white hover:bg-amber-600 active:bg-amber-700 focus-visible:ring-amber-500 disabled:bg-amber-300 shadow-sm',
    ghost:
        'bg-transparent text-gray-700 hover:bg-gray-100 active:bg-gray-200 focus-visible:ring-gray-400 dark:text-gray-300 dark:hover:bg-gray-800',
    outline:
        'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 active:bg-gray-100 focus-visible:ring-gray-400 dark:border-gray-600 dark:bg-transparent dark:text-gray-300 dark:hover:bg-gray-800',
};

const sizeClasses: Record<Size, string> = {
    xs: 'h-7 px-2.5 text-xs gap-1',
    sm: 'h-8 px-3 text-sm gap-1.5',
    md: 'h-9 px-4 text-sm gap-2',
    lg: 'h-11 px-5 text-base gap-2.5',
    icon: 'h-9 w-9 p-0',
};

const computedClass = computed(() => [
    'inline-flex items-center justify-center rounded-xl font-medium transition-all duration-150',
    'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2',
    'disabled:cursor-not-allowed disabled:opacity-60',
    variantClasses[props.variant],
    sizeClasses[props.size],
    props.class,
]);
</script>

<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        :class="computedClass"
    >
        <LucideIcon
            v-if="loading"
            name="Loader2"
            class="h-4 w-4 animate-spin"
            aria-label="Loading"
        />
        <LucideIcon
            v-else-if="iconLeft"
            :name="iconLeft"
            class="h-4 w-4 shrink-0"
            :aria-label="iconLeft"
        />
        <slot />
        <LucideIcon
            v-if="iconRight && !loading"
            :name="iconRight"
            class="h-4 w-4 shrink-0"
            :aria-label="iconRight"
        />
    </button>
</template>
