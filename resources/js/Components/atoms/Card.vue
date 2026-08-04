<script setup lang="ts">
withDefaults(
    defineProps<{
        hover?: boolean;
        padding?: 'none' | 'sm' | 'md' | 'lg';
        class?: string;
    }>(),
    {
        hover: false,
        padding: 'md',
        class: '',
    },
);

const paddingClasses = {
    none: '',
    sm: 'p-3',
    md: 'p-4 sm:p-5',
    lg: 'p-5 sm:p-6',
};
</script>

<template>
    <div
        :class="[
            'rounded-2xl bg-white shadow-sm ring-1 ring-gray-200/60',
            'dark:bg-gray-900 dark:ring-gray-800/60',
            hover ? 'transition-shadow hover:shadow-md cursor-pointer' : '',
            paddingClasses[padding],
            $props.class,
        ]"
    >
        <!-- Optional header slot -->
        <div v-if="$slots.header" class="mb-4 border-b border-gray-100 pb-3 dark:border-gray-800">
            <slot name="header" />
        </div>

        <slot />

        <!-- Optional footer slot -->
        <div v-if="$slots.footer" class="mt-4 border-t border-gray-100 pt-3 dark:border-gray-800">
            <slot name="footer" />
        </div>
    </div>
</template>
