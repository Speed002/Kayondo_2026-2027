<template>
    <nav v-if="pagination && pagination.last_page > 1" class="relative flex flex-wrap justify-center gap-1 font-sans">
        <template v-for="link in pagination.links" :key="link.label">
            <Link
                v-if="link.url"
                :href="link.url"
                class="flex min-w-[2.25rem] items-center justify-center rounded-lg px-3 py-2 text-sm transition"
                :class="link.active
                    ? 'bg-sky-600 text-white shadow-md shadow-sky-900/30'
                    : 'text-gray-300 hover:bg-transparent-dark hover:text-white'"
                preserve-scroll
                v-html="link.label"
            />
            <span
                v-else
                class="flex min-w-[2.25rem] items-center justify-center rounded-lg px-3 py-2 text-sm text-gray-500"
                v-html="link.label"
            />
        </template>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({
    pagination: Object
})
</script>
