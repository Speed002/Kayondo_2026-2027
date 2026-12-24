<script setup>
import { ref, watch, computed } from 'vue'
import PersonalInformation from '@/Pages/Client/Information/PersonalInformation.vue'
import OtherFiles from '@/Pages/Client/Information/OtherFiles.vue'
import RefereeInformation from '@/Pages/Client/Information/RefereeInformation.vue'
import PDFDownloads from '@/Pages/Client/Information/PDFDownloads.vue'
import LoanInformation from '@/Pages/Client/Information/LoanInformation.vue'
import MotorInformation from '@/Pages/Client/Information/MotorInformation.vue'
import { UserIcon, FolderIcon, TruckIcon, BanknotesIcon, UsersIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    client: Object,
    loan: Array,
    referee: Array,
    files: Array,
    single_motor: Object,
    page: String,
})

const tabs = computed(() => props.page === 'client_dashboard'
    ? [
        { key: 'personal', label: 'Personal info', icon: UserIcon },
        { key: 'files', label: 'Files', icon: FolderIcon, count: props.files?.length },
    ]
    : [
        { key: 'documents', label: 'Documents', icon: DocumentTextIcon },
        { key: 'loan', label: 'Loan', icon: BanknotesIcon },
        { key: 'motor', label: 'Vehicle', icon: TruckIcon },
        { key: 'referee', label: 'Referees', icon: UsersIcon },
    ])

// Remember the last tab per client and page
const storageKey = `client-tab-${props.client.id}-${props.page}`
const saved = localStorage.getItem(storageKey)
const activeTab = ref(tabs.value.some((t) => t.key === saved) ? saved : tabs.value[0].key)
watch(activeTab, (value) => localStorage.setItem(storageKey, value))
</script>

<template>
    <div class="space-y-5">
        <div class="flex gap-1 overflow-x-auto border-b border-white/10">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                type="button"
                :class="[
                    '-mb-px flex shrink-0 items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition',
                    activeTab === tab.key ? 'border-sky-400 text-white' : 'border-transparent text-gray-400 hover:text-white',
                ]"
                @click="activeTab = tab.key"
            >
                <component :is="tab.icon" class="h-4 w-4" />
                {{ tab.label }}
                <span v-if="tab.count" class="rounded-full bg-white/10 px-1.5 text-[11px]">{{ tab.count }}</span>
            </button>
        </div>

        <template v-if="page === 'client_dashboard'">
            <PersonalInformation v-if="activeTab === 'personal'" :client="client" />
            <OtherFiles v-if="activeTab === 'files'" :files="files" :client="client" />
        </template>
        <template v-else>
            <PDFDownloads v-if="activeTab === 'documents'" :client="client" :motor="single_motor" />
            <LoanInformation v-if="activeTab === 'loan'" :loan="loan" />
            <MotorInformation v-if="activeTab === 'motor'" :motor="single_motor" :client="client" />
            <RefereeInformation v-if="activeTab === 'referee'" :referee="referee" />
        </template>
    </div>
</template>
