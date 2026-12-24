<script setup>
import Modal from '@/Components/Modal.vue'
import { useForm, Head } from '@inertiajs/vue3'
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
})
</script>
<template>
    <Modal class="max-w-md rounded-2xl border border-slate-700/50 bg-light-blue p-10 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-white">Create an account</h2>
        <form class="mt-6 space-y-6" v-on:submit.prevent="form.post(`/register`)">
            <div>
                <label for="name" class="text-sm font-medium text-gray-300">Name</label>
                <div class="mt-2">
                    <input type="text" id="name" class="form-input" v-model="form.name">
                    <div v-if="form.errors.name" class="text-sm text-rose-400 mt-2">
                        {{ form.errors.name }}
                    </div>
                </div>
            </div>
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
                    <div v-if="form.errors.name" class="text-sm text-rose-400 mt-2">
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
                    Create account
                </button>
            </div>
        </form>
    </Modal>
    <Head title="Create an account" />
</template>
