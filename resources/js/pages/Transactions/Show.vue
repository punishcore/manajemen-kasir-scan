<script setup lang="ts">
import AppLayout from '@/Components/templates/AppLayout.vue';
import Badge from '@/Components/atoms/Badge.vue';
import { formatRupiah, formatDateTime } from '@/lib/format';
import type { Transaction } from '@/types/transaction';

const props = defineProps<{
    transaction: Transaction;
}>();
</script>

<template>
    <AppLayout title="Detail Transaksi">
        <div class="mx-auto max-w-2xl space-y-4">
            <div class="flex items-center gap-2">
                <a href="/transaksi" class="text-sm text-indigo-600 hover:underline">← Transaksi</a>
                <span class="text-gray-400">/</span>
                <h2 class="font-mono text-sm font-semibold text-gray-700">
                    {{ transaction.transaction_code }}
                </h2>
            </div>

            <!-- Receipt card -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm print:shadow-none">
                <!-- Header -->
                <div class="mb-4 text-center">
                    <h1 class="text-xl font-bold text-gray-800">Kasirku</h1>
                    <p class="text-xs text-gray-500">{{ formatDateTime(transaction.created_at) }}</p>
                    <p class="font-mono text-xs text-gray-500">{{ transaction.transaction_code }}</p>
                </div>

                <!-- Meta -->
                <div class="mb-4 flex justify-between text-sm text-gray-600">
                    <span>Kasir: {{ transaction.user?.name ?? '—' }}</span>
                    <Badge :variant="transaction.status === 'completed' ? 'green' : 'red'">
                        {{ transaction.status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                    </Badge>
                </div>

                <hr class="my-3 border-dashed" />

                <!-- Items -->
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-gray-500">
                            <th class="pb-2 text-left">Produk</th>
                            <th class="pb-2 text-center">Qty</th>
                            <th class="pb-2 text-right">Harga</th>
                            <th class="pb-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="item in transaction.items" :key="item.id">
                            <td class="py-1.5 text-gray-700">{{ item.product_name }}</td>
                            <td class="py-1.5 text-center tabular-nums text-gray-600">
                                {{ item.qty }}
                            </td>
                            <td class="py-1.5 text-right tabular-nums text-gray-600">
                                {{ formatRupiah(item.price) }}
                            </td>
                            <td class="py-1.5 text-right tabular-nums font-medium text-gray-800">
                                {{ formatRupiah(item.line_total) }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <hr class="my-3 border-dashed" />

                <!-- Totals -->
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="tabular-nums">{{ formatRupiah(transaction.subtotal) }}</span>
                    </div>
                    <div v-if="transaction.discount_total > 0" class="flex justify-between text-green-600">
                        <span>Diskon</span>
                        <span class="tabular-nums">-{{ formatRupiah(transaction.discount_total) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-gray-900">
                        <span>Total</span>
                        <span class="tabular-nums">{{ formatRupiah(transaction.grand_total) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>
                            {{ transaction.payment_method === 'cash' ? 'Tunai' : 'Non-Tunai' }}
                        </span>
                        <span class="tabular-nums">{{ formatRupiah(transaction.paid_amount) }}</span>
                    </div>
                    <div
                        v-if="transaction.payment_method === 'cash'"
                        class="flex justify-between font-medium text-gray-800"
                    >
                        <span>Kembalian</span>
                        <span class="tabular-nums">{{ formatRupiah(transaction.change_amount) }}</span>
                    </div>
                </div>

                <!-- Voided reason -->
                <div
                    v-if="transaction.status === 'voided' && transaction.voided_reason"
                    class="mt-4 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700"
                >
                    Alasan pembatalan: {{ transaction.voided_reason }}
                </div>
            </div>

            <div class="flex gap-2 print:hidden">
                <button
                    type="button"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
                    onclick="window.print()"
                >
                    Cetak Struk
                </button>
            </div>
        </div>
    </AppLayout>
</template>
