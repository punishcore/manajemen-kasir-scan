<script setup lang="ts">
import { computed } from 'vue';
import Input from '../atoms/Input.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

const props = withDefaults(
    defineProps<{
        label: string;
        error?: string;
        hint?: string;
        id?: string;
        required?: boolean;
        modelValue?: string | number;
    }>(),
    {
        error: undefined,
        hint: undefined,
        id: undefined,
        required: false,
        modelValue: '',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const fieldId = computed(() =>
    props.id ?? props.label.toLowerCase().replace(/\s+/g, '-'),
);
</script>

<template>
    <div class="space-y-1.5">
        <label :for="fieldId" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ label }}
            <span v-if="required" class="ml-0.5 text-red-500" aria-hidden="true">*</span>
        </label>

        <!-- Default input or custom slot -->
        <slot>
            <Input
                :id="fieldId"
                :error="!!error"
                :model-value="modelValue"
                v-bind="$attrs"
                @update:model-value="emit('update:modelValue', $event)"
            />
        </slot>

        <!-- Error / hint -->
        <p v-if="error" class="flex items-center gap-1.5 text-xs text-red-500">
            <LucideIcon name="AlertCircle" class="h-3.5 w-3.5 shrink-0" aria-label="Error" />
            {{ error }}
        </p>
        <p v-else-if="hint" class="text-xs text-gray-500 dark:text-gray-400">{{ hint }}</p>
    </div>
</template>
