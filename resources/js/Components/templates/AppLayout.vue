<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import type { SharedProps } from '@/types/global.d';
import ThemeToggle from '@/Components/atoms/ThemeToggle.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

defineProps<{ title?: string }>();

const page = usePage<SharedProps>();
const auth = computed(() => page.props.auth);
const flash = computed(() => page.props.flash);
const isAdmin = computed(() => auth.value?.user?.role === 'admin');
const sidebarOpen = ref(false);
const userMenuOpen = ref(false);

const navItems = [
    { label: 'Dashboard', href: '/dashboard', adminOnly: false, iconName: 'LayoutDashboard', description: 'Ringkasan bisnis' },
    { label: 'Kasir', href: '/kasir', adminOnly: false, iconName: 'ShoppingBag', description: 'Point of Sale' },
    { label: 'Produk', href: '/produk', adminOnly: true, iconName: 'Package', description: 'Kelola produk' },
    { label: 'Kategori', href: '/kategori', adminOnly: true, iconName: 'Tag', description: 'Kelola kategori' },
    { label: 'Transaksi', href: '/transaksi', adminOnly: false, iconName: 'Receipt', description: 'Riwayat transaksi' },
    { label: 'Stok', href: '/stok', adminOnly: true, iconName: 'Boxes', description: 'Manajemen stok' },
    { label: 'Laporan', href: '/laporan', adminOnly: true, iconName: 'BarChart3', description: 'Laporan penjualan' },
    { label: 'Pengguna', href: '/pengguna', adminOnly: true, iconName: 'Users', description: 'Kelola pengguna' },
];

const visibleNav = computed(() =>
    navItems.filter((item) => !item.adminOnly || isAdmin.value),
);

const currentPath = computed(() => page.url);
const isActive = (href: string) => currentPath.value === href || currentPath.value.startsWith(href + '/');

const userInitial = computed(() =>
    auth.value?.user?.name?.charAt(0)?.toUpperCase() ?? '?'
);

const currentPageTitle = computed(() => {
    const item = navItems.find(n => isActive(n.href));
    return item?.label ?? 'Dashboard';
});

// Close user menu when clicking outside
function handleOutsideClick() {
    userMenuOpen.value = false;
}
</script>

