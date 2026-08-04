<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import StockBadge from '../molecules/StockBadge.vue';
import Badge from '../atoms/Badge.vue';
import BarcodeDisplay from '../atoms/BarcodeDisplay.vue';
import { formatRupiah } from '@/lib/format';
import type { Product } from '@/types/product';

defineProps<{
    products: {
        data: Product[];
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}>();

const barcodePopup = ref<Product | null>(null);
</script>

<template>
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Barcode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Kategori</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Harga Jual</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Stok</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <tr v-if="products.data.length === 0">
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400 dark:text-gray-500">
                            Tidak ada produk ditemukan.
                        </td>
                    </tr>
                    <tr
                        v-for="product in products.data"
                        :key="product.id"
                        class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/30"
                    >
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900 dark:text-white">{{ product.name }}</div>
                            <div v-if="product.sku" class="text-xs text-gray-400">SKU: {{ product.sku }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <button
                                type="button"
                                class="flex items-center gap-1.5 font-mono text-xs text-indigo-600 hover:text-indigo-800 dark:text-indigo-400"
                                @click="barcodePopup = product"
                            >
                                <LucideIcon
                                    name="Barcode"
                                    class="h-3.5 w-3.5"
                                    aria-label="Barcode"
                                />
                                {{ product.barcode }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ product.category?.name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right tabular-nums font-medium text-gray-900 dark:text-white">
                            {{ formatRupiah(product.sell_price) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <StockBadge :stock="product.stock" :threshold="product.low_stock_threshold" />
                        </td>
                        <td class="px-4 py-3 text-center">
                            <Badge :variant="product.is_active ? 'green' : 'gray'">
                                {{ product.is_active ? 'Aktif' : 'Nonaktif' }}
                            </Badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <Link :href="`/produk/${product.id}/edit`" class="text-xs font-medium text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Edit</Link>
                                <Link
                                    :href="`/produk/${product.id}`"
                                    method="delete"
                                    as="button"
                                    class="text-xs font-medium text-red-500 hover:text-red-700"
                                    preserve-scroll
                                >Hapus</Link>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="products.last_page > 1" class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Halaman {{ products.current_page }} dari {{ products.last_page }}
            </p>
            <div class="flex gap-2">
                <Link v-if="products.prev_page_url" :href="products.prev_page_url"
                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    ← Sebelumnya
                </Link>
                <Link v-if="products.next_page_url" :href="products.next_page_url"
                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Berikutnya →
                </Link>
            </div>
        </div>
    </div>

    <!-- Barcode popup modal -->
    <Teleport to="body">
        <div
            v-if="barcodePopup"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
            @click.self="barcodePopup = null"
        >
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ barcodePopup.name }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ formatRupiah(barcodePopup.sell_price) }}</p>
                    </div>
                    <button type="button" @click="barcodePopup = null"
                        class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700">
                        <LucideIcon
                            name="X"
                            class="h-5 w-5"
                            aria-label="Close barcode popup"
                        />
                    </button>
                </div>
                <div class="flex justify-center">
                    <BarcodeDisplay
                        :value="barcodePopup.barcode"
                        :type="barcodePopup.barcode_type"
                        :label="barcodePopup.name"
                        size="lg"
                    />
                </div>
            </div>
        </div>
    </Teleport>
</template>
