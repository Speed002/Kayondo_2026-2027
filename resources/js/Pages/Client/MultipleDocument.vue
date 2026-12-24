<script setup>
import { TrashIcon, TruckIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
defineProps({
    client:Object,
    single_motor : Object,
})
</script>
<template>
    <div class="flex flex-wrap gap-2">
        <Link
            v-for="motor in client.motor"
            :key="motor.id"
            :href="route('client-motor', [client.id, motor.id])"
            preserve-scroll
            class="relative flex shrink-0 flex-col items-center rounded-md border p-2 text-sky-400 transition"
            :class="motor.id == single_motor?.id
                ? 'border-sky-500 bg-sky-600/20'
                : 'border-transparent bg-nav-blue hover:bg-transparent-dark'"
        >
            <TruckIcon class="h-5 w-5"/>
            <span class="text-gray-300 text-[0.7rem] font-semibold">
                {{ motor.registration }}
            </span>
        </Link>
    </div>
</template>
<style scoped>
#clone{
    visibility:hidden;
}
.portal:hover > #clone{
    visibility:visible;
    transition:0.1s ease-in;
}
</style>
