<script setup>
import { computed } from 'vue'
import EditableDetails from '@/Components/EditableDetails.vue'
import { BanknotesIcon } from '@heroicons/vue/24/outline'
import { ugx } from '@/utils/format'

const props = defineProps({ loan: Array })
const record = computed(() => props.loan?.[0] ?? null)
const update = (field) => route('update.client.loan-info', [record.value.id, field])

// Simple schedule summary: deposit + weekly payments over the agreed weeks
const scheduled = computed(() => record.value
    ? Number(record.value.initial_deposit) + Number(record.value.weekly_deposit) * Number(record.value.total_weeks)
    : 0)
const endDate = computed(() => {
    if (!record.value?.starting_week_date) return null
    const d = new Date(record.value.starting_week_date)
    d.setDate(d.getDate() + 7 * (Number(record.value.total_weeks) - 1))
    return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })
})
</script>

<template>
    <div v-if="!record" class="card p-6 text-sm text-gray-400">No loan record found for this vehicle.</div>
    <div v-else class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="card p-4">
                <p class="text-xs uppercase tracking-wider text-gray-500">Selling price</p>
                <p class="mt-1 text-lg font-bold text-white">{{ ugx(record.selling_price) }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs uppercase tracking-wider text-gray-500">Deposit + weekly payments</p>
                <p class="mt-1 text-lg font-bold text-emerald-300">{{ ugx(scheduled) }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs uppercase tracking-wider text-gray-500">Last weekly payment due</p>
                <p class="mt-1 text-lg font-bold text-white">{{ endDate ?? '—' }}</p>
            </div>
        </div>
        <EditableDetails
            title="Loan terms"
            :icon="BanknotesIcon"
            :record="record"
            :update-route="update"
            :fields="[
                { key: 'selling_price', label: 'Selling price', type: 'money' },
                { key: 'initial_deposit', label: 'Initial deposit', type: 'money' },
                { key: 'weekly_deposit', label: 'Weekly deposit', type: 'money' },
                { key: 'total_weeks', label: 'Total weeks', type: 'number' },
                { key: 'agreed_months', label: 'Agreed months', type: 'number' },
                { key: 'starting_week_date', label: 'Starting week', type: 'date' },
                { key: 'agreement_place', label: 'Place of agreement', span: 2 },
            ]"
        />
    </div>
</template>
