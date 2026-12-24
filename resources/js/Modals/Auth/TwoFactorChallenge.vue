<script setup>
import Modal from '@/Components/Modal.vue'
import { useForm, Head } from '@inertiajs/vue3'
const form = useForm({
    code: null
})
</script>
<template>
    <Modal class="max-w-md rounded-2xl border border-slate-700/50 bg-light-blue p-10 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-white">Two factor authentication</h2>
        <form class="mt-6 space-y-6" v-on:submit.prevent="form.post('/two-factor-challenge')">
            <div>
                <label for="code" class="text-sm font-medium text-gray-300">Code</label>
                <div class="mt-2">
                    <input type="password" id="code" class="form-input" v-model="form.code">
                    <div v-if="form.errors.code" class="text-sm text-rose-400 mt-2">
                        {{ form.errors.code }}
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
    <Head title="Two factor challenge" />
</template>
