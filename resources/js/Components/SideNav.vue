<script setup>
// Navigation now lives in the app layout (Layouts/Default.vue).
// Kept so older pages that still include <SideNav> keep working; it only sets the page title.
import { Head } from '@inertiajs/vue3'
defineProps({ client: Object })
</script>
<template>
    <Head v-if="client" :title="client.name" />
</template>
