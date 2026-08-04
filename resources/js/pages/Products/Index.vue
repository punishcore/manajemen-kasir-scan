<script setup lang="ts">
import { ref, watch } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AppLayout from '@/Components/templates/AppLayout.vue';
import ProductTable from '@/Components/organisms/ProductTable.vue';
import Button from '@/Components/atoms/Button.vue';
import Input from '@/Components/atoms/Input.vue';
import Select from '@/Components/atoms/Select.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';
import { useDebounce } from '@/hooks/useDebounce';
import type { Product } from '@/types/product';

interface Category {
    id: number;
    name: string;
}

interface PaginatedProducts {
    data: Product[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
    total: number;
}

const props = defineProps<{
    products: PaginatedProducts;
    categories: Category[];
    filters: {
        search?: string;
        category_id?: string;
        is_active?: string;
    };
}>();

const search = ref(props.filters.search ?? '');
const categoryId = ref(props.filters.category_id ?? '');
const isActive = ref(props.filters.is_active ?? '');

const debouncedSearch = useDebounce(search, 400);

function applyFilters() {
    router.get(
        '/produk',
        {
            search: debouncedSearch.value || undefined,
            category_id: categoryId.value || undefined,
            is_active: isActive.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

function clearFilters() {
    search.value = '';
    categoryId.value = '';
    isActive.value = '';
}

const hasActiveFilters = () => search.value || categoryId.value || isActive.value;

watch([debouncedSearch, categoryId, isActive], applyFilters);
</script>

<template>
    <AppLayout title="Daftar Produk">
        <div class="space-y-5">

            <!-- Header bar -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Produk</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ products.total ?? products.data.length }} produk terdaftar
                    </p>
                </div>
                <Link href="/produk/create">
                    <Button variant="primary" icon-left="Plus">
                        Tambah Produk
                    </Button>
                </Link>
            </div>

            <!-- Filter bar -->
            <div class="flex flex-wrap items-center gap-2.5 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <!-- Search -->
                <div class="relative flex-1 min-w-[200px]">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <LucideIcon name="Search" class="h-4 w-4" aria-label="Search" />
                    </span>
                    <Input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama, barcode, SKU…"
                        class="pl-9"
                    />
                </div>

                <!-- Category filter -->
                <div class="w-44">
                    <Select v-model="categoryId">
                        <option value="">Semua Kategori</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </Select>
                </div>

                <!-- Status filter -->
                <div class="w-36">
                    <Select v-model="isActive">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </Select>
                </div>

                <!-- Clear filters -->
                <Button
                    v-if="hasActiveFilters()"
                    variant="ghost"
                    size="sm"
                    icon-left="X"
                    @click="clearFilters"
                >
                    Reset
                </Button>
            </div>

            <!-- Product table -->
            <ProductTable :products="products" />

        </div>
    </AppLayout>
</template>
