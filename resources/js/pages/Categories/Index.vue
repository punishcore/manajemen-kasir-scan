<script setup lang="ts">
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Components/templates/AppLayout.vue';
import Button from '@/Components/atoms/Button.vue';
import Input from '@/Components/atoms/Input.vue';
import Modal from '@/Components/atoms/Modal.vue';
import Alert from '@/Components/atoms/Alert.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

interface Category {
    id: number;
    name: string;
    description: string | null;
    products_count: number;
    created_at: string;
}

interface PaginatedCategories {
    data: Category[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

defineProps<{
    categories: PaginatedCategories;
}>();

// --- Create form ---
const createOpen = ref(false);
const createForm = useForm({
    name: '',
    description: '',
});

function submitCreate() {
    createForm.post('/kategori', {
        onSuccess: () => {
            createOpen.value = false;
            createForm.reset();
        },
    });
}

// --- Edit form ---
const editOpen = ref(false);
const editingCategory = ref<Category | null>(null);
const editForm = useForm({
    name: '',
    description: '',
});

function openEdit(category: Category) {
    editingCategory.value = category;
    editForm.name = category.name;
    editForm.description = category.description ?? '';
    editOpen.value = true;
}

function submitEdit() {
    if (!editingCategory.value) return;
    editForm.put(`/kategori/${editingCategory.value.id}`, {
        onSuccess: () => {
            editOpen.value = false;
            editingCategory.value = null;
        },
    });
}

// --- Delete ---
const deleteConfirmOpen = ref(false);
const deletingCategory = ref<Category | null>(null);
const deleteLoading = ref(false);

function openDeleteConfirm(category: Category) {
    deletingCategory.value = category;
    deleteConfirmOpen.value = true;
}

function confirmDelete() {
    if (!deletingCategory.value) return;
    deleteLoading.value = true;
    router.delete(`/kategori/${deletingCategory.value.id}`, {
        onFinish: () => {
            deleteLoading.value = false;
            deleteConfirmOpen.value = false;
            deletingCategory.value = null;
        },
    });
}

function formatDate(dateStr: string) {
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}
</script>

<template>
    <AppLayout title="Kategori Produk">
        <div class="space-y-5">

            <!-- Header -->
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Kategori Produk</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ categories.total }} kategori terdaftar
                    </p>
                </div>
                <Button variant="primary" icon-left="Plus" @click="createOpen = true">
                    Tambah Kategori
                </Button>
            </div>

            <!-- Categories grid / table -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200/60 dark:bg-gray-900 dark:ring-gray-800/60">
                <div v-if="categories.data.length === 0" class="flex flex-col items-center gap-3 py-16 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 dark:bg-gray-800">
                        <LucideIcon name="Tag" class="h-7 w-7 text-gray-400" aria-label="No categories" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Belum ada kategori</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Tambah kategori pertama Anda</p>
                    </div>
                    <Button variant="primary" size="sm" icon-left="Plus" @click="createOpen = true">
                        Tambah Kategori
                    </Button>
                </div>

                <table v-else class="min-w-full divide-y divide-gray-100 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50/80 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Nama Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Deskripsi</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Jumlah Produk</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Dibuat</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <tr
                            v-for="category in categories.data"
                            :key="category.id"
                            class="group transition-colors hover:bg-gray-50/50 dark:hover:bg-gray-800/30"
                        >
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-900/20">
                                        <LucideIcon name="Tag" class="h-4 w-4 text-violet-600 dark:text-violet-400" aria-label="Category" />
                                    </div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ category.name }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600 dark:text-gray-400">
                                <span v-if="!category.description" class="italic text-gray-300 dark:text-gray-600">—</span>
                                <span v-else>{{ category.description }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
                                    <LucideIcon name="Package" class="h-3 w-3" aria-label="Products count" />
                                    {{ category.products_count }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ formatDate(category.created_at) }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Button variant="ghost" size="xs" icon-left="Pencil" @click="openEdit(category)">
                                        Edit
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="xs"
                                        icon-left="Trash2"
                                        class="text-red-500 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/20"
                                        :disabled="category.products_count > 0"
                                        :title="category.products_count > 0 ? `Tidak bisa dihapus: masih ada ${category.products_count} produk` : 'Hapus kategori'"
                                        @click="openDeleteConfirm(category)"
                                    >
                                        Hapus
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div v-if="categories.last_page > 1" class="flex items-center justify-between border-t border-gray-100 px-5 py-3 dark:border-gray-800">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Halaman {{ categories.current_page }} dari {{ categories.last_page }}
                    </p>
                    <div class="flex gap-2">
                        <a v-if="categories.prev_page_url" :href="categories.prev_page_url">
                            <Button variant="outline" size="xs" icon-left="ChevronLeft">Sebelumnya</Button>
                        </a>
                        <a v-if="categories.next_page_url" :href="categories.next_page_url">
                            <Button variant="outline" size="xs" icon-right="ChevronRight">Berikutnya</Button>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <Modal v-model:open="createOpen" title="Tambah Kategori" description="Buat kategori baru untuk mengelompokkan produk">
            <form class="space-y-4" @submit.prevent="submitCreate">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <Input
                        v-model="createForm.name"
                        type="text"
                        placeholder="Contoh: Minuman, Makanan, Rokok..."
                        :error="!!createForm.errors.name"
                        autofocus
                    />
                    <p v-if="createForm.errors.name" class="mt-1.5 text-xs text-red-500">{{ createForm.errors.name }}</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Deskripsi <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea
                        v-model="createForm.description"
                        rows="2"
                        placeholder="Keterangan singkat tentang kategori ini"
                        class="block w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-gray-700 dark:bg-gray-800/50 dark:text-white"
                    />
                    <p v-if="createForm.errors.description" class="mt-1.5 text-xs text-red-500">{{ createForm.errors.description }}</p>
                </div>
            </form>
            <template #footer>
                <div class="flex justify-end gap-2">
                    <Button variant="ghost" @click="createOpen = false">Batal</Button>
                    <Button
                        variant="primary"
                        :loading="createForm.processing"
                        @click="submitCreate"
                    >
                        Tambah Kategori
                    </Button>
                </div>
            </template>
        </Modal>

        <!-- Edit Modal -->
        <Modal v-model:open="editOpen" title="Edit Kategori">
            <form class="space-y-4" @submit.prevent="submitEdit">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <Input
                        v-model="editForm.name"
                        type="text"
                        :error="!!editForm.errors.name"
                    />
                    <p v-if="editForm.errors.name" class="mt-1.5 text-xs text-red-500">{{ editForm.errors.name }}</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Deskripsi
                    </label>
                    <textarea
                        v-model="editForm.description"
                        rows="2"
                        class="block w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-gray-700 dark:bg-gray-800/50 dark:text-white"
                    />
                </div>
            </form>
            <template #footer>
                <div class="flex justify-end gap-2">
                    <Button variant="ghost" @click="editOpen = false">Batal</Button>
                    <Button
                        variant="primary"
                        :loading="editForm.processing"
                        @click="submitEdit"
                    >
                        Simpan
                    </Button>
                </div>
            </template>
        </Modal>

        <!-- Delete Confirm Modal -->
        <Modal v-model:open="deleteConfirmOpen" title="Hapus Kategori" size="sm">
            <div class="space-y-3">
                <div class="flex items-center gap-3 rounded-xl bg-red-50 p-3 dark:bg-red-900/20">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 dark:bg-red-900/40">
                        <LucideIcon name="Trash2" class="h-5 w-5 text-red-600 dark:text-red-400" aria-label="Delete" />
                    </div>
                    <div>
                        <p class="font-semibold text-red-800 dark:text-red-300">{{ deletingCategory?.name }}</p>
                        <p class="text-xs text-red-600/80 dark:text-red-400/80">Aksi ini tidak dapat dibatalkan</p>
                    </div>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Yakin ingin menghapus kategori ini? Produk yang sudah ditautkan ke kategori ini tidak akan ikut terhapus.
                </p>
            </div>
            <template #footer>
                <div class="flex justify-end gap-2">
                    <Button variant="ghost" @click="deleteConfirmOpen = false">Batal</Button>
                    <Button variant="danger" :loading="deleteLoading" @click="confirmDelete">
                        Hapus Kategori
                    </Button>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>
