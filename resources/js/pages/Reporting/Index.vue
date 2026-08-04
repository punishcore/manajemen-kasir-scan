<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Components/templates/AppLayout.vue';
import Button from '@/Components/atoms/Button.vue';
import Badge from '@/Components/atoms/Badge.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import { formatRupiah } from '@/lib/format';

interface TransactionItem {
    id: number;
    product_name: string;
    price: number;
    qty: number;
    discount: number;
    line_total: number;
}

interface Transaction {
    id: number;
    transaction_code: string;
    grand_total: number;
    subtotal: number;
    discount_total: number;
    payment_method: 'cash' | 'non_cash';
    paid_amount: number;
    change_amount: number;
    status: string;
    created_at: string;
    user: { id: number; name: string } | null;
    items: TransactionItem[];
}

interface PaginatedTransactions {
    data: Transaction[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    transactions: PaginatedTransactions;
    filters: {
        dateFrom: string;
        dateTo: string;
    };
}>();

// --- Filter state ---
const dateFrom = ref(props.filters.dateFrom);
const dateTo = ref(props.filters.dateTo);

function applyFilter() {
    router.get('/laporan', { date_from: dateFrom.value, date_to: dateTo.value }, {
        preserveState: true,
        replace: true,
    });
}

function setPreset(preset: 'today' | 'week' | 'month' | 'last_month') {
    const now = new Date();
    let from: Date, to: Date;

    if (preset === 'today') {
        from = to = new Date(now);
    } else if (preset === 'week') {
        to = new Date(now);
        from = new Date(now);
        from.setDate(from.getDate() - 6);
    } else if (preset === 'month') {
        from = new Date(now.getFullYear(), now.getMonth(), 1);
        to = new Date(now);
    } else {
        from = new Date(now.getFullYear(), now.getMonth() - 1, 1);
        to = new Date(now.getFullYear(), now.getMonth(), 0);
    }

    dateFrom.value = from.toISOString().split('T')[0];
    dateTo.value = to.toISOString().split('T')[0];
    applyFilter();
}

// --- Summary computed ---
const totalRevenue = computed(() =>
    props.transactions.data.reduce((sum, t) => sum + Number(t.grand_total), 0)
);
const totalDiscount = computed(() =>
    props.transactions.data.reduce((sum, t) => sum + Number(t.discount_total), 0)
);
const cashCount = computed(() =>
    props.transactions.data.filter(t => t.payment_method === 'cash').length
);
const nonCashCount = computed(() =>
    props.transactions.data.filter(t => t.payment_method === 'non_cash').length
);

// --- Detail expand ---
const expandedId = ref<number | null>(null);
function toggleExpand(id: number) {
    expandedId.value = expandedId.value === id ? null : id;
}

function formatDate(dateStr: string) {
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function formatDateShort(dateStr: string) {
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
    });
}
</script>

