<script setup>
import Modal from '@/Components/Modal.vue'
import { useForm, Head } from '@inertiajs/vue3'
import { useModal } from 'momentum-modal'
const { close } = useModal()
const form = useForm({})
</script>
<template>
    <Modal class="max-w-md rounded-2xl border border-slate-700/50 bg-light-blue p-10 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-white">Verify your email</h2>
        <form class="mt-6 space-y-6" v-on:submit.prevent="form.post(route('verification.send'), { onSuccess: () => close() })">
            <p class="text-sm">You'll need to verify your email before accessing that.</p>
            <div>
                <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                    Resend email
                </button>
            </div>
        </form>
    </Modal>
    <Head title="Verify your email" />
</template>
