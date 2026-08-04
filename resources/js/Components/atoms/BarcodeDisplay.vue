<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import QRCode from 'qrcode';
import JsBarcode from 'jsbarcode';

const props = withDefaults(
    defineProps<{
        value: string;
        type?: 'barcode' | 'qr';
        label?: string;
        size?: 'sm' | 'md' | 'lg';
    }>(),
    {
        type: 'barcode',
        label: '',
        size: 'md',
    },
);

const canvasRef = ref<HTMLCanvasElement | null>(null);
const svgRef = ref<SVGElement | null>(null);
const qrDataUrl = ref('');
const error = ref('');

const sizeMap = {
    sm: { width: 120, height: 50, qr: 80 },
    md: { width: 200, height: 80, qr: 128 },
    lg: { width: 300, height: 100, qr: 200 },
};

async function render() {
    error.value = '';
    const s = sizeMap[props.size];

    if (props.type === 'qr') {
        try {
            qrDataUrl.value = await QRCode.toDataURL(props.value, {
                width: s.qr,
                margin: 1,
                color: {
                    dark: '#1e293b',
                    light: '#ffffff',
                },
            });
        } catch (e) {
            error.value = 'Gagal render QR';
        }
    } else {
        if (!svgRef.value) return;
        try {
            JsBarcode(svgRef.value, props.value, {
                format: 'CODE128',
                width: 2,
                height: s.height,
                displayValue: true,
                fontSize: 12,
                margin: 4,
                background: '#ffffff',
                lineColor: '#1e293b',
            });
        } catch (e) {
            error.value = 'Gagal render barcode';
        }
    }
}

onMounted(render);
watch(() => [props.value, props.type, props.size], render);

function print() {
    const w = window.open('', '_blank', 'width=400,height=300');
    if (!w) return;
    const content = props.type === 'qr'
        ? `<img src="${qrDataUrl.value}" style="display:block;margin:auto"/>`
        : svgRef.value?.outerHTML ?? '';

    w.document.write(`
        <!DOCTYPE html><html><head>
        <title>Label: ${props.label || props.value}</title>
        <style>body{font-family:sans-serif;text-align:center;padding:20px}
        p{margin:4px 0;font-size:13px}</style>
        </head><body>
        <p><strong>${props.label || props.value}</strong></p>
        ${content}
        <p style="font-size:11px;color:#666">${props.value}</p>
        <script>window.onload=()=>{window.print();window.close()}<\/script>
        </body></html>
    `);
    w.document.close();
}
</script>

<template>
    <div class="inline-flex flex-col items-center gap-1">
        <div
            v-if="error"
            class="rounded bg-red-50 px-2 py-1 text-xs text-red-600 dark:bg-red-900/30 dark:text-red-400"
        >
            {{ error }}
        </div>

        <!-- QR Code -->
        <img
            v-if="type === 'qr' && qrDataUrl"
            :src="qrDataUrl"
            :alt="`QR: ${value}`"
            class="rounded"
        />

        <!-- Barcode -->
        <svg
            v-else-if="type === 'barcode'"
            ref="svgRef"
            class="rounded bg-white"
        />

        <!-- Print button -->
        <button
            type="button"
            class="mt-1 inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-indigo-900/30"
            @click="print"
        >
            <LucideIcon
                name="Printer"
                class="h-3 w-3"
                aria-label="Print label"
            />
            Cetak Label
        </button>
    </div>
</template>
