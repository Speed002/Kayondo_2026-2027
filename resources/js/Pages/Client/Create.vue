<script setup>
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import Navigation from './Create/Navigation.vue'
import useStep from '../../composables/useStep'
import PersonalInfoForm from './Create/Forms/PersonalInfoForm.vue'
import MotorInfoForm from './Create/Forms/MotorInfoForm.vue'
import RefereeInfoForm from './Create/Forms/RefereeInfoForm.vue'
import LoanInfoForm from './Create/Forms/LoanInfoForm.vue'
import ReviewForm from './Create/Forms/ReviewForm.vue'
import { ArrowLeftIcon, ArrowRightIcon, CheckIcon } from '@heroicons/vue/24/outline'
defineOptions({ layout: Default })
const { step, prevStep } = useStep()
// Highest unlocked step
const maxStep = ref(1)
const form = useForm({
    // Personal
    name: '',
    nin: '',
    dob: '',
    contact: '',
    occupation: '',
    residence: '',
    stage_name: '',
    date_of_agreement: '',
    father_name: '',
    father_contact: '',
    mother_name: '',
    mother_contact: '',

    // Motor
    type: '',
    registered_names: '',
    make: '',
    registration: '',
    color: '',
    engine: '',
    chasis: '',
    condition: '',

    // Referees
    referee_one_name:'',
    referee_one_contact:'',
    referee_one_relationship:'',
    referee_two_name:'',
    referee_two_contact:'',
    referee_two_relationship:'',
    stage_chairperson_name:'',
    stage_chairperson_contact:'',
    lc_chairperson_name:'',
    lc_chairperson_contact:'',

    // Loan
    initial_deposit: '',
    weekly_deposit: '',
    agreed_months: '',
    total_weeks: '',
    selling_price: '',
    starting_week_date: '',
    agreement_place: ''
})

const canProceed = computed(() => {
    switch (step.value) {
        case 1:
            return (
                form.name &&
                form.nin &&
                form.dob &&
                form.contact &&
                form.occupation &&
                form.residence &&
                form.stage_name &&
                form.date_of_agreement &&
                form.father_name &&
                form.father_contact &&
                form.mother_name &&
                form.mother_contact
            )

        case 2:
            return (
                form.type &&
                form.registered_names &&
                form.make &&
                form.registration &&
                form.color &&
                form.engine &&
                form.chasis &&
                form.condition
            )

        case 3:
            return (
                form.referee_one_name &&
                form.referee_one_contact &&
                form.referee_one_relationship &&
                form.referee_two_name &&
                form.referee_two_contact &&
                form.referee_two_relationship &&
                form.stage_chairperson_name &&
                form.stage_chairperson_contact &&
                form.lc_chairperson_name &&
                form.lc_chairperson_contact
            )

        case 4:
            return (
                form.initial_deposit &&
                form.weekly_deposit &&
                form.agreed_months &&
                form.total_weeks &&
                form.selling_price &&
                form.starting_week_date &&
                form.agreement_place
            )

        default:
            return true
    }
})
const next = () => {
    if (step.value < 5) {
        step.value++
        if (step.value > maxStep.value) {
            maxStep.value = step.value
        }
    }
}

const goToStep = (target) => {
    if (target <= maxStep.value) {
        step.value = target
    }
}

const stepTitles = ['Personal details', 'Vehicle details', 'Referees', 'Loan terms', 'Review']

const createClient = () => {
    form.post(route('store.client'), {
        preserveScroll: true,
        onError: () => { step.value = 5 },
        onSuccess: () => {
            form.reset()
            step.value = 1
            maxStep.value = 1
        }
    })
}
</script>

<template>
    <Head title="New client" />

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="page-header">
            <div>
                <h2 class="page-title">Register a new client</h2>
                <p class="page-subtitle">Step {{ step }} of 5 · {{ stepTitles[step - 1] }}</p>
            </div>
        </div>

        <div class="card px-4 py-5 sm:px-8">
            <Navigation :step="step" :max-step="maxStep" @update:step="goToStep" />
        </div>

        <form class="card space-y-6 p-5 sm:p-8" @submit.prevent="createClient">
            <PersonalInfoForm v-if="step === 1" :form="form" />
            <MotorInfoForm v-if="step === 2" :form="form" />
            <RefereeInfoForm v-if="step === 3" :form="form" />
            <LoanInfoForm v-if="step === 4" :form="form" />
            <ReviewForm v-if="step === 5" :form="form" @edit="goToStep" />

            <div class="flex items-center justify-between gap-3 border-t border-white/10 pt-6">
                <button v-if="step > 1" type="button" class="btn-secondary" @click="prevStep">
                    <ArrowLeftIcon class="h-4 w-4" />Back
                </button>
                <div class="ml-auto flex items-center gap-3">
                    <span v-if="step < 5 && !canProceed" class="hidden text-xs text-gray-500 sm:inline">Fill in every field to continue</span>
                    <button v-if="step < 5" type="button" class="btn-primary" :disabled="!canProceed" @click="next">
                        Continue<ArrowRightIcon class="h-4 w-4" />
                    </button>
                    <button v-else type="submit" class="btn-success" :disabled="form.processing">
                        <CheckIcon class="h-4 w-4" />{{ form.processing ? 'Saving…' : 'Save client' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>
