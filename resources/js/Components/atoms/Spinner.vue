<script setup lang="ts">
import { computed } from 'vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

type SpinnerSize = 'sm' | 'md' | 'lg';

const props = withDefaults(
    defineProps<{
        size?: SpinnerSize;
        class?: string;
    }>(),
    {
        size: 'md',
        class: '',
    },
);

const sizeClasses: Record<SpinnerSize, string> = {
    sm: 'h-4 w-4',
    md: 'h-6 w-6',
    lg: 'h-8 w-8',
};

const computedClass = computed(() => [
    'animate-spin text-current',
    sizeClasses[props.size],
    props.class,
]);
</script>

<template>
    <LucideIcon
        name="Loader2"
        :class="computedClass"
        aria-label="Loading"
    />
</template>
