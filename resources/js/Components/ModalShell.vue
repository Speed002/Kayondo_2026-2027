<script setup>
import Modal from '@/Components/Modal.vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import { useModal } from 'momentum-modal'

defineProps({
    title: String,
    subtitle: String,
    icon: [Object, Function],
    tone: { type: String, default: 'sky' }, // sky | rose
})
const { close } = useModal()
</script>

<template>
    <Modal class="mx-4 max-w-md overflow-hidden rounded-2xl border border-white/10 bg-light-blue shadow-2xl ring-1 ring-black/20">
        <div class="flex items-start gap-4 px-6 pt-6">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl" :class="tone === 'rose' ? 'bg-rose-500/15 text-rose-300' : 'bg-sky-500/15 text-sky-300'">
                <component :is="icon" class="h-6 w-6" />
            </div>
            <div class="min-w-0 flex-1">
                <h2 class="text-lg font-semibold text-white">{{ title }}</h2>
                <p v-if="subtitle" class="mt-0.5 text-sm text-gray-400">{{ subtitle }}</p>
            </div>
            <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" title="Close" @click="close">
                <XMarkIcon class="h-5 w-5" />
            </button>
        </div>
        <div class="space-y-5 px-6 py-5">
            <slot />
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-white/10 bg-black/10 px-6 py-4 sm:flex-row sm:justify-end">
            <button type="button" class="btn-secondary" @click="close">Cancel</button>
            <slot name="actions" />
        </div>
    </Modal>
</template>
