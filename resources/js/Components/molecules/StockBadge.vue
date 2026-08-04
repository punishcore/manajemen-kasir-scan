<script setup lang="ts">
import { computed } from 'vue';
import Badge from '../atoms/Badge.vue';

const props = defineProps<{
    stock: number;
    threshold: number;
}>();

const variant = computed(() => {
    if (props.stock === 0) return 'red';
    if (props.stock <= props.threshold) return 'yellow';
    return 'green';
});

const label = computed(() => {
    if (props.stock === 0) return 'Habis';
    if (props.stock <= props.threshold) return `Menipis (${props.stock})`;
    return `Aman (${props.stock})`;
});
</script>

<template>
    <Badge :variant="variant">{{ label }}</Badge>
</template>
