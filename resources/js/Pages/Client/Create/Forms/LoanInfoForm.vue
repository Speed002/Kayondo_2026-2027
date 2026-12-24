<script setup>
import { BanknotesIcon } from '@heroicons/vue/24/outline'
defineProps({
    form:Object
})
</script>

<template>
    <!-- Step 4 Fields (Financial Agreement) -->

    <div class="space-y-5">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-4">
            <div>
                <h2 class="
                    text-lg
                    font-bold
                    text-white
                ">
                    Financial Agreement
                </h2>

                <p class="text-md text-gray-400">
                    Enter loan payment details and agreement information
                </p>
            </div>

        </div>



        <!-- Deposit Information -->

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


            <div class="space-y-2">

                <label class="form-label">
                    Initial Deposit
                </label>


                <input
                    type="number"
                    v-model="form.initial_deposit"
                    min="0"
                    placeholder="e.g., 500000"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.initial_deposit"
                    class="form-error"
                >
                    {{ form.errors.initial_deposit }}
                </div>


            </div>




            <div class="space-y-2">

                <label class="form-label">
                    Weekly Deposit
                </label>


                <input
                    type="number"
                    v-model="form.weekly_deposit"
                    min="0"
                    placeholder="e.g., 50000"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.weekly_deposit"
                    class="form-error"
                >
                    {{ form.errors.weekly_deposit }}
                </div>


            </div>


        </div>





        <!-- Duration -->

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


            <div class="space-y-2">

                <label class="form-label">
                    Agreed Months
                </label>


                <input
                    type="number"
                    v-model="form.agreed_months"
                    min="0"
                    placeholder="e.g., 12"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.agreed_months"
                    class="form-error"
                >
                    {{ form.errors.agreed_months }}
                </div>


            </div>




            <div class="space-y-2">

                <label class="form-label">
                    Total Weeks
                </label>


                <input
                    type="number"
                    v-model="form.total_weeks"
                    min="0"
                    placeholder="e.g., 52"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.total_weeks"
                    class="form-error"
                >
                    {{ form.errors.total_weeks }}
                </div>


            </div>


        </div>





        <!-- Pricing -->

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


            <div class="space-y-2">

                <label class="form-label">
                    Selling Price
                </label>


                <input
                    type="number"
                    v-model="form.selling_price"
                    min="0"
                    placeholder="e.g., 5000000"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.selling_price"
                    class="form-error"
                >
                    {{ form.errors.selling_price }}
                </div>


            </div>




            <div class="space-y-2">

                <label class="form-label">
                    Starting Week Date
                </label>


                <input
                    type="date"
                    v-model="form.starting_week_date"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.starting_week_date"
                    class="form-error"
                >
                    {{ form.errors.starting_week_date }}
                </div>


            </div>


        </div>





        <!-- Agreement Place -->

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


            <div class="space-y-2">


                <label class="form-label">
                    Place of Agreement
                </label>


                <input
                    type="text"
                    v-model="form.agreement_place"
                    placeholder="e.g., Kireka"
                    class="form-input"
                >


                <div 
                    v-if="form.errors.agreement_place"
                    class="form-error"
                >
                    {{ form.errors.agreement_place }}
                </div>


            </div>


        </div>



    </div>

</template>
