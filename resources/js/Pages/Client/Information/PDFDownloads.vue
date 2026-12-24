<script setup>
import { DocumentTextIcon, ArrowDownTrayIcon, LanguageIcon, ArrowsRightLeftIcon, ClipboardDocumentListIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ client: Object, motor: Object })

const documents = [
    { name: 'Hire purchase agreement', lang: 'English', route: 'english.document', icon: DocumentTextIcon, note: '9 pages · signed by owner, hirer and referees' },
    { name: 'Hire purchase agreement', lang: 'Luganda', route: 'luganda.document', icon: LanguageIcon, note: 'Luganda version of the agreement' },
    { name: 'Online hirer form', lang: 'English', route: 'online-hirer-form.document', icon: ClipboardDocumentListIcon, note: 'Summary of client, vehicle, loan and referees' },
    { name: 'Take-over / transfer form', lang: 'English', route: 'take-over.document', icon: ArrowsRightLeftIcon, note: 'Use when the hirer completes payment' },
]
</script>

<template>
    <section class="card">
        <div class="card-header">
            <h3 class="card-title flex items-center gap-2"><DocumentTextIcon class="h-5 w-5 text-sky-400" />Documents for {{ motor.registration }}</h3>
        </div>
        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            <a
                v-for="doc in documents"
                :key="doc.route"
                :href="route(doc.route, motor.id)"
                class="group flex items-start gap-4 rounded-xl border border-white/5 bg-white/[0.02] p-4 transition hover:border-sky-500/40 hover:bg-sky-500/5"
            >
                <div class="rounded-xl bg-sky-500/15 p-2.5 text-sky-300"><component :is="doc.icon" class="h-6 w-6" /></div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-white">{{ doc.name }}</p>
                    <p class="mt-0.5 text-xs text-gray-400">{{ doc.note }}</p>
                    <span class="badge-gray mt-2">{{ doc.lang }} · PDF</span>
                </div>
                <ArrowDownTrayIcon class="h-5 w-5 text-gray-500 transition group-hover:text-sky-300" />
            </a>
        </div>
    </section>
</template>
