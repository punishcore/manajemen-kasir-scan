<script setup lang="ts">
import { ref, watch } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Components/templates/AppLayout.vue';
import Button from '@/Components/atoms/Button.vue';
import Input from '@/Components/atoms/Input.vue';
import Badge from '@/Components/atoms/Badge.vue';
import Modal from '@/Components/atoms/Modal.vue';
import Alert from '@/Components/atoms/Alert.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import StockBadge from '@/Components/molecules/StockBadge.vue';
import { formatRupiah } from '@/lib/format';
import { useDebounce } from '@/hooks/useDebounce';
import type { Product } from '@/types/product';

interface PaginatedProducts {
    data: Product[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    products: PaginatedProducts;
    filters: { search?: string };
}>();

// --- Filter ---
const search = ref(props.filters.search ?? '');
const debouncedSearch = useDebounce(search, 400);

watch(debouncedSearch, (val) => {
    router.get('/stok', { search: val || undefined }, { preserveState: true, replace: true });
});

// --- Adjust Modal ---
const adjustOpen = ref(false);
const adjustLoading = ref(false);
const adjustError = ref('');
const adjustSuccess = ref('');

const adjustForm = ref({
    product_id: 0,
    product_name: '',
    current_stock: 0,
    type: 'in' as 'in' | 'adjustment',
    quantity: 1,
    note: '',
});

function openAdjust(product: Product) {
    adjustForm.value = {
        product_id: product.id,
        product_name: product.name,
        current_stock: product.stock,
        type: 'in',
        quantity: 1,
        note: '',
    };
    adjustError.value = '';
    adjustSuccess.value = '';
    adjustOpen.value = true;
}

async function submitAdjust() {
    adjustError.value = '';
    adjustLoading.value = true;

    try {
        const res = await fetch('/stok/adjust', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                product_id: adjustForm.value.product_id,
                type: adjustForm.value.type,
                quantity: adjustForm.value.type === 'adjustment'
                    ? adjustForm.value.quantity
                    : Math.abs(adjustForm.value.quantity),
                note: adjustForm.value.note || undefined,
            }),
        });

        const json = await res.json();

        if (!res.ok) {
            const msgs = json.errors ? Object.values(json.errors).flat().join(', ') : (json.message ?? 'Gagal menyesuaikan stok.');
            adjustError.value = msgs as string;
            return;
        }

        adjustSuccess.value = json.message ?? 'Stok berhasil diperbarui.';
        // Refresh the page data
        router.reload({ only: ['products'] });
        setTimeout(() => {
            adjustOpen.value = false;
            adjustSuccess.value = '';
        }, 1200);
    } catch {
        adjustError.value = 'Gagal menghubungi server.';
    } finally {
        adjustLoading.value = false;
    }
}

// Hitung stok setelah adjustmen (preview)
const previewStock = () => {
    const qty = adjustForm.value.type === 'in'
        ? Math.abs(adjustForm.value.quantity)
        : adjustForm.value.quantity; // bisa negatif
    return adjustForm.value.current_stock + qty;
};

// --- Summary ---
const outOfStock = () => props.products.data.filter(p => p.stock === 0).length;
const lowStock = () => props.products.data.filter(p => p.stock > 0 && p.stock <= p.low_stock_threshold).length;
</script>