<template>
    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-950">
        <!-- Mobile overlay -->
        <Transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="sidebarOpen"
                class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm md:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Sidebar -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-30 flex w-64 flex-col',
                'bg-white dark:bg-gray-900',
                'border-r border-gray-100 dark:border-gray-800/80',
                'shadow-xl shadow-gray-200/50 dark:shadow-none',
                'transition-transform duration-300 ease-in-out',
                'md:relative md:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <!-- Branding -->
            <div class="flex h-16 items-center gap-3 border-b border-gray-100 dark:border-gray-800/80 px-5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 via-purple-600 to-indigo-700 text-white shadow-md shadow-violet-200/50 dark:shadow-violet-900/30">
                    <LucideIcon name="ShoppingCart" class="h-4.5 w-4.5" aria-label="Logo" />
                </div>
                <div>
                    <span class="text-[15px] font-bold tracking-tight text-gray-900 dark:text-white">Kasirku</span>
                    <p class="text-[9px] font-semibold uppercase tracking-[0.15em] text-violet-400 dark:text-violet-500">POS System</p>
                </div>
                <!-- Close button (mobile) -->
                <button
                    type="button"
                    class="ml-auto flex h-7 w-7 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors md:hidden"
                    @click="sidebarOpen = false"
                >
                    <LucideIcon name="X" class="h-4 w-4" aria-label="Close sidebar" />
                </button>
            </div>

            <!-- Nav -->
            <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400/70 dark:text-gray-600">Navigasi</p>

                <Link
                    v-for="item in visibleNav"
                    :key="item.href"
                    :href="item.href"
                    :class="[
                        'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150',
                        isActive(item.href)
                            ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-200/50 dark:shadow-violet-900/30'
                            : 'text-gray-600 hover:bg-gray-100/80 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800/80 dark:hover:text-white',
                    ]"
                    @click="sidebarOpen = false"
                >
                    <!-- Active left indicator -->
                    <span
                        v-if="isActive(item.href)"
                        class="absolute -left-3 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-white/30"
                    />
                    <span
                        :class="[
                            'flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition-all duration-150',
                            isActive(item.href)
                                ? 'bg-white/20 text-white'
                                : 'bg-gray-100 text-gray-500 group-hover:bg-violet-50 group-hover:text-violet-600 dark:bg-gray-800 dark:text-gray-400 dark:group-hover:bg-violet-900/30 dark:group-hover:text-violet-400',
                        ]"
                    >
                        <LucideIcon :name="item.iconName" class="h-3.5 w-3.5" :aria-label="item.label" />
                    </span>
                    <span class="flex-1 leading-none">{{ item.label }}</span>
                    <span
                        v-if="isActive(item.href)"
                        class="flex h-1.5 w-1.5 rounded-full bg-white/70"
                    />
                </Link>
            </nav>

            <!-- Bottom divider -->
            <div class="mx-4 h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent dark:via-gray-800" />

            <!-- User section -->
            <div class="p-3">
                <div class="relative">
                    <button
                        type="button"
                        class="flex w-full items-center gap-3 rounded-xl bg-gray-50 p-3 text-left transition-colors hover:bg-gray-100/80 dark:bg-gray-800/50 dark:hover:bg-gray-800"
                        @click="userMenuOpen = !userMenuOpen"
                    >
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-400 via-purple-500 to-indigo-600 text-sm font-bold text-white shadow-sm">
                            {{ userInitial }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-900 dark:text-white leading-tight">{{ auth?.user?.name }}</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 ring-1 ring-emerald-300/50" />
                                <p class="text-[11px] capitalize text-gray-500 dark:text-gray-400">{{ auth?.user?.role }}</p>
                            </div>
                        </div>
                        <LucideIcon
                            name="ChevronUp"
                            :class="['h-4 w-4 text-gray-400 transition-transform duration-200', userMenuOpen ? 'rotate-180' : '']"
                            aria-label="Toggle user menu"
                        />
                    </button>

                    <!-- User dropdown -->
                    <Transition
                        enter-active-class="transition-all duration-150 ease-out"
                        enter-from-class="opacity-0 scale-95 translate-y-1"
                        enter-to-class="opacity-100 scale-100 translate-y-0"
                        leave-active-class="transition-all duration-100 ease-in"
                        leave-from-class="opacity-100 scale-100 translate-y-0"
                        leave-to-class="opacity-0 scale-95 translate-y-1"
                    >
                        <div
                            v-if="userMenuOpen"
                            class="absolute bottom-full left-0 right-0 mb-1 overflow-hidden rounded-xl bg-white shadow-xl ring-1 ring-gray-200/80 dark:bg-gray-800 dark:ring-gray-700/80"
                        >
                            <div class="p-2">
                                <Link
                                    href="/profile"
                                    class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700/50 transition-colors"
                                    @click="userMenuOpen = false; sidebarOpen = false"
                                >
                                    <LucideIcon name="User" class="h-4 w-4 text-gray-400" aria-label="Profile" />
                                    Profil Saya
                                </Link>
                                <Link
                                    href="/settings"
                                    class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700/50 transition-colors"
                                    @click="userMenuOpen = false; sidebarOpen = false"
                                >
                                    <LucideIcon name="Settings" class="h-4 w-4 text-gray-400" aria-label="Settings" />
                                    Pengaturan
                                </Link>
                                <div class="my-1 h-px bg-gray-100 dark:bg-gray-700" />
                                <Link
                                    href="/logout"
                                    method="post"
                                    as="button"
                                    class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20 transition-colors"
                                    @click="userMenuOpen = false"
                                >
                                    <LucideIcon name="LogOut" class="h-4 w-4" aria-label="Logout" />
                                    Keluar
                                </Link>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </aside>

        <!-- Click outside to close user menu -->
        <div
            v-if="userMenuOpen"
            class="fixed inset-0 z-10"
            @click="handleOutsideClick"
        />

        <!-- Main content -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Top bar -->
            <header class="sticky top-0 z-10 flex h-16 items-center gap-3 border-b border-gray-100 bg-white/95 px-4 backdrop-blur-md dark:border-gray-800/80 dark:bg-gray-900/95 md:px-6">
                <!-- Hamburger (mobile) -->
                <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors md:hidden"
                    @click="sidebarOpen = true"
                >
                    <LucideIcon name="Menu" class="h-5 w-5" aria-label="Open sidebar" />
                </button>

                <!-- Breadcrumb / Title -->
                <div class="flex-1">
                    <div class="flex items-center gap-2 text-xs text-gray-400 dark:text-gray-500">
                        <LucideIcon name="Home" class="h-3 w-3" aria-label="Home" />
                        <span>/</span>
                        <span class="font-medium text-gray-600 dark:text-gray-300">{{ currentPageTitle }}</span>
                        <span v-if="title && title !== currentPageTitle">/</span>
                        <span v-if="title && title !== currentPageTitle" class="font-semibold text-gray-900 dark:text-white">{{ title }}</span>
                    </div>
                    <h1 class="text-base font-semibold leading-tight text-gray-900 dark:text-white">
                        {{ title ?? currentPageTitle }}
                    </h1>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-1.5">
                    <!-- Search button -->
                    <button
                        type="button"
                        class="flex h-9 w-9 items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors"
                        title="Cari"
                    >
                        <LucideIcon name="Search" class="h-4.5 w-4.5" aria-label="Search" />
                    </button>

                    <!-- Notification bell -->
                    <button
                        type="button"
                        class="relative flex h-9 w-9 items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors"
                        title="Notifikasi"
                    >
                        <LucideIcon name="Bell" class="h-4.5 w-4.5" aria-label="Notifications" />
                        <!-- Notification dot -->
                        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-900" />
                    </button>

                    <ThemeToggle />

                    <!-- Separator -->
                    <div class="mx-1 h-5 w-px bg-gray-200 dark:bg-gray-700" />

                    <!-- User avatar (compact) -->
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-400 via-purple-500 to-indigo-600 text-sm font-bold text-white shadow-sm">
                        {{ userInitial }}
                    </div>
                </div>
            </header>

            <!-- Flash messages -->
            <Transition
                enter-active-class="transition-all duration-300"
                enter-from-class="opacity-0 -translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition-all duration-200"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-2"
            >
                <div v-if="flash?.success" class="px-4 pt-4 md:px-6">
                    <div class="flex items-center gap-3 rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-sm text-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-300 dark:border-emerald-800/50">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 dark:bg-emerald-900/50">
                            <LucideIcon name="CheckCircle2" class="h-4 w-4 text-emerald-600 dark:text-emerald-400" aria-label="Success" />
                        </div>
                        <p class="flex-1 font-medium">{{ flash.success }}</p>
                    </div>
                </div>
            </Transition>
            <Transition
                enter-active-class="transition-all duration-300"
                enter-from-class="opacity-0 -translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition-all duration-200"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-2"
            >
                <div v-if="flash?.error" class="px-4 pt-4 md:px-6">
                    <div class="flex items-center gap-3 rounded-xl bg-red-50 border border-red-100 px-4 py-3 text-sm text-red-800 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800/50">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/50">
                            <LucideIcon name="XCircle" class="h-4 w-4 text-red-600 dark:text-red-400" aria-label="Error" />
                        </div>
                        <p class="flex-1 font-medium">{{ flash.error }}</p>
                    </div>
                </div>
            </Transition>

            <main class="flex-1 overflow-auto p-4 md:p-6">
                <slot />
            </main>
        </div>
    </div>
</template>
