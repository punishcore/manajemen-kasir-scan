<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import type { SharedProps } from '@/types/global.d';
import ThemeToggle from '@/Components/atoms/ThemeToggle.vue';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

const page = usePage<SharedProps>();
const auth = computed(() => page.props.auth);
const currentTime = ref(new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }));

// Update time every minute
setInterval(() => {
    currentTime.value = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}, 60000);

const currentDate = new Date().toLocaleDateString('id-ID', {
    weekday: 'short',
    day: 'numeric',
    month: 'short',
    year: 'numeric',
});
</script>

<template>
    <div class="flex h-screen flex-col overflow-hidden bg-gray-50 dark:bg-gray-950">
        <!-- Top header bar -->
        <header class="flex h-13 shrink-0 items-center gap-3 border-b border-white/10 bg-gradient-to-r from-violet-700 via-purple-700 to-indigo-800 px-4 shadow-md">
            <!-- Logo -->
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/15 backdrop-blur-sm ring-1 ring-white/20">
                    <LucideIcon name="ShoppingCart" class="h-4 w-4 text-white" aria-label="Kasirku" />
                </div>
                <div class="hidden sm:block">
                    <p class="text-sm font-bold leading-tight text-white">Kasirku</p>
                    <p class="text-[9px] font-medium uppercase tracking-widest text-violet-200/70">Point of Sale</p>
                </div>
            </div>

            <div class="mx-2 h-5 w-px bg-white/20" />

            <!-- Status indicator -->
            <div class="flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse ring-2 ring-emerald-400/30" />
                <span class="text-xs font-medium text-violet-100/80">Online</span>
            </div>

            <!-- Spacer -->
            <div class="flex-1" />

            <!-- Date & time -->
            <div class="hidden items-center gap-1.5 sm:flex">
                <LucideIcon name="Clock" class="h-3.5 w-3.5 text-violet-300/70" aria-label="Clock" />
                <span class="text-xs font-mono font-medium text-violet-100/90">{{ currentTime }}</span>
                <span class="text-violet-300/40">·</span>
                <span class="text-xs text-violet-200/70">{{ currentDate }}</span>
            </div>

            <div class="mx-2 h-5 w-px bg-white/20" />

            <!-- Cashier name -->
            <div class="flex items-center gap-2">
                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/15 text-xs font-bold text-white ring-1 ring-white/20">
                    {{ auth?.user?.name?.charAt(0)?.toUpperCase() ?? '?' }}
                </div>
                <span class="hidden text-xs font-medium text-violet-100/90 sm:block">{{ auth?.user?.name }}</span>
            </div>

            <div class="flex items-center gap-1">
                <!-- Admin link (admin only) -->
                <Link
                    v-if="auth?.user?.role === 'admin'"
                    href="/dashboard"
                    class="flex h-7 items-center gap-1.5 rounded-lg px-2.5 text-xs font-medium text-violet-200/80 hover:bg-white/10 hover:text-white transition-colors"
                >
                    <LucideIcon name="LayoutDashboard" class="h-3.5 w-3.5" aria-label="Dashboard" />
                    <span class="hidden sm:inline">Dashboard</span>
                </Link>

                <ThemeToggle class="text-white/70 hover:text-white" />

                <!-- Logout -->
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="flex h-7 items-center gap-1.5 rounded-lg px-2.5 text-xs font-medium text-violet-200/80 hover:bg-white/10 hover:text-white transition-colors"
                >
                    <LucideIcon name="LogOut" class="h-3.5 w-3.5" aria-label="Logout" />
                    <span class="hidden sm:inline">Keluar</span>
                </Link>
            </div>
        </header>

        <!-- Main content area -->
        <main class="relative flex flex-1 overflow-hidden">
            <slot />
        </main>
    </div>
</template>