<template>
    <AppLayout title="Manajemen Stok">
        <div class="space-y-5">

            <!-- Header -->
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Manajemen Stok</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ products.total }} produk terdaftar
                    </p>
                </div>
            </div>

            <!-- Stats summary cards -->
            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 dark:bg-emerald-900/20">
                            <LucideIcon name="PackageCheck" class="h-4 w-4 text-emerald-600 dark:text-emerald-400" aria-label="Stock OK" />
                        </div>
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Stok Aman</span>
                    </div>
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ products.data.filter(p => p.stock > p.low_stock_threshold).length }}
                    </p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 dark:bg-amber-900/20">
                            <LucideIcon name="AlertTriangle" class="h-4 w-4 text-amber-600 dark:text-amber-400" aria-label="Low stock" />
                        </div>
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Stok Menipis</span>
                    </div>
                    <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ lowStock() }}</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 dark:bg-red-900/20">
                            <LucideIcon name="PackageX" class="h-4 w-4 text-red-600 dark:text-red-400" aria-label="Out of stock" />
                        </div>
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Habis</span>
                    </div>
                    <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ outOfStock() }}</p>
                </div>
            </div>

            <!-- Filter bar -->
            <div class="flex items-center gap-2.5 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <LucideIcon name="Search" class="h-4 w-4" aria-label="Cari" />
                    </span>
                    <Input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama produk…"
                        class="pl-9"
                    />
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm dark:divide-gray-800">
                        <thead class="bg-gray-50/80 dark:bg-gray-800/50">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Produk</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Kategori</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Stok Saat Ini</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Min. Stok</th>
                                <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                                <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            <tr v-if="products.data.length === 0">
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <LucideIcon name="PackageSearch" class="h-10 w-10 text-gray-300 dark:text-gray-600" aria-label="No products" />
                                        <p class="text-sm text-gray-400 dark:text-gray-500">Tidak ada produk ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                            <tr
                                v-for="product in products.data"
                                :key="product.id"
                                class="group transition-colors hover:bg-gray-50/50 dark:hover:bg-gray-800/30"
                            >
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-800">
                                            <LucideIcon name="Package" class="h-4 w-4 text-gray-500 dark:text-gray-400" aria-label="Product" />
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">{{ product.name }}</p>
                                            <p v-if="product.sku" class="text-xs text-gray-400">SKU: {{ product.sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-gray-600 dark:text-gray-400">
                                    {{ product.category?.name ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span :class="[
                                        'text-lg font-bold tabular-nums',
                                        product.stock === 0 ? 'text-red-600 dark:text-red-400' :
                                        product.stock <= product.low_stock_threshold ? 'text-amber-600 dark:text-amber-400' :
                                        'text-gray-900 dark:text-white'
                                    ]">{{ product.stock }}</span>
                                    <span class="ml-1 text-xs text-gray-400">{{ product.unit }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-center text-gray-600 dark:text-gray-400">
                                    {{ product.low_stock_threshold }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <StockBadge :stock="product.stock" :threshold="product.low_stock_threshold" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link :href="`/stok/${product.id}/movements`">
                                            <Button variant="ghost" size="xs" icon-left="History">
                                                Riwayat
                                            </Button>
                                        </Link>
                                        <Button variant="secondary" size="xs" icon-left="ArrowUpDown" @click="openAdjust(product)">
                                            Sesuaikan
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="products.last_page > 1" class="flex items-center justify-between border-t border-gray-100 px-5 py-3 dark:border-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Halaman {{ products.current_page }} dari {{ products.last_page }}
                    </p>
                    <div class="flex gap-2">
                        <Link v-if="products.prev_page_url" :href="products.prev_page_url">
                            <Button variant="outline" size="xs" icon-left="ChevronLeft">Sebelumnya</Button>
                        </Link>
                        <Link v-if="products.next_page_url" :href="products.next_page_url">
                            <Button variant="outline" size="xs" icon-right="ChevronRight">Berikutnya</Button>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Adjust Stock Modal -->
        <Modal v-model:open="adjustOpen" title="Sesuaikan Stok" description="Tambah stok masuk atau lakukan penyesuaian manual">
            <div class="space-y-4">
                <!-- Product info -->
                <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-3 dark:bg-gray-800/50">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-900/20">
                        <LucideIcon name="Package" class="h-5 w-5 text-violet-600 dark:text-violet-400" aria-label="Product" />
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ adjustForm.product_name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Stok saat ini: <span class="font-bold text-gray-800 dark:text-gray-200">{{ adjustForm.current_stock }}</span>
                        </p>
                    </div>
                </div>

                <!-- Type selection -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Perubahan</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            :class="[
                                'flex items-center gap-2 rounded-xl border-2 px-4 py-2.5 text-sm font-medium transition-all',
                                adjustForm.type === 'in'
                                    ? 'border-emerald-500 bg-emerald-50 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400'
                                    : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400',
                            ]"
                            @click="adjustForm.type = 'in'"
                        >
                            <LucideIcon name="ArrowDown" class="h-4 w-4" aria-label="Stock in" />
                            Stok Masuk
                        </button>
                        <button
                            type="button"
                            :class="[
                                'flex items-center gap-2 rounded-xl border-2 px-4 py-2.5 text-sm font-medium transition-all',
                                adjustForm.type === 'adjustment'
                                    ? 'border-amber-500 bg-amber-50 text-amber-700 dark:bg-amber-900/20 dark:text-amber-400'
                                    : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400',
                            ]"
                            @click="adjustForm.type = 'adjustment'"
                        >
                            <LucideIcon name="ArrowUpDown" class="h-4 w-4" aria-label="Adjustment" />
                            Penyesuaian
                        </button>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jumlah
                        <span v-if="adjustForm.type === 'adjustment'" class="font-normal text-gray-400">(negatif untuk kurangi)</span>
                    </label>
                    <Input
                        v-model="adjustForm.quantity"
                        type="number"
                        :min="adjustForm.type === 'in' ? 1 : undefined"
                        :placeholder="adjustForm.type === 'in' ? 'Contoh: 10' : 'Contoh: -5 atau 10'"
                    />
                    <!-- Stock preview -->
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Stok setelah perubahan:
                        <span :class="['font-bold ml-1', previewStock() < 0 ? 'text-red-500' : 'text-violet-600 dark:text-violet-400']">
                            {{ previewStock() }}
                        </span>
                    </p>
                </div>

                <!-- Note (required for adjustment) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Catatan
                        <span v-if="adjustForm.type === 'adjustment'" class="text-red-500 ml-0.5">*</span>
                    </label>
                    <textarea
                        v-model="adjustForm.note"
                        rows="2"
                        class="block w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-gray-700 dark:bg-gray-800/50 dark:text-white"
                        :placeholder="adjustForm.type === 'in' ? 'Contoh: Restok dari supplier (opsional)' : 'Alasan penyesuaian (wajib)'"
                    />
                </div>

                <Alert v-if="adjustError" variant="error">{{ adjustError }}</Alert>
                <Alert v-if="adjustSuccess" variant="success">{{ adjustSuccess }}</Alert>
            </div>

            <template #footer>
                <div class="flex items-center justify-end gap-2">
                    <Button variant="ghost" @click="adjustOpen = false">Batal</Button>
                    <Button
                        variant="primary"
                        :loading="adjustLoading"
                        :disabled="!adjustForm.quantity || adjustLoading"
                        @click="submitAdjust"
                    >
                        Simpan Perubahan
                    </Button>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>
