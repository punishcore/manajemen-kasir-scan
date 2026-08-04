<script setup lang="ts">
import { computed } from 'vue';
import { formatRupiah } from '@/lib/format';

interface DayData {
    date: string;
    total: number;
    count: number;
}

const props = defineProps<{
    data: DayData[];
}>();

const maxTotal = computed(() => Math.max(...props.data.map((d) => d.total), 1));

function barHeight(total: number): number {
    return Math.round((total / maxTotal.value) * 100);
}

function shortDate(dateStr: string): string {
    return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short' }).format(
        new Date(dateStr),
    );
}
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <h3 class="mb-4 text-sm font-semibold text-gray-700">Penjualan 7 Hari Terakhir</h3>
        <div v-if="data.length === 0" class="flex h-32 items-center justify-center text-sm text-gray-400">
            Belum ada data penjualan.
        </div>
        <div v-else class="flex items-end gap-2 h-40">
            <div
                v-for="day in data"
                :key="day.date"
                class="flex flex-1 flex-col items-center gap-1"
            >
                <span class="text-[10px] tabular-nums text-gray-500">
                    {{ formatRupiah(day.total) }}
                </span>
                <div
                    class="w-full rounded-t-sm bg-indigo-500 transition-all"
                    :style="{ height: `${barHeight(day.total)}%`, minHeight: '4px' }"
                    :title="`${day.count} transaksi`"
                />
                <span class="text-[10px] text-gray-500">{{ shortDate(day.date) }}</span>
            </div>
        </div>
    </div>
</template>
