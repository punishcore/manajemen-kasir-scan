<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useBarcodeScanner } from '@/hooks/useBarcodeScanner';

const props = withDefaults(
    defineProps<{
        enabled?: boolean;
    }>(),
    { enabled: true },
);

const emit = defineEmits<{
    scan: [barcode: string];
}>();

const inputRef = ref<HTMLInputElement | null>(null);
const manualInput = ref('');

// Handle fast scanner input from physical device
useBarcodeScanner({
    onScan: (barcode) => emit('scan', barcode),
    enabled: props.enabled,
});

function submitManual() {
    const val = manualInput.value.trim();
    if (val) {
        emit('scan', val);
        manualInput.value = '';
    }
}

onMounted(() => {
    inputRef.value?.focus();
});
</script>

<template>
    <div class="flex gap-2">
        <input
            ref="inputRef"
            v-model="manualInput"
            type="text"
            placeholder="Scan atau ketik barcode, lalu Enter…"
            class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            @keydown.enter.prevent="submitManual"
        />
        <button
            type="button"
            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
            @click="submitManual"
        >
            Cari
        </button>
    </div>
</template>
