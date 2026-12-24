<script setup>
import Avatar from '@/Components/Avatar.vue';
import { Head, Link, router } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import ClientCard from './ClientCard.vue'
import Pagination from '@/Components/Pagination.vue'
import debounce from 'lodash.debounce'
import { ref, watch } from 'vue'
import {
    MagnifyingGlassIcon, UserPlusIcon, Squares2X2Icon, ListBulletIcon, DocumentDuplicateIcon, ArrowDownTrayIcon,
} from '@heroicons/vue/24/outline'

defineOptions({ layout: Default })
const props = defineProps({
    clients: Object,
    search: String,
})

const searchQuery = ref(props.search ?? '')
const view = ref(localStorage.getItem('clients-view') || 'table')
watch(view, (v) => localStorage.setItem('clients-view', v))

const debouncedSearch = debounce((value) => {
    router.get(route('clients'), value ? { search: value } : {}, { preserveState: true, replace: true, preserveScroll: true })
}, 300)
watch(searchQuery, (value) => debouncedSearch(value))
</script>

<template>
    <Head title="Clients" />

    <div class="space-y-6">
        <div class="page-header">
            <div>
                <h2 class="page-title">Clients</h2>
                <p class="page-subtitle">{{ clients.meta?.total ?? 0 }} clients registered</p>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="card flex flex-col gap-3 p-3 sm:flex-row sm:items-center">
            <label class="relative flex-1">
                <MagnifyingGlassIcon class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                <input v-model="searchQuery" type="search" placeholder="Search by client name…" class="w-full rounded-xl border-white/10 bg-white/5 py-2.5 pl-10 text-sm" />
            </label>
            <div class="hidden rounded-xl bg-white/5 p-1 md:flex">
                <button :class="['view-toggle', view === 'table' && 'view-toggle-active']" title="Table" @click="view = 'table'"><ListBulletIcon class="h-4 w-4" /></button>
                <button :class="['view-toggle', view === 'grid' && 'view-toggle-active']" title="Cards" @click="view = 'grid'"><Squares2X2Icon class="h-4 w-4" /></button>
            </div>
        </div>

        <template v-if="clients?.data?.length">
            <!-- Table (desktop) -->
            <div v-if="view === 'table'" class="card hidden overflow-hidden md:block">
                <table class="min-w-full divide-y divide-white/5 text-sm">
                    <thead class="bg-white/[0.02] text-left text-xs uppercase tracking-wider text-gray-400">
                        <tr>
                            <th class="px-5 py-3 font-medium">Client</th>
                            <th class="px-5 py-3 font-medium">Vehicle(s)</th>
                            <th class="px-5 py-3 font-medium">Contact</th>
                            <th class="px-5 py-3 font-medium">Added</th>
                            <th class="px-5 py-3 text-right font-medium">Documents</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <tr v-for="client in clients.data" :key="client.id" class="group transition hover:bg-white/[0.03]">
                            <td class="px-5 py-3">
                                <Link :href="route('client.show', client.id)" class="flex items-center gap-3">
                                    <Avatar :src="client.avatar_url" :name="client.name" class="h-9 w-9 ring-2 ring-white/10" text="text-xs" />
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-white group-hover:text-sky-300">{{ client.name }}</p>
                                        <p class="truncate text-xs text-gray-500">{{ client.residence }}</p>
                                    </div>
                                </Link>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap gap-1">
                                    <Link v-for="motor in client.motor" :key="motor.id" :href="route('client-motor', [client.id, motor.id])" class="badge-sky hover:bg-sky-500/25">
                                        {{ motor.registration || 'no plate' }}
                                    </Link>
                                    <span v-if="!client.motor?.length" class="badge-gray">none</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-300">{{ client.contact }}</td>
                            <td class="px-5 py-3 text-gray-400">{{ client.datetime?.human }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <template v-if="client.motor?.[0]">
                                        <a :href="route('english.document', client.motor[0].id)" class="doc-link" title="Download English agreement"><ArrowDownTrayIcon class="h-3.5 w-3.5" />EN</a>
                                        <a :href="route('luganda.document', client.motor[0].id)" class="doc-link" title="Download Luganda agreement"><ArrowDownTrayIcon class="h-3.5 w-3.5" />LG</a>
                                    </template>
                                    <Link :href="route('client.clone', client.id)" class="doc-link" title="Add another vehicle for this client"><DocumentDuplicateIcon class="h-3.5 w-3.5" /></Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Cards (mobile, or when chosen) -->
            <div :class="['grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6', view === 'table' && 'md:hidden']">
                <ClientCard v-for="client in clients.data" :key="client.id" :client="client" />
            </div>

            <Pagination :pagination="clients.meta" />
        </template>

        <div v-else class="card px-6 py-16 text-center">
            <MagnifyingGlassIcon class="mx-auto h-10 w-10 text-gray-600" />
            <p class="mt-3 font-medium text-white">{{ searchQuery ? `No clients match “${searchQuery}”` : 'No clients yet' }}</p>
            <p class="mt-1 text-sm text-gray-400">Try another spelling, or register a new client.</p>
        </div>
    </div>
</template>

<style scoped>
.view-toggle { @apply rounded-lg p-2 text-gray-400 transition hover:text-white; }
.view-toggle-active { @apply bg-sky-600 text-white shadow; }
.doc-link { @apply inline-flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-medium text-gray-300 ring-1 ring-inset ring-white/10 transition hover:bg-sky-600 hover:text-white hover:ring-sky-600; }
</style>
