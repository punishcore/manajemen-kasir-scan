<script setup lang="ts">
import { ref, watch, onUnmounted } from 'vue';
import { BrowserMultiFormatReader } from '@zxing/browser';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
    scan: [barcode: string];
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const reader = new BrowserMultiFormatReader();
let controls: { stop: () => void } | null = null;

async function startScanner() {
    if (!videoRef.value) return;
    try {
        controls = await reader.decodeFromConstraints(
            { video: { facingMode: 'environment' } },
            videoRef.value,
            (result, err) => {
                if (result) {
                    emit('scan', result.getText());
                    close();
                }
                // Ignore continuous not-found errors
                void err;
            },
        );
    } catch (e) {
        console.error('Camera scanner error:', e);
    }
}

function stopScanner() {
    controls?.stop();
    controls = null;
}

function close() {
    stopScanner();
    emit('update:open', false);
}

watch(
    () => props.open,
    async (val) => {
        if (val) {
            // Wait for DOM to update with video element
            await new Promise((r) => setTimeout(r, 100));
            await startScanner();
        } else {
            stopScanner();
        }
    },
);

onUnmounted(() => stopScanner());
</script>

<template>
    <Teleport to="body">
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
            @click.self="close"
        >
            <div class="w-full max-w-sm rounded-lg bg-white shadow-xl">
                <div class="flex items-center justify-between border-b px-4 py-3">
                    <h2 class="text-base font-semibold text-gray-800">Scan dengan Kamera</h2>
                    <button
                        type="button"
                        class="text-gray-400 hover:text-gray-600"
                        aria-label="Tutup"
                        @click="close"
                    >
                        ✕
                    </button>
                </div>
                <div class="p-4">
                    <div class="overflow-hidden rounded-md bg-black">
                        <video
                            ref="videoRef"
                            class="h-64 w-full object-cover"
                            autoplay
                            playsinline
                            muted
                        />
                    </div>
                    <p class="mt-3 text-center text-xs text-gray-500">
                        Arahkan kamera ke barcode/QR produk
                    </p>
                </div>
            </div>
        </div>
    </Teleport>
</template>
