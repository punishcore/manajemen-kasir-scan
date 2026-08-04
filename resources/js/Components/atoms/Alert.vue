<script setup lang="ts">
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

type AlertVariant = 'info' | 'success' | 'warning' | 'error';

const props = withDefaults(
    defineProps<{
        variant?: AlertVariant;
        title?: string;
        dismissible?: boolean;
        class?: string;
    }>(),
    {
        variant: 'info',
        dismissible: false,
        class: '',
    },
);

const emit = defineEmits<{ dismiss: [] }>();

const config: Record<AlertVariant, { icon: string; classes: string; iconClass: string }> = {
    info: {
        icon: 'Info',
        classes: 'bg-blue-50 border-blue-200/60 text-blue-800 dark:bg-blue-900/20 dark:border-blue-800/50 dark:text-blue-300',
        iconClass: 'text-blue-500 dark:text-blue-400',
    },
    success: {
        icon: 'CheckCircle2',
        classes: 'bg-emerald-50 border-emerald-200/60 text-emerald-800 dark:bg-emerald-900/20 dark:border-emerald-800/50 dark:text-emerald-300',
        iconClass: 'text-emerald-500 dark:text-emerald-400',
    },
    warning: {
        icon: 'AlertTriangle',
        classes: 'bg-amber-50 border-amber-200/60 text-amber-800 dark:bg-amber-900/20 dark:border-amber-800/50 dark:text-amber-300',
        iconClass: 'text-amber-500 dark:text-amber-400',
    },
    error: {
        icon: 'XCircle',
        classes: 'bg-red-50 border-red-200/60 text-red-800 dark:bg-red-900/20 dark:border-red-800/50 dark:text-red-300',
        iconClass: 'text-red-500 dark:text-red-400',
    },
};
</script>

<template>
    <div
        :class="[
            'flex items-start gap-3 rounded-xl border px-4 py-3 text-sm',
            config[variant].classes,
            $props.class,
        ]"
        role="alert"
    >
        <LucideIcon
            :name="config[variant].icon"
            :class="['mt-0.5 h-4 w-4 shrink-0', config[variant].iconClass]"
            :aria-label="variant"
        />
        <div class="flex-1">
            <p v-if="title" class="font-semibold">{{ title }}</p>
            <div :class="title ? 'mt-1 opacity-90' : ''">
                <slot />
            </div>
        </div>
        <button
            v-if="dismissible"
            type="button"
            class="ml-1 -mr-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg opacity-60 hover:opacity-100 transition-opacity"
            @click="emit('dismiss')"
        >
            <LucideIcon name="X" class="h-3.5 w-3.5" aria-label="Dismiss" />
        </button>
    </div>
</template>
