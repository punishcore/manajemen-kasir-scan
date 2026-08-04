<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { useCartStore } from '@/stores/cartStore';
import Button from '../atoms/Button.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import { formatRupiah } from '@/lib/format';

const emit = defineEmits<{
    success: [transaction: Record<string, unknown>];
}>();

const cart = useCartStore();
const paymentMethod = ref<'cash' | 'non_cash'>('cash');
const paidAmount = ref<number>(0);
const loading = ref(false);
const errorMsg = ref('');

const change = computed(() => {
    if (paymentMethod.value !== 'cash') return 0;
    return Math.max(0, paidAmount.value - cart.grandTotal);
});

const isPaidEnough = computed(() => {
    if (paymentMethod.value === 'non_cash') return true;
    return paidAmount.value >= cart.grandTotal;
});

const quickAmounts = computed(() => {
    const total = cart.grandTotal;
    const amounts = [
        Math.ceil(total / 5000) * 5000,
        Math.ceil(total / 10000) * 10000,
        Math.ceil(total / 50000) * 50000,
        Math.ceil(total / 100000) * 100000,
    ];
    // unique and filter duplicates
    return [...new Set(amounts)].filter(a => a >= total).slice(0, 3);
});

function setQuickAmount(amount: number) {
    paidAmount.value = amount;
}

function checkout() {
    if (cart.items.length === 0) {
        errorMsg.value = 'Keranjang kosong.';
        return;
    }
    if (!isPaidEnough.value) {
        errorMsg.value = 'Nominal pembayaran kurang.';
        return;
    }

    errorMsg.value = '';
    loading.value = true;

    router.post(
        '/api/v1/transactions',
        {
            items: cart.items.map((i) => ({
                product_id: i.product_id,
                qty: i.qty,
                discount: i.discount,
            })),
            payment_method: paymentMethod.value,
            paid_amount: paymentMethod.value === 'cash' ? paidAmount.value : cart.grandTotal,
        },
        {
            onSuccess: (page) => {
                const trx = (page.props as Record<string, unknown>).transaction;
                cart.clearCart();
                paidAmount.value = 0;
                emit('success', trx as Record<string, unknown>);
            },
            onError: (errors) => {
                errorMsg.value = Object.values(errors).flat().join(', ');
            },
            onFinish: () => {
                loading.value = false;
            },
        },
    );
}
</script>

<template>
    <div class="flex flex-col gap-4">

        <!-- Total amount display -->
        <div class="rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-700 p-4 text-center text-white shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-widest text-violet-200/80">Total Pembayaran</p>
            <p class="mt-1 text-3xl font-bold tabular-nums">{{ formatRupiah(cart.grandTotal) }}</p>
        </div>

        <!-- Payment method -->
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Metode Pembayaran</p>
            <div class="grid grid-cols-2 gap-2">
                <button
                    type="button"
                    :class="[
                        'flex flex-col items-center gap-1.5 rounded-xl border-2 p-3 text-sm font-medium transition-all',
                        paymentMethod === 'cash'
                            ? 'border-violet-500 bg-violet-50 text-violet-700 dark:bg-violet-900/20 dark:text-violet-300'
                            : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400',
                    ]"
                    @click="paymentMethod = 'cash'"
                >
                    <LucideIcon name="Banknote" class="h-5 w-5" aria-label="Tunai" />
                    Tunai
                </button>
                <button
                    type="button"
                    :class="[
                        'flex flex-col items-center gap-1.5 rounded-xl border-2 p-3 text-sm font-medium transition-all',
                        paymentMethod === 'non_cash'
                            ? 'border-violet-500 bg-violet-50 text-violet-700 dark:bg-violet-900/20 dark:text-violet-300'
                            : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400',
                    ]"
                    @click="paymentMethod = 'non_cash'"
                >
                    <LucideIcon name="CreditCard" class="h-5 w-5" aria-label="Non-Tunai" />
                    QRIS/Kartu
                </button>
            </div>
        </div>

        <!-- Cash input -->
        <div v-if="paymentMethod === 'cash'" class="space-y-3">
            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                    Nominal Dibayar
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-medium text-gray-500 dark:text-gray-400">
                        Rp
                    </span>
                    <input
                        v-model.number="paidAmount"
                        type="number"
                        min="0"
                        step="1000"
                        class="block w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-9 pr-3 text-right text-base font-bold tabular-nums text-gray-900 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-gray-700 dark:bg-gray-800/50 dark:text-white"
                        placeholder="0"
                    />
                </div>
            </div>

            <!-- Quick amounts -->
            <div v-if="quickAmounts.length > 0" class="flex gap-2">
                <button
                    v-for="amount in quickAmounts"
                    :key="amount"
                    type="button"
                    class="flex-1 rounded-lg border border-gray-200 bg-white py-1.5 text-xs font-semibold text-gray-700 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 transition-colors dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
                    @click="setQuickAmount(amount)"
                >
                    {{ formatRupiah(amount) }}
                </button>
            </div>

            <!-- Change display -->
            <Transition
                enter-active-class="transition-all duration-200 ease-out"
                enter-from-class="opacity-0 -translate-y-1 scale-95"
                enter-to-class="opacity-100 translate-y-0 scale-100"
            >
                <div
                    v-if="paidAmount > 0 && isPaidEnough"
                    class="flex items-center justify-between rounded-xl bg-emerald-50 px-4 py-3 dark:bg-emerald-900/20"
                >
                    <div class="flex items-center gap-2 text-sm text-emerald-700 dark:text-emerald-400">
                        <LucideIcon name="ArrowDownLeft" class="h-4 w-4" aria-label="Change" />
                        Kembalian
                    </div>
                    <span class="text-lg font-bold tabular-nums text-emerald-700 dark:text-emerald-400">
                        {{ formatRupiah(change) }}
                    </span>
                </div>
            </Transition>
        </div>

        <!-- Non-cash notice -->
        <div v-else class="flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-3 text-sm text-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
            <LucideIcon name="Info" class="h-4 w-4 shrink-0" aria-label="Info" />
            <span>Pastikan pembayaran QRIS/kartu sudah diterima sebelum konfirmasi.</span>
        </div>

        <!-- Error -->
        <div
            v-if="errorMsg"
            class="flex items-center gap-2 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-400"
        >
            <LucideIcon name="AlertCircle" class="h-4 w-4 shrink-0" aria-label="Error" />
            {{ errorMsg }}
        </div>

        <!-- Pay button -->
        <Button
            type="button"
            variant="primary"
            size="lg"
            :loading="loading"
            :disabled="cart.items.length === 0 || !isPaidEnough"
            class="w-full"
            icon-left="CheckCircle2"
            @click="checkout"
        >
            {{ loading ? 'Memproses...' : 'Bayar Sekarang' }}
        </Button>

        <p v-if="cart.items.length === 0" class="text-center text-xs text-gray-400 dark:text-gray-500">
            Tambahkan produk ke keranjang terlebih dahulu
        </p>
    </div>
</template>
