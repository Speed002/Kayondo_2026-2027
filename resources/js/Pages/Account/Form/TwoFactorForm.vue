<script setup>
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'
const enable = () => {
    axios.post(route('two-factor.enable')).then(() => {
        router.get(route('auth.two-factor'))
    }).catch((e) => {
        if (e.response.status === 423) {
            router.get(route('password.confirm'))
        }
    })
}
const disable = () => {
    router.delete(route('two-factor.disable'))
}
const recoveryCodes = ref([])
const fetchRecoveryCodes = () => {
    axios.get(route('two-factor.recovery-codes')).then((response) => {
        recoveryCodes.value = response.data
    }).catch((e) => {
        if (e.response.status === 423) {
            router.get(route('password.confirm'))
        }
    })
}
</script>
<template>
    <div class="bg-light-blue rounded-2xl border border-slate-700/40 shadow-xl p-6">


        <!-- Header -->
        <div class="border-b border-slate-700 pb-4 mb-6">

            <h2 class="text-lg font-semibold text-white">
                Two Factor Authentication
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Add an extra layer of security to protect your account.
            </p>

        </div>




        <!-- Enabled State -->
        <div 
            v-if="$page.props.auth.user.two_factor_enabled"
            class="space-y-6"
        >


            <!-- Status -->
            <div 
                class="
                    flex
                    items-center
                    justify-between
                    bg-transparent-dark
                    rounded-xl
                    border
                    border-slate-700
                    p-4
                "
            >

                <div>

                    <p class="text-sm font-medium text-white">
                        Two Factor Authentication is enabled
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Your account is protected with an additional security step.
                    </p>

                </div>


                <span 
                    class="
                        px-3
                        py-1
                        rounded-full
                        text-xs
                        bg-emerald-500/20
                        text-emerald-300
                    "
                >
                    Active
                </span>

            </div>





            <!-- Disable Button -->
            <button
                @click="disable"
                class="
                    w-full
                    sm:w-fit
                    px-5
                    py-2.5
                    rounded-lg
                    bg-rose-500/10
                    text-rose-300
                    border
                    border-rose-500/30
                    text-sm
                    font-semibold
                    hover:bg-rose-500/20
                    transition
                "
            >

                Disable Two Factor Authentication

            </button>






            <!-- Recovery Codes -->

            <div 
                class="
                    border-t
                    border-slate-700/70
                    pt-5
                    space-y-4
                "
            >

                <div>

                    <h3 class="text-sm font-semibold text-white">
                        Recovery Codes
                    </h3>

                    <p class="text-xs text-gray-400 mt-1">
                        Save these codes somewhere safe. They can be used if you lose access to your authenticator.
                    </p>

                </div>




                <button
                    v-if="!recoveryCodes.length"
                    @click="fetchRecoveryCodes"
                    class="
                        px-5
                        py-2
                        rounded-lg
                        bg-sky-600
                        hover:bg-sky-500
                        text-white
                        text-sm
                        font-semibold
                        transition
                        shadow-lg
                        shadow-sky-900/30
                    "
                >

                    Show Recovery Codes

                </button>






                <div
                    v-if="recoveryCodes.length"
                    class="
                        bg-transparent-dark
                        rounded-xl
                        border
                        border-slate-700
                        p-4
                    "
                >

                    <ul class="space-y-2">

                        <li
                            v-for="recoveryCode in recoveryCodes"
                            :key="recoveryCode"
                            class="
                                px-3
                                py-2
                                rounded-lg
                                bg-nav-blue
                                text-gray-200
                                text-sm
                                font-mono
                            "
                        >

                            {{ recoveryCode }}

                        </li>

                    </ul>

                </div>


            </div>


        </div>





        <!-- Disabled State -->

        <div
            v-if="!$page.props.auth.user.two_factor_enabled"
            class="space-y-4"
        >

            <div
                class="
                    bg-transparent-dark
                    rounded-xl
                    border
                    border-slate-700
                    p-4
                "
            >

                <p class="text-sm text-gray-200">
                    Two factor authentication is currently disabled.
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    Enable it to secure your account from unauthorized access.
                </p>

            </div>



            <button
                @click="enable"
                class="
                    w-full
                    sm:w-fit
                    px-5
                    py-2.5
                    rounded-lg
                    bg-sky-600
                    hover:bg-sky-500
                    text-white
                    text-sm
                    font-semibold
                    transition
                    shadow-lg
                    shadow-sky-900/30
                "
            >

                Enable Two Factor Authentication

            </button>


        </div>


    </div>
</template>
