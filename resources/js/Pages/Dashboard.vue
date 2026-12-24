<script setup>
import Avatar from '@/Components/Avatar.vue';
import { Head, Link, usePage } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import { computed } from 'vue'
import {
    UsersIcon, TruckIcon, BanknotesIcon, CalendarDaysIcon, ArrowRightIcon, UserPlusIcon,
    DocumentDuplicateIcon, MagnifyingGlassIcon, ArrowTrendingUpIcon,
} from '@heroicons/vue/24/outline'
import { ugx } from '@/utils/format'

defineOptions({ layout: Default })
const props = defineProps({
    stats: Object,
    latest_clients: Array,
})

const firstName = computed(() => (usePage().props.auth.user?.name ?? '').split(' ')[0])
const greeting = computed(() => {
    const h = new Date().getHours()
    return h < 12 ? 'Good morning' : h < 17 ? 'Good afternoon' : 'Good evening'
})

const cards = computed(() => [
    { label: 'Clients', value: props.stats.clients.toLocaleString(), icon: UsersIcon, tone: 'sky' },
    { label: 'Vehicles on hire purchase', value: props.stats.vehicles.toLocaleString(), icon: TruckIcon, tone: 'sky' },
    { label: 'Total agreement value', value: ugx(props.stats.portfolio_value), icon: BanknotesIcon, tone: 'emerald' },
    { label: 'Expected each week', value: ugx(props.stats.weekly_expected), icon: ArrowTrendingUpIcon, tone: 'emerald' },
])
</script>

<template>
    <Head title="Dashboard" />

    <div class="space-y-8">
        <!-- Welcome -->
        <div class="page-header">
            <div>
                <h2 class="page-title">{{ greeting }}, {{ firstName }}</h2>
                <p class="page-subtitle">Here is how the hire purchase book looks today.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div v-for="card in cards" :key="card.label" class="card relative overflow-hidden p-5">
                <div :class="['absolute -right-6 -top-6 h-24 w-24 rounded-full blur-2xl', card.tone === 'emerald' ? 'bg-emerald-500/10' : 'bg-sky-500/10']" />
                <div :class="['mb-4 inline-flex rounded-xl p-2.5', card.tone === 'emerald' ? 'bg-emerald-500/15 text-emerald-300' : 'bg-sky-500/15 text-sky-300']">
                    <component :is="card.icon" class="h-5 w-5" />
                </div>
                <p class="truncate text-2xl font-bold text-white">{{ card.value }}</p>
                <p class="mt-1 text-sm text-gray-400">{{ card.label }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <!-- Recent clients -->
            <div class="card xl:col-span-2">
                <div class="card-header">
                    <h3 class="card-title">Recently added clients</h3>
                    <Link :href="route('clients')" class="inline-flex items-center gap-1 text-xs font-medium text-sky-300 hover:text-sky-200">
                        View all <ArrowRightIcon class="h-3.5 w-3.5" />
                    </Link>
                </div>
                <ul v-if="latest_clients.length" class="divide-y divide-white/5">
                    <li v-for="client in latest_clients" :key="client.id">
                        <Link :href="route('client.show', client.id)" class="group flex items-center gap-4 px-5 py-3 transition hover:bg-white/[0.03]">
                            <Avatar :src="client.avatar_url" :name="client.name" class="h-10 w-10 ring-2 ring-white/10" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-white">{{ client.name }}</p>
                                <p class="truncate text-xs text-gray-400">{{ client.residence }}</p>
                            </div>
                            <span v-if="client.motor?.[0]" class="badge-sky hidden sm:inline-flex">{{ client.motor[0].registration }}</span>
                            <span class="hidden w-24 text-right text-xs text-gray-500 md:block">{{ client.datetime?.human }}</span>
                            <ArrowRightIcon class="h-4 w-4 text-gray-500 transition group-hover:translate-x-0.5 group-hover:text-sky-300" />
                        </Link>
                    </li>
                </ul>
                <p v-else class="px-5 py-10 text-center text-sm text-gray-400">No clients yet.</p>
            </div>

            <!-- Side panel -->
            <div class="space-y-6">
                <div class="card p-5">
                    <div class="flex items-center gap-3">
                        <div class="rounded-xl bg-sky-500/15 p-2.5 text-sky-300"><CalendarDaysIcon class="h-5 w-5" /></div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ stats.new_this_month }}</p>
                            <p class="text-sm text-gray-400">New agreements this month</p>
                        </div>
                    </div>
                    <div class="mt-5 border-t border-white/5 pt-4">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Deposits received at signing</p>
                        <p class="mt-1 text-lg font-semibold text-emerald-300">{{ ugx(stats.deposits_value) }}</p>
                    </div>
                </div>

                <div class="card p-5">
                    <h3 class="card-title mb-3">Quick actions</h3>
                    <div class="space-y-2">
                        <Link :href="route('client.create')" class="quick-action"><UserPlusIcon class="h-5 w-5 text-sky-300" />Register a new client</Link>
                        <Link :href="route('clients')" class="quick-action"><DocumentDuplicateIcon class="h-5 w-5 text-sky-300" />Add a vehicle to an existing client</Link>
                        <Link :href="route('clients')" class="quick-action"><MagnifyingGlassIcon class="h-5 w-5 text-sky-300" />Print an agreement</Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.quick-action {
    @apply flex items-center gap-3 rounded-xl border border-white/5 bg-white/[0.02] px-4 py-3 text-sm text-gray-300 transition hover:border-sky-500/30 hover:bg-sky-500/5 hover:text-white;
}
</style>
