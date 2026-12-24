<script setup>
import { Head } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import ClientProfile from '@/Components/ClientProfile.vue'
import ProfileNavigation from '@/Components/ProfileNavigation.vue'

defineOptions({ layout: Default })
defineProps({
    client: Object,
    files: Array,
})
</script>
<template>
    <Head :title="client.name" />
    <div class="space-y-6">
        <ClientProfile :client="client" />
        <ProfileNavigation page="client_dashboard" :client="client" :files="files" />
    </div>
</template>
