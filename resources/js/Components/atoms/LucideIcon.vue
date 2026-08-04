<script setup lang="ts">
import { computed } from 'vue';
import * as lucideIcons from '@lucide/vue';

const props = withDefaults(
    defineProps<{
        name: keyof typeof lucideIcons;
        ariaLabel?: string;
    }>(),
    {
        ariaLabel: undefined,
    },
);

const iconComponent = computed(() => (lucideIcons as Record<string, any>)[props.name]);
</script>

<template>
    <component
        v-if="iconComponent"
        :is="iconComponent"
        v-bind="$attrs"
    />
</template>
