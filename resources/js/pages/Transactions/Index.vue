<script setup lang="ts">
import { ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Components/templates/AppLayout.vue';
import Badge from '@/Components/atoms/Badge.vue';
import { formatRupiah, formatDateTime } from '@/lib/format';
import type { Transaction } from '@/types/transaction';
import type { SharedProps } from '@/types/global.d';

interface PaginatedTransactions {
    data: Transaction[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    transactions: PaginatedTransactions;
    filters: {
        date_from?: string;
        date_to?: string;
        payment_method?: string;
    };
}>();

const page = usePage<SharedProps>();
const isAdmin = page.props.auth?.user?.role === 'admin';

const dateFrom = ref(props.filters.date_from ?? '');
const dateTo = ref(props.filters.date_to ?? '');
const paymentMethod = ref(props.filters.payment_method ?? '');

function applyFilters() {
    router.get(
        '/transaksi',
        {
            date_from: dateFrom.value || undefined,
            date_to: dateTo.value || undefined,
            payment_method: paymentMethod.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

watch([dateFrom, dateTo, paymentMethod], applyFilters);
</script>

<template>
    <AppLayout title="Riwayat Transaksi">
        <div class="space-y-4">
            <h2 class="text-lg font-semibold text-gray-800">Riwayat Transaksi</h2>

            <!-- Filters -->
            <div class="flex flex-wrap gap-3">
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Dari:</label>
                    <input
                        v-model="dateFrom"
                        type="date"
                        class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Sampai:</label>
                    <input
                        v-model="dateTo"
                        type="date"
                        class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                </div>
                <select
                    v-model="paymentMethod"
                    class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">Semua Metode</option>
                    <option value="cash">Tunai</option>
                    <option value="non_cash">Non-Tunai</option>
                </select>
            </div>

            <!-- Table -->
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kode</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                            <th v-if="isAdmin" class="px-4 py-3 text-left font-medium text-gray-500">Kasir</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Total</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-500">Metode</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-if="transactions.data.length === 0">
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                Tidak ada transaksi ditemukan.
                            </td>
                        </tr>
                        <tr
                            v-for="trx in transactions.data"
                            :key="trx.id"
                            class="hover:bg-gray-50"
                        >
                            <td class="px-4 py-3 font-mono text-xs text-gray-700">
                                {{ trx.transaction_code }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ formatDateTime(trx.created_at) }}
                            </td>
                            <td v-if="isAdmin" class="px-4 py-3 text-gray-600">
                                {{ trx.user?.name ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums font-medium text-gray-800">
                                {{ formatRupiah(trx.grand_total) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <Badge :variant="trx.payment_method === 'cash' ? 'blue' : 'gray'">
                                    {{ trx.payment_method === 'cash' ? 'Tunai' : 'Non-Tunai' }}
                                </Badge>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <Badge :variant="trx.status === 'completed' ? 'green' : 'red'">
                                    {{ trx.status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                                </Badge>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a
                                    :href="`/transaksi/${trx.id}`"
                                    class="text-indigo-600 hover:text-indigo-800"
                                >
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div
                    v-if="transactions.last_page > 1"
                    class="flex items-center justify-between border-t border-gray-200 px-4 py-3"
                >
                    <p class="text-xs text-gray-500">
                        Halaman {{ transactions.current_page }} dari {{ transactions.last_page }}
                    </p>
                    <div class="flex gap-2">
                        <a
                            v-if="transactions.prev_page_url"
                            :href="transactions.prev_page_url"
                            class="rounded-md border border-gray-300 px-3 py-1 text-xs hover:bg-gray-50"
                        >
                            ← Sebelumnya
                        </a>
                        <a
                            v-if="transactions.next_page_url"
                            :href="transactions.next_page_url"
                            class="rounded-md border border-gray-300 px-3 py-1 text-xs hover:bg-gray-50"
                        >
                            Berikutnya →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
