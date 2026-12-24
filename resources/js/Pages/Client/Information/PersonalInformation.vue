<script setup>
import EditableDetails from '@/Components/EditableDetails.vue'
import { UserIcon, UsersIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ client: Object })
const update = (field) => route('update.client.personal-info', [props.client.id, field])
</script>

<template>
    <div class="space-y-6">
        <EditableDetails
            title="Personal details"
            :icon="UserIcon"
            :record="client"
            :update-route="update"
            :fields="[
                { key: 'name', label: 'Full name' },
                { key: 'nin', label: 'NIN' },
                { key: 'dob', label: 'Date of birth', type: 'date' },
                { key: 'contact', label: 'Phone' },
                { key: 'occupation', label: 'Occupation' },
                { key: 'residence', label: 'Residence' },
                { key: 'stage_name', label: 'Stage' },
                { key: 'date_of_agreement', label: 'Date of agreement', type: 'date' },
            ]"
        />
        <EditableDetails
            title="Parents"
            :icon="UsersIcon"
            :record="client"
            :update-route="update"
            :fields="[
                { key: 'father_name', label: 'Father\'s name' },
                { key: 'father_contact', label: 'Father\'s contact' },
                { key: 'mother_name', label: 'Mother\'s name' },
                { key: 'mother_contact', label: 'Mother\'s contact' },
            ]"
        />
    </div>
</template>
