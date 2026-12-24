<script setup>
import { Head, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import ModalShell from '@/Components/ModalShell.vue'
import { ArchiveBoxXMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ motor: Object })
const busy = ref(false)
const destroy = () => router.delete(route('delete.cloned.document', props.motor.id), { onStart: () => (busy.value = true), onFinish: () => (busy.value = false) })
</script>

<template>
    <Head title="Archive vehicle" />
    <ModalShell title="Remove this vehicle" subtitle="Its loan and referee records are removed too." :icon="ArchiveBoxXMarkIcon" tone="rose">
        <div class="rounded-xl border border-rose-500/25 bg-rose-500/10 p-4 text-sm">
            <p class="font-semibold text-white">{{ motor.type }} · {{ motor.make }}</p>
            <p class="mt-1 text-rose-200/80">Registration {{ motor.registration }}</p>
        </div>
        <template #actions>
            <button type="button" class="btn-danger" :disabled="busy" @click="destroy">{{ busy ? 'Removing…' : 'Remove vehicle' }}</button>
        </template>
    </ModalShell>
</template>
