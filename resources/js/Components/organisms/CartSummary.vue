<script setup lang="ts">
import { useCartStore } from '@/stores/cartStore';
import QuantityStepper from '../molecules/QuantityStepper.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import { formatRupiah } from '@/lib/format';

const cart = useCartStore();

function lineTotal(item: (typeof cart.items)[number]): number {
    return item.product.sell_price * item.qty - item.discount;
}
</script>

<template>
    <div class="flex h-full flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-50 dark:bg-violet-900/20">
                    <LucideIcon name="ShoppingCart" class="h-3.5 w-3.5 text-violet-600 dark:text-violet-400" aria-label="Cart" />
                </div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Keranjang</h3>
            </div>
            <div class="flex items-center gap-2">
                <span
                    v-if="cart.items.length > 0"
                    class="flex h-5 min-w-[20px] items-center justify-center rounded-full bg-violet-600 px-1.5 text-[10px] font-bold text-white"
                >
                    {{ cart.items.length }}
                </span>
                <button
                    v-if="cart.items.length > 0"
                    type="button"
                    class="flex items-center gap-1 text-xs text-red-500 hover:text-red-700 transition-colors"
                    @click="cart.clearCart()"
                >
                    <LucideIcon name="Trash2" class="h-3.5 w-3.5" aria-label="Clear cart" />
                    Kosongkan
                </button>
            </div>
        </div>

        <!-- Item list -->
        <div class="flex-1 overflow-y-auto">
            <!-- Empty state -->
            <div
                v-if="cart.items.length === 0"
                class="flex h-full flex-col items-center justify-center gap-3 px-4 py-12 text-center"
            >
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 dark:bg-gray-800">
                    <LucideIcon name="ShoppingCart" class="h-7 w-7 text-gray-400" aria-label="Empty cart" />
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Keranjang kosong</p>
                    <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">Scan barcode produk untuk menambahkan item</p>
                </div>
            </div>

            <!-- Items -->
            <ul v-else class="divide-y divide-gray-100 dark:divide-gray-800/60">
                <li
                    v-for="item in cart.items"
                    :key="item.product_id"
                    class="group flex items-start gap-3 px-4 py-3 transition-colors hover:bg-gray-50/50 dark:hover:bg-gray-800/20"
                >
                    <!-- Product icon -->
                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-800">
                        <LucideIcon name="Package" class="h-4 w-4" aria-label="Product" />
                    </div>

                    <!-- Product info -->
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-gray-800 dark:text-gray-200">
                            {{ item.product.name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ formatRupiah(item.product.sell_price) }} / {{ item.product.unit }}
                        </p>
                        <div v-if="item.discount > 0" class="mt-0.5 flex items-center gap-1">
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-1.5 py-0.5 text-[10px] font-medium text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400">
                                <LucideIcon name="Tag" class="h-2.5 w-2.5" aria-label="Discount" />
                                -{{ formatRupiah(item.discount) }}
                            </span>
                        </div>
                    </div>

                    <!-- Qty + actions -->
                    <div class="flex flex-col items-end gap-1.5">
                        <QuantityStepper
                            :model-value="item.qty"
                            :min="1"
                            :max="item.product.stock"
                            @update:model-value="cart.updateQty(item.product_id, $event)"
                        />
                        <p class="text-sm font-bold tabular-nums text-gray-900 dark:text-white">
                            {{ formatRupiah(lineTotal(item)) }}
                        </p>
                        <button
                            type="button"
                            class="flex items-center gap-1 text-[10px] text-red-400 opacity-0 transition-all group-hover:opacity-100 hover:text-red-600"
                            @click="cart.removeItem(item.product_id)"
                        >
                            <LucideIcon name="Trash2" class="h-3 w-3" aria-label="Remove item" />
                            Hapus
                        </button>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Totals -->
        <div v-if="cart.items.length > 0" class="border-t border-gray-100 px-4 py-3 space-y-2 dark:border-gray-800">
            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                <span>Subtotal ({{ cart.items.length }} item)</span>
                <span class="tabular-nums font-medium text-gray-800 dark:text-gray-200">{{ formatRupiah(cart.subtotal) }}</span>
            </div>
            <div v-if="cart.discountTotal > 0" class="flex items-center justify-between text-sm text-emerald-600 dark:text-emerald-400">
                <span class="flex items-center gap-1">
                    <LucideIcon name="Tag" class="h-3.5 w-3.5" aria-label="Discount" />
                    Total Diskon
                </span>
                <span class="tabular-nums font-medium">-{{ formatRupiah(cart.discountTotal) }}</span>
            </div>
            <div class="flex items-center justify-between rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-800/50">
                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Total</span>
                <span class="text-lg font-bold tabular-nums text-violet-600 dark:text-violet-400">{{ formatRupiah(cart.grandTotal) }}</span>
            </div>
        </div>
    </div>
</template>
