<script setup>
import Modal from '@/Components/Modal.vue'
import { useForm, Head, Link } from '@inertiajs/vue3'
const props = defineProps({
    email: String,
    token: String,
})
const form = useForm({
    email: props.email,
    password: '',
    password_confirmation: '',
    token: props.token
})
</script>
<template>
    <Modal class="max-w-md rounded-2xl border border-slate-700/50 bg-light-blue p-10 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-white">Reset your password</h2>
        <form class="mt-6 space-y-6" v-on:submit.prevent="form.post(route('password.update'))">
            <div>
                <label for="email" class="text-sm font-medium text-gray-300">Email</label>
                <div class="mt-2">
                    <input type="text" id="email" class="form-input" disabled readonly v-bind:value="form.email">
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
            <div>
                <label for="password_confirmation" class="text-sm font-medium text-gray-300">Confirm password</label>
                <div class="mt-2">
                    <input type="password" id="password_confirmation" class="form-input" v-model="form.password_confirmation">
                    <div v-if="form.errors.password_confirmation" class="text-sm text-rose-400 mt-2">
                        {{ form.errors.password_confirmation }}
                    </div>
                </div>
            </div>
            <div>
                <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                    Continue
                </button>
            </div>
        </form>
    </Modal>
    <Head title="Reset password" />
</template>
