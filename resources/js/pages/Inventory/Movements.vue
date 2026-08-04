<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Components/templates/AppLayout.vue';
import Button from '@/Components/atoms/Button.vue';
import Badge from '@/Components/atoms/Badge.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import type { Product } from '@/types/product';

interface StockMovement {
    id: number;
    type: 'in' | 'out' | 'adjustment';
    quantity: number;
    note: string | null;
    reference_id: number | null;
    created_at: string;
    user: { id: number; name: string } | null;
}

interface PaginatedMovements {
    data: StockMovement[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

defineProps<{
    product: Product;
    movements: PaginatedMovements;
}>();

const typeConfig: Record<string, { label: string; variant: 'green' | 'red' | 'yellow' | 'blue' | 'gray'; icon: string; sign: string; textClass: string }> = {
    in: {
        label: 'Stok Masuk',
        variant: 'green',
        icon: 'ArrowDownLeft',
        sign: '+',
        textClass: 'text-emerald-600 dark:text-emerald-400',
    },
    out: {
        label: 'Stok Keluar',
        variant: 'red',
        icon: 'ArrowUpRight',
        sign: '-',
        textClass: 'text-red-600 dark:text-red-400',
    },
    adjustment: {
        label: 'Penyesuaian',
        variant: 'yellow',
        icon: 'ArrowUpDown',
        sign: '',
        textClass: 'text-amber-600 dark:text-amber-400',
    },
};

function formatDate(dateStr: string) {
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function getSign(movement: StockMovement) {
    if (movement.type === 'adjustment') {
        return movement.quantity >= 0 ? '+' : '';
    }
    return typeConfig[movement.type]?.sign ?? '';
}
</script>

<template>
    <AppLayout :title="`Riwayat Stok: ${product.name}`">
        <div class="space-y-5">

            <!-- Header -->
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <Link href="/stok">
                        <Button variant="ghost" size="sm" icon-left="ArrowLeft">
                            Kembali
                        </Button>
                    </Link>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat Stok</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ product.name }}</p>
                    </div>
                </div>
            </div>

            <!-- Product info card -->
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Stok Saat Ini</p>
                    <p :class="[
                        'mt-1 text-2xl font-bold tabular-nums',
                        product.stock === 0 ? 'text-red-600 dark:text-red-400' :
                        product.stock <= product.low_stock_threshold ? 'text-amber-600 dark:text-amber-400' :
                        'text-emerald-600 dark:text-emerald-400'
                    ]">{{ product.stock }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">{{ product.unit }}</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Min. Stok</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ product.low_stock_threshold }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">{{ product.unit }}</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Barcode</p>
                    <p class="mt-1 font-mono text-base font-semibold text-gray-900 dark:text-white truncate">{{ product.barcode }}</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Pergerakan</p>
                    <p class="mt-1 text-2xl font-bold text-violet-600 dark:text-violet-400">{{ movements.total }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">catatan</p>
                </div>
            </div>

            <!-- Movements list -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Riwayat Pergerakan</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ movements.total }} total catatan</p>
                </div>

                <div v-if="movements.data.length === 0" class="flex flex-col items-center gap-2 py-12 text-center">
                    <LucideIcon name="ClipboardList" class="h-10 w-10 text-gray-300 dark:text-gray-600" aria-label="No movements" />
                    <p class="text-sm text-gray-400 dark:text-gray-500">Belum ada riwayat pergerakan stok</p>
                </div>

                <ul v-else class="divide-y divide-gray-100 dark:divide-gray-800">
                    <li
                        v-for="movement in movements.data"
                        :key="movement.id"
                        class="flex items-start gap-4 px-5 py-4 hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition-colors"
                    >
                        <!-- Type icon -->
                        <div
                            :class="[
                                'mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl',
                                movement.type === 'in' ? 'bg-emerald-50 dark:bg-emerald-900/20' :
                                movement.type === 'out' ? 'bg-red-50 dark:bg-red-900/20' :
                                'bg-amber-50 dark:bg-amber-900/20',
                            ]"
                        >
                            <LucideIcon
                                :name="typeConfig[movement.type]?.icon ?? 'ArrowUpDown'"
                                :class="['h-4 w-4', typeConfig[movement.type]?.textClass ?? 'text-gray-500']"
                                :aria-label="movement.type"
                            />
                        </div>

                        <!-- Detail -->
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <Badge :variant="typeConfig[movement.type]?.variant ?? 'gray'">
                                    {{ typeConfig[movement.type]?.label ?? movement.type }}
                                </Badge>
                                <span v-if="movement.reference_id" class="text-xs text-gray-400">
                                    #TRX-{{ movement.reference_id }}
                                </span>
                            </div>
                            <p v-if="movement.note" class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ movement.note }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">
                                {{ formatDate(movement.created_at) }}
                                <span v-if="movement.user" class="ml-1">
                                    · oleh <span class="font-medium text-gray-600 dark:text-gray-300">{{ movement.user.name }}</span>
                                </span>
                            </p>
                        </div>

                        <!-- Quantity -->
                        <div class="shrink-0 text-right">
                            <p :class="['text-lg font-bold tabular-nums', typeConfig[movement.type]?.textClass ?? 'text-gray-700']">
                                {{ getSign(movement) }}{{ movement.quantity }}
                            </p>
                            <p class="text-xs text-gray-400">{{ product.unit }}</p>
                        </div>
                    </li>
                </ul>

                <!-- Pagination -->
                <div v-if="movements.last_page > 1" class="flex items-center justify-between border-t border-gray-100 px-5 py-3 dark:border-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Halaman {{ movements.current_page }} dari {{ movements.last_page }}
                    </p>
                    <div class="flex gap-2">
                        <Link v-if="movements.prev_page_url" :href="movements.prev_page_url">
                            <Button variant="outline" size="xs" icon-left="ChevronLeft">Sebelumnya</Button>
                        </Link>
                        <Link v-if="movements.next_page_url" :href="movements.next_page_url">
                            <Button variant="outline" size="xs" icon-right="ChevronRight">Berikutnya</Button>
                        </Link>
                    </div>
                </div>
            </div>

        </div>
    </AppLayout>
</template>
