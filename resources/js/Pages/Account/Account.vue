<script setup>
import Avatar from '@/Components/Avatar.vue';
import { ref, computed, watch } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import Default from '@/Layouts/Default.vue'
import Account from '@/Layouts/Account.vue'
defineOptions({ layout: [Default, Account] })
const page = usePage()
const form = useForm({
    _method: 'PUT',
    email: page.props.auth.user.email,
    name: page.props.auth.user.name,
    photo: null
})
const submit = () => {
    form.post(route('user-profile-information.update'), {
        preserveScroll: true
    })
}
const photo = ref(null)
watch(photo, (photo) => {
    form.photo = photo
})
const photoPreview = computed(() => {
    if (!photo.value) {
        return
    }
    return URL.createObjectURL(photo.value)
})
</script>
<template>

<div class=" bg-light-blue rounded-2xl border border-slate-700/50 shadow-xl p-6">
    <div class=" border-b border-slate-700/50 pb-4 mb-6">
        <h2 class=" text-lg font-bold text-white">
            Profile Information
        </h2>
        <p class=" text-sm text-gray-400 mt-1">
            Update your account details and personal information.
        </p>
    </div>

    <form class="space-y-6" @submit.prevent="submit">
        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class=" text-xs font-semibold text-gray-300 tracking-wide">
                Email Address
            </label>
            <input type="email" id="email" v-model="form.email" class=" w-full bg-nav-blue text-gray-100 placeholder-gray-500 border border-slate-600 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30">
            <p v-if="form.errors.email" class=" text-xs text-rose-400">
                {{ form.errors.email }}
            </p>
        </div>
        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class=" text-xs font-semibold text-gray-300 tracking-wide">
                Full Name
            </label>
            <input type="text" id="name" v-model="form.name" class=" w-full bg-nav-blue text-gray-100 placeholder-gray-500 border border-slate-600 rounded-xl px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30">
            <p v-if="form.errors.name" class=" text-xs text-rose-400">
                {{ form.errors.name }}
            </p>
        </div>
        <!-- Profile Picture Placeholder -->
        <div class=" flex items-center gap-4 bg-nav-blue rounded-xl p-4 border border-slate-700">
            <Avatar :src="$page.props.auth.user.avatar_url" :name="form.name" text="text-lg" class="h-14 w-14" />
            <div>
                <p class=" text-sm font-semibold text-white">
                    Profile Account
                </p>
                <p class=" text-xs text-gray-400">
                    Your account information is kept secure.
                </p>
            </div>
        </div>

            <!-- <div>
                <label for="photo" class="text-sm font-medium text-gray-300">Profile photo</label>
                <div class="flex mt-2 items-center space-x-3">
                    <div>
                        <img :src="photoPreview" class="w-12 h-12 rounded-full" v-if="photoPreview">
                        <Avatar v-else :src="$page.props.auth.user.avatar_url" :name="$page.props.auth.user.name" class="w-12 h-12" />
                    </div>
                    <div>
                        <button v-if="photo" type="button" v-on:click="photo = null" class="text-sm font-semibold text-sky-400">Clear</button>
                        <label for="photo" class="text-sm font-semibold text-sky-400" v-else>Choose new photo</label>
                        <input type="file" id="photo" class="sr-only" v-on:change="photo = $event.target.files[0]">
                    </div>
                </div>
            </div> -->

        <!-- Submit -->
        <button type="submit" :disabled="form.processing" class=" w-full py-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold shadow-lg shadow-sky-900/30 transition disabled:opacity-50 disabled:cursor-not-allowed">
            <span v-if="form.processing">
                Updating...
            </span>
            <span v-else>
                Update Profile
            </span>
        </button>
    </form>
</div>
<Head title="Profile information"/>
</template>