import { onMounted, onUnmounted, type Ref } from 'vue';

interface BarcodeScannerOptions {
    onScan: (barcode: string) => void;
    /** Max ms between keystrokes considered a scanner input (default: 50ms) */
    maxKeystrokeGap?: number;
    /** Minimum barcode length (default: 4) */
    minLength?: number;
    /** Whether scanner detection is active */
    enabled?: Ref<boolean> | boolean;
}

/**
 * Vue composable: detect input from USB/Bluetooth barcode scanner (keyboard wedge).
 * Scanners type very fast (<50ms per char) then send Enter.
 * Manual typing is slower — we use keystroke timing to tell them apart.
 */
export function useBarcodeScanner({
    onScan,
    maxKeystrokeGap = 50,
    minLength = 4,
    enabled = true,
}: BarcodeScannerOptions): void {
    let buffer = '';
    let lastKeyTime = 0;

    function isEnabled(): boolean {
        if (typeof enabled === 'boolean') return enabled;
        return enabled.value;
    }

    function handleKeyDown(e: KeyboardEvent): void {
        if (!isEnabled()) return;

        // Ignore modifier combinations
        if (e.ctrlKey || e.altKey || e.metaKey) return;

        const now = Date.now();
        const gap = now - lastKeyTime;
        lastKeyTime = now;

        // Gap too large → reset buffer (user is typing manually)
        if (gap > maxKeystrokeGap && buffer.length > 0) {
            buffer = '';
        }

        if (e.key === 'Enter') {
            const barcode = buffer.trim();
            if (barcode.length >= minLength) {
                onScan(barcode);
            }
            buffer = '';
            return;
        }

        // Only accept printable single characters
        if (e.key.length === 1) {
            buffer += e.key;
        }
    }

    onMounted(() => {
        document.addEventListener('keydown', handleKeyDown);
    });

    onUnmounted(() => {
        document.removeEventListener('keydown', handleKeyDown);
    });
}
