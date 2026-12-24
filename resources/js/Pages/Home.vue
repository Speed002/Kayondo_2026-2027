<script setup>
import { ref } from 'vue'
import { EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'
import { useForm, Head, Link } from '@inertiajs/vue3'

const showPassword = ref(false)

const form = useForm({
    email: '',
    password: '',
    remember: false,
})


const submitForm = () => {
    form.post('/login')
}

</script>


<template>

<div class="
    min-h-screen
    flex
    items-center
    justify-center
    px-5
    font-sans
">


    <!-- Login Card -->

    <div class="
        w-full
        max-w-md
        bg-light-blue
        rounded-2xl
        border
        border-slate-700/50
        shadow-2xl
        p-8
    ">



        <!-- Logo Section -->

        <div class="flex flex-col items-center mb-8">


            <div class="
                bg-nav-blue
                rounded-full
                p-3
                shadow-lg
                border
                border-slate-700
                mb-4
            ">
                <img 
                    :src="'/images/logo.png'"
                    alt="Logo"
                    class="h-12 w-12 object-contain"
                />
            </div>


            <h2 class="
                text-xl
                font-bold
                text-white
            ">
                Welcome Back
            </h2>


            <p class="
                text-sm
                text-gray-400
                mt-1
            ">
                Sign in to your Kayondo Boda Loans account
            </p>


        </div>





        <form 
            class="space-y-5"
            @submit.prevent="submitForm"
        >



            <!-- Email -->

            <div class="space-y-2">


                <label class="
                    text-xs
                    font-semibold
                    text-gray-300
                ">
                    Email Address
                </label>


                <input
                    type="email"
                    v-model="form.email"
                    placeholder="Enter your email"
                    class="
                        w-full
                        bg-nav-blue
                        text-gray-100
                        placeholder-gray-500
                        border
                        border-slate-600
                        rounded-xl
                        px-4
                        py-3
                        text-sm
                        outline-none
                        transition
                        focus:border-sky-500
                        focus:ring-2
                        focus:ring-sky-500/30
                    "
                >


                <p
                    v-if="form.errors.email"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.email }}
                </p>


            </div>






            <!-- Password -->

            <div class="space-y-2">


                <label class="
                    text-xs
                    font-semibold
                    text-gray-300
                ">
                    Password
                </label>



                <div class="relative">


                    <input
                        :type="showPassword ? 'text' : 'password'"
                        v-model="form.password"
                        placeholder="Enter your password"
                        class="
                            w-full
                            bg-nav-blue
                            text-gray-100
                            placeholder-gray-500
                            border
                            border-slate-600
                            rounded-xl
                            px-4
                            py-3
                            pr-12
                            text-sm
                            outline-none
                            transition
                            focus:border-sky-500
                            focus:ring-2
                            focus:ring-sky-500/30
                        "
                    >



                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="
                            absolute
                            right-3
                            top-1/2
                            -translate-y-1/2
                            text-gray-400
                            hover:text-sky-400
                        "
                    >

                        <EyeSlashIcon
                            v-if="showPassword"
                            class="w-5 h-5"
                        />

                        <EyeIcon
                            v-else
                            class="w-5 h-5"
                        />

                    </button>



                </div>



                <p
                    v-if="form.errors.password"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.password }}
                </p>


            </div>






            <!-- Options -->

            <div class="
                flex
                items-center
                justify-between
            ">


                <label class="
                    flex
                    items-center
                    gap-2
                    text-sm
                    text-gray-300
                ">


                    <input
                        type="checkbox"
                        v-model="form.remember"
                        class="
                            rounded
                            bg-nav-blue
                            border-slate-600
                            text-sky-400
                            focus:ring-sky-500
                        "
                    >


                    Remember me


                </label>




                <!-- <Link
                    v-if="$page.props.features['reset-passwords']"
                    :href="route('auth.recover')"
                    class="
                        text-sm
                        text-sky-400
                        hover:text-sky-300
                        font-semibold
                    "
                >
                    Forgot password?
                </Link> -->



            </div>







            <!-- Submit -->

            <button
                type="submit"
                :disabled="form.processing"
                class="
                    w-full
                    py-3
                    rounded-xl
                    bg-sky-600
                    hover:bg-sky-500
                    text-white
                    text-sm
                    font-semibold
                    shadow-lg
                    shadow-sky-900/30
                    transition
                    disabled:opacity-50
                    disabled:cursor-not-allowed
                "
            >

                <span v-if="form.processing">
                    Signing in...
                </span>


                <span v-else>
                    Sign in
                </span>


            </button>




        </form>




    </div>


</div>


<Head title="Login"/>

</template>