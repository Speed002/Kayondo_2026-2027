<script setup>
import { Head } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import ClientProfile from '@/Components/ClientProfile.vue'
import ProfileNavigation from '@/Components/ProfileNavigation.vue'

defineOptions({ layout: Default })
defineProps({
    client: Object,
    single_motor: Object,
    loan: Array,
    referee: Array,
    files: Array,
})
</script>
<template>
    <Head :title="`${single_motor.registration} · ${client.name}`" />
    <div class="space-y-6">
        <ClientProfile :client="client" :single_motor="single_motor" />
        <ProfileNavigation page="client_motor" :client="client" :single_motor="single_motor" :loan="loan" :referee="referee" :files="files" />
    </div>
</template>
