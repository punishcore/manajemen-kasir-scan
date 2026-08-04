<script setup lang="ts">
import { watch } from 'vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

type ModalSize = 'sm' | 'md' | 'lg' | 'xl' | 'full';

const props = withDefaults(
    defineProps<{
        open: boolean;
        title?: string;
        description?: string;
        size?: ModalSize;
        closeOnOverlay?: boolean;
    }>(),
    {
        size: 'md',
        closeOnOverlay: true,
    },
);

const emit = defineEmits<{
    'update:open': [value: boolean];
    close: [];
}>();

const sizeClasses: Record<ModalSize, string> = {
    sm: 'max-w-sm',
    md: 'max-w-md',
    lg: 'max-w-lg',
    xl: 'max-w-2xl',
    full: 'max-w-4xl',
};

function close() {
    emit('update:open', false);
    emit('close');
}

function handleOverlayClick() {
    if (props.closeOnOverlay) close();
}

// Lock body scroll when open
watch(() => props.open, (val) => {
    if (typeof document !== 'undefined') {
        document.body.style.overflow = val ? 'hidden' : '';
    }
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-all duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="open"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                role="dialog"
                aria-modal="true"
                :aria-label="title"
            >
                <!-- Overlay -->
                <div
                    class="absolute inset-0 bg-gray-950/60 backdrop-blur-sm"
                    @click="handleOverlayClick"
                />

                <!-- Panel -->
                <Transition
                    enter-active-class="transition-all duration-200 ease-out"
                    enter-from-class="opacity-0 scale-95 translate-y-2"
                    enter-to-class="opacity-100 scale-100 translate-y-0"
                    leave-active-class="transition-all duration-150 ease-in"
                    leave-from-class="opacity-100 scale-100 translate-y-0"
                    leave-to-class="opacity-0 scale-95 translate-y-2"
                >
                    <div
                        v-if="open"
                        :class="['relative w-full rounded-2xl bg-white shadow-2xl dark:bg-gray-900 dark:ring-1 dark:ring-white/10', sizeClasses[size]]"
                    >
                        <!-- Header -->
                        <div v-if="title || $slots.header" class="flex items-start justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                            <slot name="header">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ title }}</h3>
                                    <p v-if="description" class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ description }}</p>
                                </div>
                            </slot>
                            <button
                                type="button"
                                class="ml-3 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                                @click="close"
                            >
                                <LucideIcon name="X" class="h-4 w-4" aria-label="Close modal" />
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="px-5 py-4">
                            <slot />
                        </div>

                        <!-- Footer -->
                        <div v-if="$slots.footer" class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                            <slot name="footer" />
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
