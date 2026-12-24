<script setup>
import { useForm } from '@inertiajs/vue3'
const form = useForm({
    current_password: null,
    password: null,
    password_confirmation: null,
})
const submit = () => {
    form.put(route('user-password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
        }
    })
}
</script>
<template>
    <div class="bg-light-blue rounded-2xl border border-slate-700/40 shadow-xl p-6">

        <!-- Header -->
        <div class="border-b border-slate-700 pb-4 mb-6">

            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                Change Password
            </h2>

            <p class="text-sm text-gray-400 mt-1">
                Update your account password to keep your account secure.
            </p>

        </div>


        <form 
            class="space-y-5"
            @submit.prevent="submit"
        >


            <!-- Current Password -->
            <div class="space-y-2">

                <label 
                    for="current_password"
                    class="text-sm font-medium text-gray-300"
                >
                    Current Password
                </label>


                <input
                    type="password"
                    id="current_password"
                    v-model="form.current_password"
                    placeholder="Enter current password"
                    class="
                        w-full
                        px-4
                        py-2.5
                        rounded-lg
                        bg-transparent-dark
                        border
                        border-slate-600
                        text-gray-200
                        text-sm
                        outline-none
                        transition
                        focus:border-sky-500
                        focus:ring-1
                        focus:ring-sky-500
                    "
                >


                <div 
                    v-if="form.errors.current_password"
                    class="text-xs text-rose-400 mt-1"
                >
                    {{ form.errors.current_password }}
                </div>

            </div>



            <!-- New Password -->
            <div class="space-y-2">

                <label 
                    for="password"
                    class="text-sm font-medium text-gray-300"
                >
                    New Password
                </label>


                <input
                    type="password"
                    id="password"
                    v-model="form.password"
                    placeholder="Enter new password"
                    class="
                        w-full
                        px-4
                        py-2.5
                        rounded-lg
                        bg-transparent-dark
                        border
                        border-slate-600
                        text-gray-200
                        text-sm
                        outline-none
                        transition
                        focus:border-sky-500
                        focus:ring-1
                        focus:ring-sky-500
                    "
                >


                <div 
                    v-if="form.errors.password"
                    class="text-xs text-rose-400 mt-1"
                >
                    {{ form.errors.password }}
                </div>

            </div>




            <!-- Confirm Password -->
            <div class="space-y-2">

                <label 
                    for="password_confirmation"
                    class="text-sm font-medium text-gray-300"
                >
                    Confirm Password
                </label>


                <input
                    type="password"
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    placeholder="Confirm new password"
                    class="
                        w-full
                        px-4
                        py-2.5
                        rounded-lg
                        bg-transparent-dark
                        border
                        border-slate-600
                        text-gray-200
                        text-sm
                        outline-none
                        transition
                        focus:border-sky-500
                        focus:ring-1
                        focus:ring-sky-500
                    "
                >


                <div 
                    v-if="form.errors.password_confirmation"
                    class="text-xs text-rose-400 mt-1"
                >
                    {{ form.errors.password_confirmation }}
                </div>

            </div>




            <!-- Submit -->
            <div class="pt-3">

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="
                        w-full
                        flex
                        justify-center
                        items-center
                        gap-2
                        bg-sky-600
                        hover:bg-sky-500
                        text-white
                        py-2.5
                        rounded-lg
                        text-sm
                        font-semibold
                        transition
                        shadow-lg
                        shadow-sky-900/30
                        disabled:opacity-50
                    "
                >

                    <span v-if="form.processing">
                        Updating...
                    </span>

                    <span v-else>
                        Change Password
                    </span>

                </button>

            </div>


        </form>

    </div>
</template>
