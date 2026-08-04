<script setup lang="ts">
import { computed } from 'vue';

type BadgeVariant = 'green' | 'yellow' | 'red' | 'blue' | 'gray' | 'purple' | 'cyan' | 'orange';
type BadgeSize = 'sm' | 'md';

const props = withDefaults(
    defineProps<{
        variant?: BadgeVariant;
        size?: BadgeSize;
        dot?: boolean;
        class?: string;
    }>(),
    {
        variant: 'gray',
        size: 'md',
        dot: false,
        class: '',
    },
);

const variantClasses: Record<BadgeVariant, string> = {
    green: 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/60 dark:bg-emerald-900/20 dark:text-emerald-400 dark:ring-emerald-800/50',
    yellow: 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/60 dark:bg-amber-900/20 dark:text-amber-400 dark:ring-amber-800/50',
    red: 'bg-red-50 text-red-700 ring-1 ring-red-200/60 dark:bg-red-900/20 dark:text-red-400 dark:ring-red-800/50',
    blue: 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/60 dark:bg-blue-900/20 dark:text-blue-400 dark:ring-blue-800/50',
    gray: 'bg-gray-100 text-gray-600 ring-1 ring-gray-200/60 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700/50',
    purple: 'bg-violet-50 text-violet-700 ring-1 ring-violet-200/60 dark:bg-violet-900/20 dark:text-violet-400 dark:ring-violet-800/50',
    cyan: 'bg-cyan-50 text-cyan-700 ring-1 ring-cyan-200/60 dark:bg-cyan-900/20 dark:text-cyan-400 dark:ring-cyan-800/50',
    orange: 'bg-orange-50 text-orange-700 ring-1 ring-orange-200/60 dark:bg-orange-900/20 dark:text-orange-400 dark:ring-orange-800/50',
};

const dotColors: Record<BadgeVariant, string> = {
    green: 'bg-emerald-500',
    yellow: 'bg-amber-500',
    red: 'bg-red-500',
    blue: 'bg-blue-500',
    gray: 'bg-gray-400',
    purple: 'bg-violet-500',
    cyan: 'bg-cyan-500',
    orange: 'bg-orange-500',
};

const sizeClasses: Record<BadgeSize, string> = {
    sm: 'px-2 py-0.5 text-[10px] gap-1',
    md: 'px-2.5 py-1 text-xs gap-1.5',
};

const computedClass = computed(() => [
    'inline-flex items-center rounded-full font-medium',
    variantClasses[props.variant],
    sizeClasses[props.size],
    props.class,
]);
</script>

<template>
    <span :class="computedClass">
        <span
            v-if="dot"
            :class="['h-1.5 w-1.5 rounded-full shrink-0', dotColors[variant]]"
        />
        <slot />
    </span>
</template>
