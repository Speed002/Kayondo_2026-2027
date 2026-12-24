<script setup>
import { computed } from 'vue'
import EditableDetails from '@/Components/EditableDetails.vue'
import { UsersIcon, BuildingOffice2Icon } from '@heroicons/vue/24/outline'

const props = defineProps({ referee: Array })
const record = computed(() => props.referee?.[0] ?? null)
const update = (field) => route('update.client.referee-info', [record.value.id, field])
</script>

<template>
    <div v-if="!record" class="card p-6 text-sm text-gray-400">No referee record found for this vehicle.</div>
    <div v-else class="space-y-6">
        <EditableDetails
            title="Referees"
            :icon="UsersIcon"
            :record="record"
            :update-route="update"
            :fields="[
                { key: 'referee_one_name', label: 'Referee 1 – name' },
                { key: 'referee_two_name', label: 'Referee 2 – name' },
                { key: 'referee_one_contact', label: 'Referee 1 – contact' },
                { key: 'referee_two_contact', label: 'Referee 2 – contact' },
                { key: 'referee_one_relationship', label: 'Referee 1 – relationship' },
                { key: 'referee_two_relationship', label: 'Referee 2 – relationship' },
            ]"
        />
        <EditableDetails
            title="Local leaders"
            :icon="BuildingOffice2Icon"
            :record="record"
            :update-route="update"
            :fields="[
                { key: 'stage_chairperson_name', label: 'Stage chairperson' },
                { key: 'stage_chairperson_contact', label: 'Stage chairperson contact' },
                { key: 'lc_chairperson_name', label: 'LC chairperson' },
                { key: 'lc_chairperson_contact', label: 'LC chairperson contact' },
            ]"
        />
    </div>
</template>