<template>
    <AppLayout title="Laporan Penjualan">
        <div class="space-y-5">

            <!-- Header -->
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Laporan Penjualan</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Periode {{ formatDateShort(filters.dateFrom) }} — {{ formatDateShort(filters.dateTo) }}
                    </p>
                </div>
                <Button variant="secondary" size="sm" icon-left="Download">
                    Export
                </Button>
            </div>

            <!-- Date filter card -->
            <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="flex flex-wrap items-end gap-3">
                    <!-- Quick presets -->
                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 transition-colors dark:border-gray-700 dark:text-gray-400 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
                            @click="setPreset('today')"
                        >
                            Hari ini
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 transition-colors dark:border-gray-700 dark:text-gray-400 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
                            @click="setPreset('week')"
                        >
                            7 Hari
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 transition-colors dark:border-gray-700 dark:text-gray-400 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
                            @click="setPreset('month')"
                        >
                            Bulan ini
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 transition-colors dark:border-gray-700 dark:text-gray-400 dark:hover:bg-violet-900/20 dark:hover:text-violet-400"
                            @click="setPreset('last_month')"
                        >
                            Bulan lalu
                        </button>
                    </div>

                    <div class="h-5 w-px bg-gray-200 dark:bg-gray-700 hidden sm:block" />

                    <!-- Custom range -->
                    <div class="flex flex-wrap items-end gap-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Dari</label>
                            <input
                                v-model="dateFrom"
                                type="date"
                                class="h-9 rounded-xl border border-gray-200 px-3 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-gray-700 dark:bg-gray-800/50 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Sampai</label>
                            <input
                                v-model="dateTo"
                                type="date"
                                class="h-9 rounded-xl border border-gray-200 px-3 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-gray-700 dark:bg-gray-800/50 dark:text-white"
                            />
                        </div>
                        <Button variant="primary" size="sm" icon-left="Search" @click="applyFilter">
                            Tampilkan
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Summary cards -->
            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-violet-200/60 dark:bg-gray-900 dark:ring-violet-800/50">
                    <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-900/20">
                        <LucideIcon name="TrendingUp" class="h-4.5 w-4.5 text-violet-600 dark:text-violet-400" aria-label="Revenue" />
                    </div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Omzet</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-violet-700 dark:text-violet-300">
                        {{ formatRupiah(totalRevenue) }}
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-blue-200/60 dark:bg-gray-900 dark:ring-blue-800/50">
                    <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-900/20">
                        <LucideIcon name="Receipt" class="h-4.5 w-4.5 text-blue-600 dark:text-blue-400" aria-label="Transactions" />
                    </div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Transaksi</p>
                    <p class="mt-0.5 text-xl font-bold text-blue-700 dark:text-blue-300">
                        {{ transactions.total }}
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-emerald-200/60 dark:bg-gray-900 dark:ring-emerald-800/50">
                    <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-900/20">
                        <LucideIcon name="Banknote" class="h-4.5 w-4.5 text-emerald-600 dark:text-emerald-400" aria-label="Cash" />
                    </div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Tunai</p>
                    <p class="mt-0.5 text-xl font-bold text-emerald-700 dark:text-emerald-300">
                        {{ cashCount }} trx
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-cyan-200/60 dark:bg-gray-900 dark:ring-cyan-800/50">
                    <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-900/20">
                        <LucideIcon name="CreditCard" class="h-4.5 w-4.5 text-cyan-600 dark:text-cyan-400" aria-label="Non-cash" />
                    </div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">QRIS/Kartu</p>
                    <p class="mt-0.5 text-xl font-bold text-cyan-700 dark:text-cyan-300">
                        {{ nonCashCount }} trx
                    </p>
                </div>
            </div>

            <!-- Transactions table -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Daftar Transaksi</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Menampilkan {{ transactions.data.length }} dari {{ transactions.total }} transaksi
                        </p>
                    </div>
                    <Badge v-if="totalDiscount > 0" variant="yellow">
                        Diskon: {{ formatRupiah(totalDiscount) }}
                    </Badge>
                </div>

                <!-- Empty state -->
                <div v-if="transactions.data.length === 0" class="flex flex-col items-center gap-3 py-16 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 dark:bg-gray-800">
                        <LucideIcon name="ReceiptText" class="h-7 w-7 text-gray-400" aria-label="No transactions" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Tidak ada transaksi</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Coba ubah rentang tanggal</p>
                    </div>
                </div>

                <!-- Table -->
                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm dark:divide-gray-800">
                        <thead class="bg-gray-50/80 dark:bg-gray-800/50">
                            <tr>
                                <th class="w-8 px-3 py-3.5" />
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Kode Transaksi</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Waktu</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Kasir</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Metode</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Item</th>
                                <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            <template v-for="trx in transactions.data" :key="trx.id">
                                <!-- Main row -->
                                <tr
                                    class="cursor-pointer transition-colors hover:bg-gray-50/60 dark:hover:bg-gray-800/30"
                                    @click="toggleExpand(trx.id)"
                                >
                                    <!-- Expand indicator -->
                                    <td class="px-3 py-3.5 text-gray-400">
                                        <LucideIcon
                                            :name="expandedId === trx.id ? 'ChevronDown' : 'ChevronRight'"
                                            class="h-4 w-4 transition-transform"
                                            :aria-label="expandedId === trx.id ? 'Tutup detail' : 'Lihat detail'"
                                        />
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-mono text-xs font-semibold text-violet-600 dark:text-violet-400">
                                            {{ trx.transaction_code }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400">
                                        {{ formatDate(trx.created_at) }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="text-gray-700 dark:text-gray-300">
                                            {{ trx.user?.name ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        <Badge :variant="trx.payment_method === 'cash' ? 'green' : 'blue'" dot>
                                            {{ trx.payment_method === 'cash' ? 'Tunai' : 'QRIS/Kartu' }}
                                        </Badge>
                                    </td>
                                    <td class="px-5 py-3.5 text-center text-gray-600 dark:text-gray-400">
                                        {{ trx.items.length }} item
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <span class="font-bold tabular-nums text-gray-900 dark:text-white">
                                            {{ formatRupiah(trx.grand_total) }}
                                        </span>
                                        <span v-if="trx.discount_total > 0" class="ml-1.5 text-xs text-emerald-600 dark:text-emerald-400">
                                            (-{{ formatRupiah(trx.discount_total) }})
                                        </span>
                                    </td>
                                </tr>

                                <!-- Expanded detail row -->
                                <tr v-if="expandedId === trx.id">
                                    <td colspan="7" class="bg-violet-50/50 px-5 py-4 dark:bg-violet-900/10">
                                        <div class="space-y-3">
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                Detail Item
                                            </p>
                                            <div class="overflow-hidden rounded-xl border border-violet-100 bg-white dark:border-violet-800/30 dark:bg-gray-900">
                                                <table class="min-w-full text-xs">
                                                    <thead>
                                                        <tr class="border-b border-gray-100 dark:border-gray-800">
                                                            <th class="px-4 py-2 text-left font-semibold text-gray-500 dark:text-gray-400">Produk</th>
                                                            <th class="px-4 py-2 text-right font-semibold text-gray-500 dark:text-gray-400">Harga</th>
                                                            <th class="px-4 py-2 text-center font-semibold text-gray-500 dark:text-gray-400">Qty</th>
                                                            <th class="px-4 py-2 text-right font-semibold text-gray-500 dark:text-gray-400">Diskon</th>
                                                            <th class="px-4 py-2 text-right font-semibold text-gray-500 dark:text-gray-400">Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                                                        <tr v-for="item in trx.items" :key="item.id">
                                                            <td class="px-4 py-2.5 font-medium text-gray-800 dark:text-gray-200">{{ item.product_name }}</td>
                                                            <td class="px-4 py-2.5 text-right tabular-nums text-gray-600 dark:text-gray-400">{{ formatRupiah(item.price) }}</td>
                                                            <td class="px-4 py-2.5 text-center text-gray-600 dark:text-gray-400">{{ item.qty }}</td>
                                                            <td class="px-4 py-2.5 text-right tabular-nums text-emerald-600 dark:text-emerald-400">
                                                                {{ item.discount > 0 ? '-' + formatRupiah(item.discount) : '—' }}
                                                            </td>
                                                            <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-gray-900 dark:text-white">{{ formatRupiah(item.line_total) }}</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="border-t border-gray-100 bg-gray-50/50 dark:border-gray-800 dark:bg-gray-800/30">
                                                            <td colspan="4" class="px-4 py-2.5 font-semibold text-gray-700 dark:text-gray-300 text-right">
                                                                Total
                                                            </td>
                                                            <td class="px-4 py-2.5 text-right font-bold tabular-nums text-violet-700 dark:text-violet-400">
                                                                {{ formatRupiah(trx.grand_total) }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- Payment info -->
                                            <div class="flex flex-wrap gap-3 text-xs text-gray-500 dark:text-gray-400">
                                                <span>Dibayar: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ formatRupiah(trx.paid_amount) }}</span></span>
                                                <span v-if="trx.payment_method === 'cash'">
                                                    Kembalian: <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ formatRupiah(trx.change_amount) }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="transactions.last_page > 1" class="flex items-center justify-between border-t border-gray-100 px-5 py-3 dark:border-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Halaman {{ transactions.current_page }} dari {{ transactions.last_page }}
                    </p>
                    <div class="flex gap-2">
                        <a v-if="transactions.prev_page_url" :href="transactions.prev_page_url">
                            <Button variant="outline" size="xs" icon-left="ChevronLeft">Sebelumnya</Button>
                        </a>
                        <a v-if="transactions.next_page_url" :href="transactions.next_page_url">
                            <Button variant="outline" size="xs" icon-right="ChevronRight">Berikutnya</Button>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </AppLayout>
</template>
