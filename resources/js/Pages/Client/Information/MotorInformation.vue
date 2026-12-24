<script setup>
import { Link } from '@inertiajs/vue3'
import EditableDetails from '@/Components/EditableDetails.vue'
import { TruckIcon, ArchiveBoxXMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ motor: Object, client: Object })
const update = (field) => route('update.client.motor-info', [props.motor.id, field])
</script>

<template>
    <EditableDetails
        title="Vehicle"
        :icon="TruckIcon"
        :record="motor"
        :update-route="update"
        :fields="[
            { key: 'registration', label: 'Registration number' },
            { key: 'type', label: 'Type' },
            { key: 'make', label: 'Make / model' },
            { key: 'color', label: 'Colour' },
            { key: 'engine', label: 'Engine number' },
            { key: 'chasis', label: 'Chassis number' },
            { key: 'condition', label: 'Condition' },
            { key: 'registered_names', label: 'Registered owner' },
        ]"
    >
        <template #actions>
            <Link v-if="client.motor?.length > 1" :href="route('delete.clone.index', motor.id)" class="link-danger text-xs">
                <ArchiveBoxXMarkIcon class="h-4 w-4" />Archive vehicle
            </Link>
        </template>
    </EditableDetails>
</template>
