<script setup>
import { UserCircleIcon, TruckIcon, UsersIcon, BanknotesIcon, ClipboardDocumentCheckIcon, CheckIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ step: Number, maxStep: Number })
const emit = defineEmits(['update:step'])

const steps = [
    { label: 'Personal', hint: 'Client & parents', icon: UserCircleIcon },
    { label: 'Vehicle', hint: 'Motor details', icon: TruckIcon },
    { label: 'Referees', hint: 'Guarantors & leaders', icon: UsersIcon },
    { label: 'Loan', hint: 'Payment terms', icon: BanknotesIcon },
    { label: 'Review', hint: 'Check & save', icon: ClipboardDocumentCheckIcon },
]

const go = (n) => { if (n <= props.maxStep) emit('update:step', n) }
</script>

<template>
    <ol class="flex items-start">
        <li v-for="(s, i) in steps" :key="s.label" class="relative flex flex-1 flex-col items-center">
            <!-- connector -->
            <span v-if="i > 0" class="absolute right-1/2 top-5 h-0.5 w-full -translate-y-1/2" :class="i + 1 <= maxStep ? 'bg-sky-500/70' : 'bg-white/10'" />
            <button type="button" :disabled="i + 1 > maxStep" class="group relative z-10 flex flex-col items-center gap-2 disabled:cursor-not-allowed" @click="go(i + 1)">
                <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 transition"
                    :class="step === i + 1
                        ? 'border-sky-400 bg-sky-500 text-white shadow-lg shadow-sky-500/30'
                        : i + 1 < maxStep || (i + 1 <= maxStep && step > i + 1)
                            ? 'border-sky-500/70 bg-brand-900 text-sky-300 group-hover:bg-brand-700'
                            : i + 1 <= maxStep ? 'border-white/20 bg-brand-900 text-gray-300 group-hover:border-sky-500/60' : 'border-white/10 bg-brand-950 text-gray-600'">
                    <CheckIcon v-if="step > i + 1" class="h-5 w-5" />
                    <component :is="s.icon" v-else class="h-5 w-5" />
                </span>
                <span class="text-center">
                    <span class="block text-xs font-semibold sm:text-sm" :class="step === i + 1 ? 'text-white' : 'text-gray-400'">{{ s.label }}</span>
                    <span class="hidden text-[11px] text-gray-500 md:block">{{ s.hint }}</span>
                </span>
            </button>
        </li>
    </ol>
</template>
