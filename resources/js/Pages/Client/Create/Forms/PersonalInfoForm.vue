<script setup>
    defineProps({
        form:Object
    })
</script>

<template>
    <div class="space-y-6">

        <!-- Section Header -->
        <div class="border-b border-slate-700 pb-3">
            <h2 class="text-lg font-semibold text-white">
                Personal Information
            </h2>
            <p class="text-sm text-gray-400 mt-1">
                Enter the client's personal details.
            </p>
        </div>

        <!-- Name / NIN -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Name
                </label>

                <input
                    type="text"
                    v-model="form.name"
                    placeholder="e.g. John Doe"
                    class="form-input"
                >

                <p
                    v-if="form.errors.name"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.name }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    NIN Number
                </label>

                <input
                    type="text"
                    v-model="form.nin"
                    placeholder="e.g. CM123456789ABCDE"
                    class="form-input"
                >

                <p
                    v-if="form.errors.nin"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.nin }}
                </p>
            </div>

        </div>

        <!-- DOB / Contact -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Date of Birth
                </label>

                <input
                    type="date"
                    v-model="form.dob"
                    class="form-input"
                >

                <p
                    v-if="form.errors.dob"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.dob }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Contact
                </label>

                <input
                    type="text"
                    v-model="form.contact"
                    placeholder="+256..."
                    class="form-input"
                >

                <p
                    v-if="form.errors.contact"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.contact }}
                </p>
            </div>

        </div>

        <!-- Occupation / Residence -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Occupation
                </label>

                <input
                    type="text"
                    v-model="form.occupation"
                    placeholder="e.g. Engineer"
                    class="form-input"
                >

                <p
                    v-if="form.errors.occupation"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.occupation }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Residence
                </label>

                <input
                    type="text"
                    v-model="form.residence"
                    placeholder="e.g. Kampala"
                    class="form-input"
                >

                <p
                    v-if="form.errors.residence"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.residence }}
                </p>
            </div>

        </div>

        <!-- Stage / Agreement -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Stage Name
                </label>

                <input
                    type="text"
                    v-model="form.stage_name"
                    placeholder="e.g. Nakawa Stage"
                    class="form-input"
                >

                <p
                    v-if="form.errors.stage_name"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.stage_name }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Agreement Date
                </label>

                <input
                    type="date"
                    v-model="form.date_of_agreement"
                    class="form-input"
                >

                <p
                    v-if="form.errors.date_of_agreement"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.date_of_agreement }}
                </p>
            </div>

        </div>

        <!-- Father -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Father's Name
                </label>

                <input
                    type="text"
                    v-model="form.father_name"
                    class="form-input"
                >

                <p
                    v-if="form.errors.father_name"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.father_name }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Father's Contact
                </label>

                <input
                    type="text"
                    v-model="form.father_contact"
                    class="form-input"
                >

                <p
                    v-if="form.errors.father_contact"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.father_contact }}
                </p>
            </div>

        </div>

        <!-- Mother -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Mother's Name
                </label>

                <input
                    type="text"
                    v-model="form.mother_name"
                    class="form-input"
                >

                <p
                    v-if="form.errors.mother_name"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.mother_name }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Mother's Contact
                </label>

                <input
                    type="text"
                    v-model="form.mother_contact"
                    class="form-input"
                >

                <p
                    v-if="form.errors.mother_contact"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.mother_contact }}
                </p>
            </div>

        </div>

    </div>
</template>

