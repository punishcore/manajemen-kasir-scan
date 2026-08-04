<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import CashierLayout from '@/Components/templates/CashierLayout.vue';
import BarcodeScannerInput from '@/Components/organisms/BarcodeScannerInput.vue';
import CameraScannerModal from '@/Components/organisms/CameraScannerModal.vue';
import CartSummary from '@/Components/organisms/CartSummary.vue';
import CheckoutPanel from '@/Components/organisms/CheckoutPanel.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import Spinner from '@/Components/atoms/Spinner.vue';
import { useCartStore } from '@/stores/cartStore';
import type { Product } from '@/types/product';
import type { Transaction } from '@/types/transaction';
import { formatRupiah } from '@/lib/format';

defineOptions({ layout: undefined });

const cart = useCartStore();
const cameraOpen = ref(false);
const lookupLoading = ref(false);
const lookupError = ref('');
const lastTransaction = ref<Transaction | null>(null);

async function handleScan(barcode: string) {
    lookupError.value = '';
    lookupLoading.value = true;

    try {
        const res = await fetch(`/api/v1/products/lookup?barcode=${encodeURIComponent(barcode)}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        const json = await res.json();

        if (!json.success) {
            lookupError.value = json.message ?? 'Produk tidak ditemukan.';
            return;
        }

        cart.addItem(json.data as Product);
    } catch {
        lookupError.value = 'Gagal menghubungi server.';
    } finally {
        lookupLoading.value = false;
    }
}

function onCheckoutSuccess(trx: Record<string, unknown>) {
    lastTransaction.value = trx as unknown as Transaction;
}

function newTransaction() {
    lastTransaction.value = null;
}
</script>

<template>
    <CashierLayout>
        <!-- Success receipt overlay -->
        <Transition
            enter-active-class="transition-all duration-300 ease-out"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
        >
            <div
                v-if="lastTransaction"
                class="absolute inset-0 z-40 flex items-center justify-center bg-gray-950/70 backdrop-blur-sm p-6"
            >
                <div class="w-full max-w-sm overflow-hidden rounded-3xl bg-white shadow-2xl dark:bg-gray-900">
                    <!-- Success header -->
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-6 text-center text-white">
                        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white/20 ring-4 ring-white/30">
                            <LucideIcon name="CheckCircle2" class="h-8 w-8 text-white" aria-label="Success" />
                        </div>
                        <h2 class="text-xl font-bold">Pembayaran Berhasil!</h2>
                        <p class="mt-1 text-sm text-emerald-100/80">{{ lastTransaction.transaction_code }}</p>
                    </div>

                    <!-- Amount info -->
                    <div class="p-6 space-y-4">
                        <div class="rounded-2xl bg-gray-50 p-4 text-center dark:bg-gray-800">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Dibayar</p>
                            <p class="mt-1 text-3xl font-bold tabular-nums text-gray-900 dark:text-white">
                                {{ formatRupiah(lastTransaction.grand_total) }}
                            </p>
                        </div>

                        <div v-if="lastTransaction.payment_method === 'cash'" class="flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 dark:bg-emerald-900/20 dark:border-emerald-800/50">
                            <span class="flex items-center gap-2 text-sm text-emerald-700 dark:text-emerald-400">
                                <LucideIcon name="ArrowDownLeft" class="h-4 w-4" aria-label="Change" />
                                Kembalian
                            </span>
                            <span class="text-lg font-bold tabular-nums text-emerald-700 dark:text-emerald-400">
                                {{ formatRupiah(lastTransaction.change_amount) }}
                            </span>
                        </div>

                        <button
                            type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-md hover:from-violet-700 hover:to-indigo-700 transition-all"
                            @click="newTransaction"
                        >
                            <LucideIcon name="Plus" class="h-4 w-4" aria-label="New transaction" />
                            Transaksi Baru
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Main POS layout: left = scan area, right = cart -->
        <div class="flex flex-1 overflow-hidden">
            <!-- Left panel: scan + status -->
            <div class="flex flex-1 flex-col overflow-hidden">
                <!-- Scan bar -->
                <div class="flex items-center gap-2 border-b border-gray-200 bg-white p-3 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex-1">
                        <BarcodeScannerInput @scan="handleScan" />
                    </div>
                    <button
                        type="button"
                        class="flex h-9 items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors shrink-0"
                        @click="cameraOpen = true"
                    >
                        <LucideIcon name="Camera" class="h-4 w-4" aria-label="Camera scanner" />
                        <span class="hidden sm:inline">Kamera</span>
                    </button>
                </div>

                <!-- Status messages -->
                <Transition
                    enter-active-class="transition-all duration-200"
                    enter-from-class="opacity-0 -translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                >
                    <div v-if="lookupLoading || lookupError" class="px-4 pt-3">
                        <div v-if="lookupLoading" class="flex items-center gap-2.5 rounded-xl bg-blue-50 px-4 py-3 text-sm text-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
                            <Spinner size="sm" />
                            Mencari produk…
                        </div>
                        <div
                            v-else-if="lookupError"
                            class="flex items-center gap-2.5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200/60 dark:bg-red-900/20 dark:text-red-400 dark:ring-red-800/50"
                        >
                            <LucideIcon name="AlertCircle" class="h-4 w-4 shrink-0" aria-label="Error" />
                            {{ lookupError }}
                        </div>
                    </div>
                </Transition>

                <!-- Center content: empty state or hint -->
                <div v-if="cart.items.length === 0 && !lookupLoading" class="flex flex-1 flex-col items-center justify-center gap-4 p-8 text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-gray-100 dark:bg-gray-800">
                        <LucideIcon name="Barcode" class="h-10 w-10 text-gray-400" aria-label="Scan barcode" />
                    </div>
                    <div>
                        <p class="text-base font-semibold text-gray-600 dark:text-gray-300">Siap untuk scan</p>
                        <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">Tempelkan barcode ke scanner atau ketik manual di atas</p>
                    </div>
                </div>
            </div>

            <!-- Right panel: cart + checkout -->
            <div class="flex w-80 shrink-0 flex-col border-l border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 xl:w-96">
                <!-- Cart -->
                <div class="flex-1 overflow-y-auto min-h-0">
                    <CartSummary />
                </div>
                <!-- Checkout -->
                <div class="shrink-0 border-t border-gray-200 p-4 dark:border-gray-800">
                    <CheckoutPanel @success="onCheckoutSuccess" />
                </div>
            </div>
        </div>

        <CameraScannerModal v-model:open="cameraOpen" @scan="handleScan" />
    </CashierLayout>
</template>
