<script setup>
import Modal from '@/Components/Modal.vue'
import { useForm, Head, Link } from '@inertiajs/vue3'
const form = useForm({
    email: '',
    password: '',
    remember: false,
})
</script>
<template>
    <Modal class="max-w-md rounded-2xl border border-slate-700/50 bg-light-blue p-10 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-white">Sign in</h2>
        <form class="mt-6 space-y-6" v-on:submit.prevent="form.post(`/login`)">
            <div>
                <label for="email" class="text-sm font-medium text-gray-300">Email</label>
                <div class="mt-2">
                    <input type="text" id="email" class="form-input" v-model="form.email">
                    <div v-if="form.errors.email" class="text-sm text-rose-400 mt-2">
                        {{ form.errors.email }}
                    </div>
                </div>
            </div>
            <div>
                <label for="password" class="text-sm font-medium text-gray-300">Password</label>
                <div class="mt-2">
                    <input type="password" id="password" class="form-input" v-model="form.password">
                    <div v-if="form.errors.password" class="text-sm text-rose-400 mt-2">
                        {{ form.errors.password }}
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input type="checkbox" id="remember" class="h-4 w-4 text-sky-400 focus:ring-sky-500" v-model="form.remember">
                    <label for="remember" class="ml-2 block text-sm text-gray-300">Remember me</label>
                </div>
                <div v-if="$page.props.features['reset-passwords']">
                    <Link :href="route('auth.recover')" class="text-sm text-sky-400 font-semibold">Forgot password</Link>
                </div>
            </div>
            <div>
                <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                    Sign in
                </button>
            </div>
        </form>
    </Modal>
    <Head title="Sign in" />
</template>
