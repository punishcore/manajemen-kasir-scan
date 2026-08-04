<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import LucideIcon from '@/Components/atoms/LucideIcon.vue';

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <!-- Username field -->
        <div class="space-y-1.5">
            <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Username
            </label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400 dark:text-gray-500">
                    <LucideIcon name="User" class="h-4 w-4" aria-label="Username icon" />
                </span>
                <input
                    id="username"
                    v-model="form.username"
                    type="text"
                    autocomplete="username"
                    placeholder="Masukkan username"
                    :class="[
                        'block w-full rounded-xl border py-2.5 pl-9 pr-3 text-sm transition-colors',
                        'placeholder:text-gray-400 dark:placeholder:text-gray-600',
                        'focus:outline-none focus:ring-2 focus:ring-offset-0',
                        'bg-white dark:bg-gray-800/60 text-gray-900 dark:text-white',
                        form.errors.username
                            ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20 dark:border-red-600'
                            : 'border-gray-200 focus:border-violet-500 focus:ring-violet-500/20 dark:border-gray-700 dark:focus:border-violet-500',
                    ]"
                />
            </div>
            <p v-if="form.errors.username" class="flex items-center gap-1.5 text-xs text-red-500">
                <LucideIcon name="AlertCircle" class="h-3.5 w-3.5" aria-label="Error" />
                {{ form.errors.username }}
            </p>
        </div>

        <!-- Password field -->
        <div class="space-y-1.5">
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Password
            </label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400 dark:text-gray-500">
                    <LucideIcon name="Lock" class="h-4 w-4" aria-label="Password icon" />
                </span>
                <input
                    id="password"
                    v-model="form.password"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    :class="[
                        'block w-full rounded-xl border py-2.5 pl-9 pr-10 text-sm transition-colors',
                        'placeholder:text-gray-400 dark:placeholder:text-gray-600',
                        'focus:outline-none focus:ring-2 focus:ring-offset-0',
                        'bg-white dark:bg-gray-800/60 text-gray-900 dark:text-white',
                        form.errors.password
                            ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20 dark:border-red-600'
                            : 'border-gray-200 focus:border-violet-500 focus:ring-violet-500/20 dark:border-gray-700 dark:focus:border-violet-500',
                    ]"
                />
                <button
                    type="button"
                    class="absolute inset-y-0 right-3 flex items-center text-gray-400 transition-colors hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300"
                    @click="showPassword = !showPassword"
                >
                    <LucideIcon :name="showPassword ? 'EyeOff' : 'Eye'" class="h-4 w-4" aria-label="Toggle password visibility" />
                </button>
            </div>
            <p v-if="form.errors.password" class="flex items-center gap-1.5 text-xs text-red-500">
                <LucideIcon name="AlertCircle" class="h-3.5 w-3.5" aria-label="Error" />
                {{ form.errors.password }}
            </p>
        </div>

        <!-- Remember me -->
        <div class="flex items-center justify-between">
            <label class="flex cursor-pointer items-center gap-2.5">
                <div class="relative">
                    <input
                        v-model="form.remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-violet-600 focus:ring-violet-500 dark:border-gray-600 dark:bg-gray-700 dark:focus:ring-violet-500"
                    />
                </div>
                <span class="select-none text-sm text-gray-600 dark:text-gray-400">Ingat saya</span>
            </label>
        </div>

        <!-- Submit button -->
        <button
            type="submit"
            :disabled="form.processing"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:from-violet-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 dark:focus:ring-offset-gray-900"
        >
            <LucideIcon
                v-if="form.processing"
                name="Loader2"
                class="h-4 w-4 animate-spin"
                aria-label="Loading"
            />
            <LucideIcon v-else name="LogIn" class="h-4 w-4" aria-label="Login" />
            {{ form.processing ? 'Memproses...' : 'Masuk' }}
        </button>

        <!-- Dev hint -->
        <div class="rounded-xl border border-gray-100 bg-gray-50 px-3 py-2.5 dark:border-gray-800 dark:bg-gray-800/40">
            <p class="text-center text-xs text-gray-400 dark:text-gray-600">
                <span class="font-medium">Dev:</span>
                admin / admin123 · kasir1 / kasir123
            </p>
        </div>
    </form>
</template>
