<script setup lang="ts">
import AppLayout from '@/Components/templates/AppLayout.vue';
import SalesChart from '@/Components/organisms/SalesChart.vue';
import StockBadge from '@/Components/molecules/StockBadge.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import Badge from '@/Components/atoms/Badge.vue';
import { formatRupiah } from '@/lib/format';
import type { Product } from '@/types/product';

interface DashboardSummary {
    today_revenue: number;
    today_transactions: number;
    monthly_revenue: number;
    monthly_transactions: number;
}

interface DayData {
    date: string;
    total: number;
    count: number;
}

const props = defineProps<{
    summary: DashboardSummary;
    sales_chart: DayData[];
    low_stock_products: Product[];
}>();

const statCards = [
    {
        label: 'Omzet Hari Ini',
        value: () => formatRupiah(props.summary.today_revenue),
        icon: 'Banknote',
        color: 'violet',
        bg: 'bg-violet-500',
        ring: 'ring-violet-200/60 dark:ring-violet-800/50',
        text: 'text-violet-700 dark:text-violet-300',
        lightBg: 'bg-violet-50 dark:bg-violet-900/20',
        iconBg: 'bg-violet-500/10 dark:bg-violet-500/20',
        iconText: 'text-violet-600 dark:text-violet-400',
        trend: '+12.5%',
        trendUp: true,
    },
    {
        label: 'Transaksi Hari Ini',
        value: () => String(props.summary.today_transactions),
        icon: 'ShoppingBag',
        bg: 'bg-blue-500',
        ring: 'ring-blue-200/60 dark:ring-blue-800/50',
        text: 'text-blue-700 dark:text-blue-300',
        lightBg: 'bg-blue-50 dark:bg-blue-900/20',
        iconBg: 'bg-blue-500/10 dark:bg-blue-500/20',
        iconText: 'text-blue-600 dark:text-blue-400',
        trend: '+3',
        trendUp: true,
    },
    {
        label: 'Omzet Bulan Ini',
        value: () => formatRupiah(props.summary.monthly_revenue),
        icon: 'TrendingUp',
        bg: 'bg-emerald-500',
        ring: 'ring-emerald-200/60 dark:ring-emerald-800/50',
        text: 'text-emerald-700 dark:text-emerald-300',
        lightBg: 'bg-emerald-50 dark:bg-emerald-900/20',
        iconBg: 'bg-emerald-500/10 dark:bg-emerald-500/20',
        iconText: 'text-emerald-600 dark:text-emerald-400',
        trend: '+8.2%',
        trendUp: true,
    },
    {
        label: 'Transaksi Bulan Ini',
        value: () => String(props.summary.monthly_transactions),
        icon: 'Receipt',
        bg: 'bg-amber-500',
        ring: 'ring-amber-200/60 dark:ring-amber-800/50',
        text: 'text-amber-700 dark:text-amber-300',
        lightBg: 'bg-amber-50 dark:bg-amber-900/20',
        iconBg: 'bg-amber-500/10 dark:bg-amber-500/20',
        iconText: 'text-amber-600 dark:text-amber-400',
        trend: '-2.1%',
        trendUp: false,
    },
];
</script>

<template>
    <AppLayout title="Dashboard">
        <div class="space-y-6">

            <!-- Welcome banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-700 p-5 text-white shadow-md shadow-violet-200/50 dark:shadow-violet-900/30">
                <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-white/5" />
                <div class="absolute -bottom-6 -left-4 h-28 w-28 rounded-full bg-white/5" />
                <div class="relative">
                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-200/90">Selamat datang kembali</p>
                    <h2 class="mt-1 text-xl font-bold">Ringkasan Bisnis Hari Ini</h2>
                    <p class="mt-1 text-sm text-violet-200/80">Pantau performa penjualan dan stok produk Anda.</p>
                </div>
            </div>

            <!-- Summary stat cards -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div
                    v-for="card in statCards"
                    :key="card.label"
                    :class="['relative overflow-hidden rounded-2xl bg-white p-4 shadow-sm ring-1 dark:bg-gray-900', card.ring]"
                >
                    <!-- Icon -->
                    <div class="mb-3 flex items-center justify-between">
                        <div :class="['flex h-10 w-10 items-center justify-center rounded-xl', card.iconBg]">
                            <LucideIcon :name="card.icon" :class="['h-5 w-5', card.iconText]" :aria-label="card.label" />
                        </div>
                        <!-- Trend badge -->
                        <span
                            :class="[
                                'inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold',
                                card.trendUp
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                    : 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                            ]"
                        >
                            <LucideIcon
                                :name="card.trendUp ? 'TrendingUp' : 'TrendingDown'"
                                class="h-2.5 w-2.5"
                                :aria-label="card.trendUp ? 'Naik' : 'Turun'"
                            />
                            {{ card.trend }}
                        </span>
                    </div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ card.label }}</p>
                    <p :class="['mt-0.5 text-xl font-bold tabular-nums', card.text]">
                        {{ card.value() }}
                    </p>
                </div>
            </div>

            <!-- Chart -->
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Grafik Penjualan</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">7 hari terakhir</p>
                    </div>
                    <Badge variant="purple" dot>Live</Badge>
                </div>
                <SalesChart :data="sales_chart" />
            </div>

            <!-- Low stock alert -->
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 dark:bg-amber-900/20">
                            <LucideIcon name="AlertTriangle" class="h-4 w-4 text-amber-600 dark:text-amber-400" aria-label="Warning" />
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Stok Menipis</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Produk yang perlu diisi ulang</p>
                        </div>
                    </div>
                    <Badge v-if="low_stock_products.length > 0" variant="yellow">
                        {{ low_stock_products.length }} produk
                    </Badge>
                </div>
                <div v-if="low_stock_products.length === 0" class="flex flex-col items-center gap-2 px-5 py-10 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 dark:bg-emerald-900/20">
                        <LucideIcon name="CheckCircle2" class="h-6 w-6 text-emerald-500" aria-label="All good" />
                    </div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Semua stok aman</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500">Tidak ada produk yang perlu diisi ulang.</p>
                </div>
                <ul v-else class="divide-y divide-gray-100 dark:divide-gray-800">
                    <li
                        v-for="product in low_stock_products"
                        :key="product.id"
                        class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors"
                    >
                        <!-- Product icon -->
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-800">
                            <LucideIcon name="Package" class="h-4 w-4 text-gray-500 dark:text-gray-400" aria-label="Product" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-800 dark:text-gray-200">{{ product.name }}</p>
                            <p class="text-xs text-gray-400">{{ product.barcode }}</p>
                        </div>
                        <StockBadge
                            :stock="product.stock"
                            :threshold="product.low_stock_threshold"
                        />
                    </li>
                </ul>
                <div v-if="low_stock_products.length > 0" class="border-t border-gray-100 px-5 py-3 dark:border-gray-800">
                    <a href="/produk" class="text-xs font-medium text-violet-600 hover:text-violet-700 dark:text-violet-400 dark:hover:text-violet-300">
                        Lihat semua produk →
                    </a>
                </div>
            </div>

        </div>
    </AppLayout>
</template>
