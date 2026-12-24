<script setup>
import useToast from '@/composables/useToast'
import { TransitionRoot, TransitionChild } from '@headlessui/vue'

const { body, active } = useToast()
</script>

<template>
    <TransitionRoot as="template" :show="active">
        <TransitionChild
            as="template"
            enter="duration-200 ease-in-out"
            enter-from="-translate-y-full opacity-0"
            leave="duration-200 ease-in-out"
            leave-to="-translate-y-full opacity-0"
        >
            <div class="fixed left-1/2 top-0 z-[100] mt-6 -translate-x-1/2 rounded-lg border border-sky-400/30 bg-sky-600 px-4 py-3 font-sans text-sm text-white shadow-xl shadow-sky-950/40">
                {{ body }}
            </div>
        </TransitionChild>
    </TransitionRoot>
</template>
