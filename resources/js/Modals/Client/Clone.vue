<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import ModalShell from '@/Components/ModalShell.vue'
import { DocumentDuplicateIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ client: Object })

const form = useForm({ id: props.client.id, registration: '' })
const submit = () => form.post(route('client.clone.store'), { preserveScroll: true, onSuccess: () => form.reset() })
</script>

<template>
    <Head title="Add vehicle" />
    <ModalShell title="Add another vehicle" :subtitle="`New agreement for ${client.name}`" :icon="DocumentDuplicateIcon">
        <form id="clone-form" class="space-y-5" @submit.prevent="submit">
            <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-sm">
                <p class="text-gray-400">Copies the details of the current vehicle</p>
                <p class="mt-1 font-semibold text-white">{{ client.motor?.[0]?.type || 'Vehicle' }} · <span class="text-sky-300">{{ client.motor?.[0]?.registration || '—' }}</span></p>
                <p class="mt-2 text-xs text-gray-500">The loan and referee details are copied as well. You can edit anything afterwards on the new vehicle's page.</p>
            </div>
            <div>
                <label class="form-label" for="registration">New registration number</label>
                <input id="registration" v-model="form.registration" type="text" placeholder="e.g. UFF 044K" class="form-input" autofocus>
                <p v-if="form.errors.registration" class="form-error">{{ form.errors.registration }}</p>
            </div>
        </form>
        <template #actions>
            <button type="submit" form="clone-form" class="btn-primary" :disabled="form.processing || !form.registration">
                {{ form.processing ? 'Adding…' : 'Add vehicle' }}
            </button>
        </template>
    </ModalShell>
</template>
