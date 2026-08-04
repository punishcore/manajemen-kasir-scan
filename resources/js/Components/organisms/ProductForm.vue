<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import FormField from '../molecules/FormField.vue';
import Button from '../atoms/Button.vue';
import type { Product } from '@/types/product';

interface Category {
    id: number;
    name: string;
}

const props = defineProps<{
    product?: Product;
    categories: Category[];
    generatedBarcode?: string;
}>();

const isEdit = !!props.product;

const form = useForm({
    name: props.product?.name ?? '',
    sku: props.product?.sku ?? '',
    barcode: props.product?.barcode ?? props.generatedBarcode ?? '',
    barcode_type: props.product?.barcode_type ?? 'barcode',
    category_id: props.product?.category_id ?? '',
    purchase_price: props.product?.purchase_price ?? 0,
    sell_price: props.product?.sell_price ?? 0,
    stock: props.product?.stock ?? 0,
    unit: props.product?.unit ?? 'pcs',
    low_stock_threshold: props.product?.low_stock_threshold ?? 5,
    is_active: props.product?.is_active ?? true,
    image: null as File | null,
});

function submit() {
    if (isEdit && props.product) {
        form.post(`/produk/${props.product.id}`, {
            headers: { 'X-HTTP-Method-Override': 'PUT' },
        });
    } else {
        form.post('/produk');
    }
}

function handleImage(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0] ?? null;
    form.image = file;
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-5 sm:grid-cols-2">
            <FormField
                v-model="form.name"
                label="Nama Produk"
                :error="form.errors.name"
                placeholder="Contoh: Aqua 600ml"
            />
            <FormField
                v-model="form.sku"
                label="SKU (opsional)"
                :error="form.errors.sku"
                placeholder="Kode internal toko"
            />
            <FormField
                v-model="form.barcode"
                label="Barcode / QR"
                :error="form.errors.barcode"
                placeholder="Scan atau ketik kode"
            />
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Tipe Kode</label>
                <select
                    v-model="form.barcode_type"
                    class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="barcode">Barcode</option>
                    <option value="qr">QR Code</option>
                </select>
                <p v-if="form.errors.barcode_type" class="text-xs text-red-600">
                    {{ form.errors.barcode_type }}
                </p>
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select
                    v-model="form.category_id"
                    class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">-- Pilih Kategori --</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
                <p v-if="form.errors.category_id" class="text-xs text-red-600">
                    {{ form.errors.category_id }}
                </p>
            </div>
            <FormField
                v-model="form.unit"
                label="Satuan"
                :error="form.errors.unit"
                placeholder="pcs / kg / box"
            />
            <FormField
                v-model="form.purchase_price"
                label="Harga Beli (Rp)"
                type="number"
                min="0"
                :error="form.errors.purchase_price"
            />
            <FormField
                v-model="form.sell_price"
                label="Harga Jual (Rp)"
                type="number"
                min="0"
                :error="form.errors.sell_price"
            />
            <FormField
                v-model="form.stock"
                label="Stok Awal"
                type="number"
                min="0"
                :error="form.errors.stock"
            />
            <FormField
                v-model="form.low_stock_threshold"
                label="Batas Stok Menipis"
                type="number"
                min="0"
                :error="form.errors.low_stock_threshold"
            />
        </div>

        <!-- Image upload -->
        <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">Foto Produk (opsional)</label>
            <input
                type="file"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border file:border-gray-300 file:bg-gray-50 file:px-3 file:py-1 file:text-sm hover:file:bg-gray-100"
                @change="handleImage"
            />
            <p v-if="form.errors.image" class="text-xs text-red-600">{{ form.errors.image }}</p>
        </div>

        <!-- Active toggle -->
        <label class="flex items-center gap-2 cursor-pointer">
            <input
                v-model="form.is_active"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
            />
            <span class="text-sm font-medium text-gray-700">Produk Aktif</span>
        </label>

        <div class="flex gap-3 pt-2">
            <Button type="submit" :loading="form.processing">
                {{ isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </Button>
            <a href="/produk" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Batal
            </a>
        </div>
    </form>
</template>
