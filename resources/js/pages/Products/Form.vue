<script setup lang="ts">
import AppLayout from '@/Components/templates/AppLayout.vue';
import BarcodeDisplay from '@/Components/atoms/BarcodeDisplay.vue';
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Product } from '@/types/product';

interface Category { id: number; name: string; }

const props = defineProps<{
    product?: Product;
    categories: Category[];
    generatedBarcode?: string;
}>();

const isEdit = !!props.product;

const form = useForm({
    name:                 props.product?.name ?? '',
    sku:                  props.product?.sku ?? '',
    barcode:              props.product?.barcode ?? props.generatedBarcode ?? '',
    barcode_type:         props.product?.barcode_type ?? 'barcode' as 'barcode' | 'qr',
    category_id:          props.product?.category_id ?? '',
    purchase_price:       props.product?.purchase_price ?? 0,
    sell_price:           props.product?.sell_price ?? 0,
    stock:                props.product?.stock ?? 0,
    unit:                 props.product?.unit ?? 'pcs',
    low_stock_threshold:  props.product?.low_stock_threshold ?? 5,
    is_active:            props.product?.is_active ?? true,
    image:                null as File | null,
});

const barcodePreview = computed(() => form.barcode.trim());

function submit() {
    if (isEdit && props.product) {
        form.post(`/produk/${props.product.id}`, { headers: { 'X-HTTP-Method-Override': 'PUT' } });
    } else {
        form.post('/produk');
    }
}

function handleImage(e: Event) {
    form.image = (e.target as HTMLInputElement).files?.[0] ?? null;
}
</script>

<template>
    <AppLayout :title="product ? 'Edit Produk' : 'Tambah Produk'">
        <div class="mx-auto max-w-3xl">
            <!-- Breadcrumb -->
            <div class="mb-5 flex items-center gap-2 text-sm">
                <a href="/produk" class="text-indigo-600 hover:underline dark:text-indigo-400">Produk</a>
                <span class="text-gray-400">/</span>
                <span class="font-medium text-gray-700 dark:text-gray-300">
                    {{ product ? 'Edit Produk' : 'Tambah Produk Baru' }}
                </span>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main form -->
                <div class="lg:col-span-2">
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-5 text-sm font-semibold text-gray-700 dark:text-gray-300">Informasi Produk</h2>
                        <form class="space-y-4" @submit.prevent="submit">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <!-- Name -->
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Nama Produk *</label>
                                    <input v-model="form.name" type="text" placeholder="Aqua 600ml"
                                        class="input-field" :class="{'border-red-400': form.errors.name}" />
                                    <p v-if="form.errors.name" class="text-xs text-red-500">{{ form.errors.name }}</p>
                                </div>
                                <!-- Barcode -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Barcode / QR *</label>
                                    <input v-model="form.barcode" type="text" placeholder="8991133100897"
                                        class="input-field font-mono" :class="{'border-red-400': form.errors.barcode}" />
                                    <p v-if="form.errors.barcode" class="text-xs text-red-500">{{ form.errors.barcode }}</p>
                                </div>
                                <!-- Barcode type -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Tipe Kode</label>
                                    <select v-model="form.barcode_type" class="input-field">
                                        <option value="barcode">Barcode (1D)</option>
                                        <option value="qr">QR Code (2D)</option>
                                    </select>
                                </div>
                                <!-- SKU -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">SKU (opsional)</label>
                                    <input v-model="form.sku" type="text" placeholder="AQU-600" class="input-field" />
                                </div>
                                <!-- Category -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Kategori</label>
                                    <select v-model="form.category_id" class="input-field">
                                        <option value="">-- Pilih Kategori --</option>
                                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                    </select>
                                </div>
                                <!-- Prices -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Harga Beli (Rp)</label>
                                    <input v-model.number="form.purchase_price" type="number" min="0" class="input-field"
                                        :class="{'border-red-400': form.errors.purchase_price}" />
                                    <p v-if="form.errors.purchase_price" class="text-xs text-red-500">{{ form.errors.purchase_price }}</p>
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Harga Jual (Rp) *</label>
                                    <input v-model.number="form.sell_price" type="number" min="0" class="input-field"
                                        :class="{'border-red-400': form.errors.sell_price}" />
                                    <p v-if="form.errors.sell_price" class="text-xs text-red-500">{{ form.errors.sell_price }}</p>
                                </div>
                                <!-- Stock -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Stok Awal</label>
                                    <input v-model.number="form.stock" type="number" min="0" class="input-field" />
                                </div>
                                <!-- Unit -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Satuan</label>
                                    <input v-model="form.unit" type="text" placeholder="pcs / kg / box" class="input-field" />
                                </div>
                                <!-- Low stock threshold -->
                                <div class="space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Batas Stok Menipis</label>
                                    <input v-model.number="form.low_stock_threshold" type="number" min="0" class="input-field" />
                                </div>
                                <!-- Image -->
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Foto Produk (opsional)</label>
                                    <input type="file" accept="image/jpeg,image/png,image/webp" class="input-file" @change="handleImage" />
                                    <p v-if="form.errors.image" class="text-xs text-red-500">{{ form.errors.image }}</p>
                                </div>
                            </div>

                            <!-- Active toggle -->
                            <label class="flex cursor-pointer items-center gap-2.5">
                                <input v-model="form.is_active" type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Produk Aktif</span>
                            </label>

                            <!-- Actions -->
                            <div class="flex gap-3 pt-2">
                                <button type="submit" :disabled="form.processing"
                                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-60">
                                    <LucideIcon
                                        v-if="form.processing"
                                        name="Loader2"
                                        class="h-4 w-4 animate-spin"
                                        aria-label="Loading"
                                    />
                                    {{ isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}
                                </button>
                                <a href="/produk"
                                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Barcode preview panel -->
                <div class="space-y-4">
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Preview Label</h3>
                        <div v-if="barcodePreview" class="flex flex-col items-center gap-3">
                            <p class="text-center text-sm font-medium text-gray-800 dark:text-gray-200 line-clamp-2">
                                {{ form.name || 'Nama Produk' }}
                            </p>
                            <BarcodeDisplay
                                :value="barcodePreview"
                                :type="form.barcode_type"
                                :label="form.name"
                                size="md"
                            />
                        </div>
                        <div v-else class="flex h-32 items-center justify-center rounded-lg border-2 border-dashed border-gray-200 dark:border-gray-600">
                            <p class="text-xs text-gray-400">Masukkan barcode untuk preview</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
@reference "../../../css/app.css";

.input-field {
    @apply block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm transition-colors placeholder:text-gray-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-500;
}
.input-file {
    @apply block w-full text-sm text-gray-600 dark:text-gray-400 file:mr-3 file:rounded-lg file:border file:border-gray-300 file:bg-gray-50 file:px-3 file:py-1.5 file:text-sm file:font-medium hover:file:bg-gray-100 dark:file:border-gray-600 dark:file:bg-gray-700 dark:file:text-gray-300;
}
</style>
