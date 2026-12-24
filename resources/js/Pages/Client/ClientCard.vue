<script setup>
import Avatar from '@/Components/Avatar.vue';
import { DocumentDuplicateIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    client: Object
})

const motors = computed(() => props.client.motor ?? [])
const firstMotor = computed(() => motors.value[0] ?? null)
</script>
<template>
<div class="group relative">
    <!-- Stacked look when the client has more than one motor -->
    <div v-if="motors.length > 1">
        <div class="absolute bottom-4 left-0 h-full w-full scale-90 rounded-xl bg-brand-700 opacity-60 shadow-lg"></div>
        <div class="absolute bottom-2 left-0 h-full w-full scale-95 rounded-xl bg-brand-600 opacity-70"></div>
    </div>

    <!-- Main Card -->
    <div class="relative flex flex-col items-center gap-1 rounded-2xl border border-white/5 bg-light-blue p-4 text-gray-400 shadow-xl transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-500/40 hover:shadow-sky-900/30">
        <!-- Clone -->
        <Link
            :href="route('client.clone', client.id)"
            title="Clone to a new motor"
            class="invisible absolute right-1 top-1 rounded-md bg-brand-950/80 p-1 text-sm text-sky-200 transition hover:bg-sky-700 hover:text-white group-hover:visible"
        >
            <DocumentDuplicateIcon class="h-4 w-4"/>
        </Link>
        <!-- Motor count -->
        <span v-if="motors.length > 1" class="absolute right-1 top-7 rounded-md bg-brand-950/80 px-2 text-sm text-sky-200">
            {{ motors.length }}
        </span>

        <!-- Profile link -->
        <Link :href="route('client.show', client.id)" class="flex flex-col items-center gap-1">
            <div class="h-12 w-12 overflow-hidden rounded-full border-2 border-light-blue bg-brand-950 shadow-xl">
                <Avatar :src="client.avatar_url" :name="client.name" rounded="" text="text-sm" class="h-full w-full" />
            </div>
            <span class="text-center text-xs font-semibold text-gray-100" :title="client.name">
                {{ client.short_name }}
            </span>
            <span class="text-xs text-gray-400">
                {{ firstMotor?.registration || '[no-plate]' }}
            </span>
        </Link>

        <!-- Documents -->
        <div v-if="firstMotor" class="mt-1 flex items-center space-x-3">
            <a :href="route('luganda.document', firstMotor.id)" class="rounded-md bg-brand-950 p-1 text-xs text-sky-200 transition hover:bg-sky-700 hover:text-white">
                Luganda
            </a>
            <a :href="route('english.document', firstMotor.id)" class="rounded-md bg-brand-950 p-1 text-xs text-sky-200 transition hover:bg-sky-700 hover:text-white">
                English
            </a>
        </div>
    </div>
</div>
</template>
