<script setup>
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import { useModal } from 'momentum-modal';
import _debounce from 'lodash.debounce';
import { ref, watch } from 'vue';
import ClientCard from '../../Pages/Client/ClientCard.vue';
const { close, redirect } = useModal()
const props = defineProps({
    clients:Object,
    query:Object
})
const searchQuery = ref(props.query.search ||'')
const handleSearchInput = _debounce((query) => {
    router.reload({
        data:{
            search: query
        },
        preserveScroll:true,
        replace: true,        // Replaces history instead of adding a new entry
        preserveScroll: true, // Keeps scroll position
    })
}, 500)
watch(searchQuery, (query) => {
    handleSearchInput(query)
})
</script>
<template>
<Head title="Search" />
<Modal class="fixed inset-0 h-full w-full overflow-y-auto bg-brand-950/95">
    <div class="sticky top-0 z-10 border-b border-white/10 bg-brand-950/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center gap-3 p-4">
            <input v-model="searchQuery" type="search" name="search" class="form-input flex-1" placeholder="Search clients by name…" autofocus>
            <button type="button" class="btn-secondary" @click="close">Close</button>
        </div>
    </div>
    <div class="mx-auto max-w-5xl p-4">
        <div v-if="clients && clients.length" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            <ClientCard v-for="client in clients" :key="client.id" :client="client" />
        </div>
        <p v-else class="py-16 text-center text-sm text-gray-400">No clients matched your search.</p>
    </div>
</Modal>
</template>
