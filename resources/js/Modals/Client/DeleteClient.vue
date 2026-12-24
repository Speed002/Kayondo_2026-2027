<script setup>
import { Head, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import ModalShell from '@/Components/ModalShell.vue'
import { TrashIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ client: Object })
const busy = ref(false)
const destroy = () => router.delete(route('delete.client', props.client.id), { onStart: () => (busy.value = true), onFinish: () => (busy.value = false) })
</script>

<template>
    <Head title="Delete client" />
    <ModalShell title="Delete client" subtitle="This cannot be undone." :icon="TrashIcon" tone="rose">
        <div class="rounded-xl border border-rose-500/25 bg-rose-500/10 p-4 text-sm">
            <p class="font-semibold text-white">{{ client.name }}</p>
            <p class="mt-1 text-rose-200/80">Every vehicle, loan, referee, uploaded file and the photo for this client will be removed.</p>
        </div>
        <template #actions>
            <button type="button" class="btn-danger" :disabled="busy" @click="destroy">
                <TrashIcon class="h-4 w-4" />{{ busy ? 'Deleting…' : 'Delete client' }}
            </button>
        </template>
    </ModalShell>
</template>
