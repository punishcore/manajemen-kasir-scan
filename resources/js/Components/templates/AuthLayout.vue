<script setup lang="ts">
import ThemeToggle from '@/Components/atoms/ThemeToggle.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

defineProps<{ title?: string }>();

const features = [
    { icon: 'Zap', text: 'Transaksi super cepat dengan scan barcode' },
    { icon: 'Shield', text: 'Data aman & terenkripsi' },
    { icon: 'BarChart3', text: 'Laporan real-time & analitik bisnis' },
    { icon: 'Smartphone', text: 'Responsif di semua perangkat' },
];
</script>

<template>
    <div class="relative min-h-screen overflow-hidden bg-slate-50 dark:bg-gray-950">
        <!-- Theme toggle top-right -->
        <div class="absolute right-4 top-4 z-30">
            <ThemeToggle />
        </div>

        <div class="grid min-h-screen w-full lg:grid-cols-[1fr_1fr]">
            <!-- Left: Branding panel -->
            <section class="relative hidden min-h-screen overflow-hidden lg:flex">
                <!-- Gradient background -->
                <div class="absolute inset-0 bg-gradient-to-br from-violet-900 via-purple-900 to-indigo-950" />

                <!-- Decorative elements -->
                <div class="absolute inset-0 overflow-hidden">
                    <!-- Large circle top-right -->
                    <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-violet-500/20 blur-3xl" />
                    <!-- Medium circle bottom-left -->
                    <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-indigo-500/20 blur-3xl" />
                    <!-- Small accent -->
                    <div class="absolute left-1/2 top-1/3 h-48 w-48 -translate-x-1/2 rounded-full bg-purple-400/10 blur-2xl" />

                    <!-- Grid pattern overlay -->
                    <div class="absolute inset-0 opacity-[0.03]"
                        style="background-image: linear-gradient(rgba(255,255,255,0.8) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.8) 1px, transparent 1px); background-size: 40px 40px;"
                    />
                </div>

                <!-- Content -->
                <div class="relative z-20 flex h-full flex-col justify-between px-10 py-12 xl:px-16 xl:py-16">
                    <!-- Top: Logo -->
                    <div>
                        <div class="inline-flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 backdrop-blur-sm ring-1 ring-white/20">
                                <LucideIcon name="ShoppingCart" class="h-5 w-5 text-white" aria-label="Kasirku logo" />
                            </div>
                            <span class="text-xl font-bold tracking-tight text-white">Kasirku</span>
                        </div>
                    </div>

                    <!-- Middle: Hero text -->
                    <div class="max-w-lg space-y-6">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium uppercase tracking-widest text-violet-200/90 ring-1 ring-white/10">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse" />
                            Sistem POS Modern
                        </div>

                        <h1 class="text-4xl font-bold leading-[1.15] tracking-tight text-white xl:text-5xl">
                            Kelola bisnis Anda
                            <span class="bg-gradient-to-r from-violet-300 to-cyan-300 bg-clip-text text-transparent">
                                lebih cerdas
                            </span>
                        </h1>
                        <p class="text-base leading-relaxed text-slate-300/90">
                            Platform kasir digital yang memudahkan pengelolaan penjualan, stok, dan laporan bisnis dalam satu genggaman.
                        </p>

                        <!-- Feature list -->
                        <ul class="mt-8 space-y-3">
                            <li
                                v-for="feature in features"
                                :key="feature.text"
                                class="flex items-center gap-3 text-sm text-slate-300/90"
                            >
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 ring-1 ring-white/10">
                                    <LucideIcon :name="feature.icon" class="h-3.5 w-3.5 text-violet-300" :aria-label="feature.text" />
                                </span>
                                {{ feature.text }}
                            </li>
                        </ul>
                    </div>

                    <!-- Bottom: Tagline -->
                    <div>
                        <p class="text-xs text-slate-400/70">
                            © 2026 Kasirku. Semua hak dilindungi.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Right: Login form -->
            <section class="relative flex min-h-screen items-center justify-center bg-white px-6 py-10 dark:bg-gray-900 lg:px-12">
                <!-- Mobile: small logo at top -->
                <div class="absolute left-5 top-5 flex items-center gap-2 lg:hidden">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500 to-indigo-700">
                        <LucideIcon name="ShoppingCart" class="h-4 w-4 text-white" aria-label="Kasirku logo" />
                    </div>
                    <span class="text-base font-bold text-gray-900 dark:text-white">Kasirku</span>
                </div>

                <div class="w-full max-w-[400px]">
                    <!-- Header -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ title ?? 'Selamat datang' }}
                        </h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Masukkan kredensial Anda untuk melanjutkan.
                        </p>
                    </div>

                    <slot />

                    <!-- Footer -->
                    <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-600">
                        Butuh bantuan?
                        <a href="#" class="text-violet-600 hover:text-violet-700 dark:text-violet-400 dark:hover:text-violet-300">Hubungi support</a>
                    </p>
                </div>
            </section>
        </div>
    </div>
</template>
