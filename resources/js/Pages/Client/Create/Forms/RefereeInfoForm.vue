<script setup>
defineProps({
    form:Object
})
</script>

<template>
    <!-- Step 3 Fields (Referee Information) -->
    <div class="
        space-y-6
    ">


        <!-- Section Header -->
        <div class="border-b border-slate-700 pb-4">

            <h2 class="
                text-lg
                font-bold
                text-white
            ">
                Referee Information
            </h2>

            <p class="
                text-sm
                text-gray-400
                mt-1
            ">
                Enter the referees' information.
            </p>

        </div>



        <!-- Reusable input style -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">


            <!-- Referee One Name -->
            <div class="space-y-2">

                <label class="form-label">
                    Referee One Name
                </label>

                <input
                    v-model="form.referee_one_name"
                    placeholder="e.g. Emanuel Kala"
                    class="form-input"
                >

                <ErrorMessage field="referee_one_name"/>

            </div>



            <!-- Referee One Contact -->
            <div class="space-y-2">

                <label class="form-label">
                    Referee One Contact
                </label>

                <input
                    v-model="form.referee_one_contact"
                    placeholder="e.g. 0788..."
                    class="form-input"
                >

                <ErrorMessage field="referee_one_contact"/>

            </div>


        </div>




        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">


            <div class="space-y-2">

                <label class="form-label">
                    Referee One Relationship
                </label>

                <input
                    v-model="form.referee_one_relationship"
                    placeholder="e.g. Brother"
                    class="form-input"
                >

                <ErrorMessage field="referee_one_relationship"/>

            </div>



            <div class="space-y-2">

                <label class="form-label">
                    Referee Two Name
                </label>

                <input
                    v-model="form.referee_two_name"
                    placeholder="e.g. Emanuel Kala"
                    class="form-input"
                >

                <ErrorMessage field="referee_two_name"/>

            </div>


        </div>




        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">


            <div class="space-y-2">

                <label class="form-label">
                    Referee Two Contact
                </label>

                <input
                    v-model="form.referee_two_contact"
                    placeholder="e.g. 0788..."
                    class="form-input"
                >

                <ErrorMessage field="referee_two_contact"/>

            </div>



            <div class="space-y-2">

                <label class="form-label">
                    Referee Two Relationship
                </label>

                <input
                    v-model="form.referee_two_relationship"
                    placeholder="e.g. Brother"
                    class="form-input"
                >

                <ErrorMessage field="referee_two_relationship"/>

            </div>


        </div>





        <!-- Stage Chairperson -->

        <div class="
            border-t
            border-slate-700/50
            pt-5
        ">

            <h3 class="
                text-sm
                font-semibold
                text-sky-400
                mb-4
            ">
                Stage Chairperson
            </h3>



            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">


                <div class="space-y-2">

                    <label class="form-label">
                        Name
                    </label>

                    <input
                        v-model="form.stage_chairperson_name"
                        placeholder="e.g. Emanuel Kala"
                        class="form-input"
                    >

                    <ErrorMessage field="stage_chairperson_name"/>

                </div>



                <div class="space-y-2">

                    <label class="form-label">
                        Contact
                    </label>

                    <input
                        v-model="form.stage_chairperson_contact"
                        placeholder="e.g. 0788..."
                        class="form-input"
                    >

                    <ErrorMessage field="stage_chairperson_contact"/>

                </div>


            </div>

        </div>






        <!-- LC Chairperson -->

        <div class="
            border-t
            border-slate-700/50
            pt-5
        ">


            <h3 class="
                text-sm
                font-semibold
                text-sky-400
                mb-4
            ">
                LC Chairperson
            </h3>



            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">


                <div class="space-y-2">

                    <label class="form-label">
                        Name
                    </label>

                    <input
                        v-model="form.lc_chairperson_name"
                        placeholder="e.g. Emanuel Kala"
                        class="form-input"
                    >

                    <ErrorMessage field="lc_chairperson_name"/>

                </div>



                <div class="space-y-2">

                    <label class="form-label">
                        Contact
                    </label>

                    <input
                        v-model="form.lc_chairperson_contact"
                        placeholder="e.g. 0788..."
                        class="form-input"
                    >

                    <ErrorMessage field="lc_chairperson_contact"/>

                </div>


            </div>


        </div>


    </div>

</template>
