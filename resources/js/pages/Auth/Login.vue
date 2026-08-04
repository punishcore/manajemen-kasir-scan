<script setup lang="ts">
import AuthLayout from '@/Components/templates/AuthLayout.vue';
import LoginForm from '@/Components/organisms/LoginForm.vue';

defineOptions({ layout: undefined });
</script>

<template>
    <AuthLayout title="Masuk ke akun Anda">
        <LoginForm />
    </AuthLayout>
</template>
