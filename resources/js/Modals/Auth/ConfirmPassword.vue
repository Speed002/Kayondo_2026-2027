<script setup>
import Modal from '@/Components/Modal.vue'
import { useForm, Head } from '@inertiajs/vue3'
import { useModal } from 'momentum-modal'
const { close } = useModal()
const form = useForm({
    password: null
})
</script>
<template>
    <Modal class="max-w-md rounded-2xl border border-slate-700/50 bg-light-blue p-10 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-white">Confirm password</h2>
        <form class="mt-6 space-y-6" v-on:submit.prevent="form.post(route('password.confirm'), { onSuccess: () => close() })">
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
                <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                    Continue
                </button>
            </div>
        </form>
    </Modal>
    <Head title="Confirm password" />
</template>
