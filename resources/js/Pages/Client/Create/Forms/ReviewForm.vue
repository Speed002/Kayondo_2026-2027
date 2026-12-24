<script setup>
import { computed } from 'vue'
import { PencilSquareIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
import { ugx, date } from '@/utils/format'

const props = defineProps({ form: Object })
const emit = defineEmits(['edit'])

const sections = [
    { title: 'Personal details', step: 1, fields: [
        ['name', 'Name'], ['nin', 'NIN'], ['dob', 'Date of birth', 'date'], ['contact', 'Contact'],
        ['occupation', 'Occupation'], ['residence', 'Residence'], ['stage_name', 'Stage name'], ['date_of_agreement', 'Date of agreement', 'date'],
        ['father_name', "Father's name"], ['father_contact', "Father's contact"], ['mother_name', "Mother's name"], ['mother_contact', "Mother's contact"],
    ] },
    { title: 'Vehicle', step: 2, fields: [
        ['type', 'Vehicle type'], ['registered_names', 'Registered names'], ['make', 'Vehicle make'], ['registration', 'Registration number'],
        ['color', 'Color'], ['engine', 'Engine number'], ['chasis', 'Chassis number'], ['condition', 'Condition'],
    ] },
    { title: 'Referees & local leaders', step: 3, fields: [
        ['referee_one_name', 'Referee one'], ['referee_one_contact', 'Referee one contact'], ['referee_one_relationship', 'Referee one relationship'],
        ['referee_two_name', 'Referee two'], ['referee_two_contact', 'Referee two contact'], ['referee_two_relationship', 'Referee two relationship'],
        ['stage_chairperson_name', 'Stage chairperson'], ['stage_chairperson_contact', 'Stage chairperson contact'],
        ['lc_chairperson_name', 'LC chairperson'], ['lc_chairperson_contact', 'LC chairperson contact'],
    ] },
    { title: 'Loan terms', step: 4, fields: [
        ['selling_price', 'Selling price', 'money'], ['initial_deposit', 'Initial deposit', 'money'], ['weekly_deposit', 'Weekly deposit', 'money'],
        ['agreed_months', 'Agreed months'], ['total_weeks', 'Total weeks'], ['starting_week_date', 'Starting week', 'date'], ['agreement_place', 'Place of agreement'],
    ] },
]

const show = (key, kind) => {
    const v = props.form[key]
    if (v === '' || v === null || v === undefined) return '—'
    if (kind === 'money') return ugx(v)
    if (kind === 'date') return date(v)
    return v
}

const errorCount = computed(() => Object.keys(props.form.errors || {}).length)
</script>

<template>
    <div class="space-y-5">
        <div>
            <h2 class="text-lg font-semibold text-white">Review and save</h2>
            <p class="mt-1 text-sm text-gray-400">Check everything below. Use “Edit” to go back to a step.</p>
        </div>

        <div v-if="errorCount" class="flex items-start gap-3 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
            <ExclamationTriangleIcon class="h-5 w-5 shrink-0" />
            <span>{{ errorCount }} field{{ errorCount === 1 ? ' needs' : 's need' }} attention. They are marked in red below.</span>
        </div>

        <section v-for="s in sections" :key="s.title" class="overflow-hidden rounded-xl border border-white/10">
            <header class="flex items-center justify-between bg-white/5 px-4 py-2.5">
                <h3 class="text-sm font-semibold text-white">{{ s.title }}</h3>
                <button type="button" class="inline-flex items-center gap-1 text-xs font-medium text-sky-300 hover:text-sky-200" @click="emit('edit', s.step)">
                    <PencilSquareIcon class="h-4 w-4" />Edit
                </button>
            </header>
            <dl class="grid grid-cols-1 divide-white/5 sm:grid-cols-2">
                <div v-for="[key, label, kind] in s.fields" :key="key" class="border-t border-white/5 px-4 py-2.5">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-gray-500">{{ label }}</dt>
                    <dd class="mt-0.5 break-words text-sm text-gray-100">{{ show(key, kind) }}</dd>
                    <p v-if="form.errors[key]" class="mt-1 text-xs text-rose-400">{{ form.errors[key] }}</p>
                </div>
            </dl>
        </section>
    </div>
</template>
