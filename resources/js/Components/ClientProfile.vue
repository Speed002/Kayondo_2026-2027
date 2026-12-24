<script setup>
import Avatar from '@/Components/Avatar.vue';
import CropPhotoDialog from '@/Components/CropPhotoDialog.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { date } from '@/utils/format'
import { ref, computed } from 'vue'
import {
    CameraIcon, PhoneIcon, IdentificationIcon, MapPinIcon, BriefcaseIcon, DocumentDuplicateIcon,
    TrashIcon, TruckIcon, UserIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    client: Object,
    single_motor: Object,
})

const fileInput = ref(null)
const picked = ref(null) // file waiting to be cropped
const form = useForm({ photo: null })

const onFileSelected = (event) => {
    const selected = event.target.files[0]
    event.target.value = '' // allow picking the same file again
    if (!selected) return
    if (!selected.type.startsWith('image/')) {
        form.setError('photo', 'Please choose an image file (JPG, PNG or WEBP).')
        return
    }
    form.clearErrors()
    picked.value = selected
}

const uploadCropped = (file) => {
    form.photo = file
    form.post(route('client.photo.update', props.client.id), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => { picked.value = null; form.reset() },
        onError: () => { picked.value = null },
    })
}

const facts = computed(() => [
    { icon: PhoneIcon, label: 'Phone', value: props.client.contact },
    { icon: IdentificationIcon, label: 'NIN', value: props.client.nin },
    { icon: MapPinIcon, label: 'Residence', value: props.client.residence },
    { icon: BriefcaseIcon, label: 'Occupation', value: props.client.occupation },
])
const motors = computed(() => props.client.motor ?? [])
</script>

<template>
    <div class="space-y-4">
        <section class="card overflow-hidden">
            <!-- Cover -->
            <div class="relative h-28 bg-gradient-to-r from-brand-700 via-sky-900 to-brand-700 sm:h-32">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(56,189,248,0.25),transparent_45%)]" />
            </div>

            <div class="px-5 pb-5 sm:px-6">
                <div class="-mt-12 flex flex-col gap-4 sm:-mt-10 sm:flex-row sm:items-end">
                    <!-- Avatar -->
                    <div class="relative w-fit">
                        <Avatar :src="client.avatar_url" :name="client.name" rounded="rounded-2xl" text="text-3xl" class="h-28 w-[84px] border-4 border-light-blue shadow-xl sm:h-32 sm:w-24" />
                        <input ref="fileInput" type="file" class="hidden" accept="image/*" @change="onFileSelected">
                        <button type="button" class="absolute -bottom-2 -right-2 rounded-xl bg-sky-600 p-2 text-white shadow-lg ring-4 ring-light-blue hover:bg-sky-500" title="Change photo (you can crop it next)" @click="fileInput.click()">
                            <CameraIcon class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- Name -->
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-2xl font-bold tracking-tight text-white">{{ client.name }}</h2>
                            <span class="badge-sky"><TruckIcon class="h-3.5 w-3.5" />{{ motors.length }} vehicle{{ motors.length === 1 ? '' : 's' }}</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-400">Client since {{ date(client.datetime?.datetime) }} · Stage: {{ client.stage_name || '—' }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap gap-2">
                        <Link :href="route('client.clone', client.id)" class="btn-secondary"><DocumentDuplicateIcon class="h-4 w-4" />Add vehicle</Link>
                        <Link :href="route('delete.client.index', client.id)" class="btn-secondary hover:!bg-rose-600"><TrashIcon class="h-4 w-4" /><span class="sr-only sm:not-sr-only">Delete</span></Link>
                    </div>
                </div>
                <p v-if="form.errors.photo" class="form-error">{{ form.errors.photo }}</p>
                <CropPhotoDialog :file="picked" :saving="form.processing" @close="picked = null" @cropped="uploadCropped" />

                <!-- Key facts -->
                <dl class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="fact in facts" :key="fact.label" class="flex items-center gap-3 rounded-xl bg-white/[0.03] px-3 py-2.5">
                        <component :is="fact.icon" class="h-5 w-5 shrink-0 text-sky-400" />
                        <div class="min-w-0">
                            <dt class="text-[11px] uppercase tracking-wider text-gray-500">{{ fact.label }}</dt>
                            <dd class="truncate text-sm font-medium text-white">{{ fact.value || '—' }}</dd>
                        </div>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Vehicles / agreements switcher -->
        <nav class="flex gap-3 overflow-x-auto pb-1">
            <Link
                :href="route('client.show', client.id)"
                :class="['vehicle-pill', !single_motor && 'vehicle-pill-active']"
                preserve-scroll
            >
                <UserIcon class="h-5 w-5" />
                <div>
                    <p class="text-sm font-semibold">Client overview</p>
                    <p class="text-xs opacity-70">Personal details & files</p>
                </div>
            </Link>
            <Link
                v-for="motor in motors"
                :key="motor.id"
                :href="route('client-motor', [client.id, motor.id])"
                :class="['vehicle-pill', single_motor?.id === motor.id && 'vehicle-pill-active']"
                preserve-scroll
            >
                <TruckIcon class="h-5 w-5" />
                <div>
                    <p class="text-sm font-semibold">{{ motor.registration || 'No plate' }}</p>
                    <p class="max-w-[10rem] truncate text-xs opacity-70">{{ motor.make }}</p>
                </div>
            </Link>
        </nav>
    </div>
</template>

<style scoped>
.vehicle-pill {
    @apply flex shrink-0 items-center gap-3 rounded-xl border border-white/5 bg-light-blue px-4 py-2.5 text-gray-300 transition hover:border-sky-500/40 hover:text-white;
}
.vehicle-pill-active {
    @apply border-sky-500/60 bg-sky-500/10 text-white shadow-lg shadow-sky-900/20;
}
</style>
