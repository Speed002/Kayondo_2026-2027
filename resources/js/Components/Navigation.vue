<script setup>
import { Link, router } from '@inertiajs/vue3'
import { Disclosure, DisclosurePanel, DisclosureButton, Menu, MenuButton, MenuItem, MenuItems} from '@headlessui/vue'
import { Bars3Icon, XMarkIcon, HomeIcon, UsersIcon, UserPlusIcon, ArrowRightOnRectangleIcon, UserCircleIcon, ShieldCheckIcon} from '@heroicons/vue/24/outline'

const logout = () => {
    router.post(route('logout'))
}
</script>

<template>
    <Disclosure as="nav" v-slot="{ open }">
        <div id="navbar" class=" mx-auto max-w-7xl px-4 md:px-8 font-sans ">
            <div class=" mx-auto max-w-6xl flex h-16 items-center justify-between ">
                <!-- Logo -->
                <div class="flex items-center">
                    <Link :href="$page.props.auth.user ? route('dashboard') : '/'" class=" flex items-center gap-2 text-gray-100 font-semibold ">
                        <img :src="'/images/logo.png'" alt="Logo" width="30"/>
                        <span class="tracking-tight text-sm md:text-base">
                            Kayondo Boda Loans
                        </span>
                    </Link>
                </div>
                <!-- Desktop Navigation -->
                <!-- <div class="hidden md:flex items-center gap-2">
                    <Link :href="route('dashboard')" class="nav-link" :class="{ active: $page.props.ziggy.route_name === 'dashboard'}">
                        <HomeIcon class="w-4 h-4"/>
                        Dashboard
                    </Link>
                    <Link :href="route('clients')" class="nav-link" :class="{ active: $page.props.ziggy.route_name === 'clients'}">
                        <UsersIcon class="w-4 h-4"/>
                        Clients
                    </Link>
                    <Link :href="route('client.create')" class="nav-link" :class="{ active: $page.props.ziggy.route_name === 'create.client'}">
                        <UserPlusIcon class="w-4 h-4"/>
                        Create
                    </Link>
                </div> -->
                <!-- Right section -->
                <div class="flex items-center gap-3">
                <!-- User -->
                    <Menu as="div" class="relative" v-if="$page.props.auth.user">
                        <MenuButton class=" flex items-center gap-2 rounded-lg px-2 py-1 hover:bg-transparent-dark transition ">
                            <img :src="$page.props.auth.user.avatar_url" class=" h-8 w-8 rounded-full border border-slate-600 "/>
                            <span class=" hidden md:block text-sm font-semibold text-gray-200 ">
                            {{ $page.props.auth.user.name }}
                            </span>
                        </MenuButton>
                        <MenuItems class=" absolute right-0 mt-3 w-52 z-50 rounded-xl bg-light-blue border border-slate-600 shadow-xl overflow-hidden focus:outline-none ">
                            <MenuItem v-if="$page.props.features['update-profile-information']" v-slot="{active}">
                                <Link :href="route('account.index')" class="dropdown-item" :class="{'bg-transparent-dark':active}">
                                    <UserCircleIcon class="w-4 h-4 text-sky-400"/>
                                    Account
                                </Link>
                            </MenuItem>
                            <MenuItem v-if="$page.props.features.security" v-slot="{active}">
                                <Link :href="route('account.security.index')" class="dropdown-item" :class="{'bg-transparent-dark':active}">
                                    <ShieldCheckIcon class="w-4 h-4 text-sky-400"/>
                                    Security
                                </Link>
                            </MenuItem>
                            <MenuItem v-slot="{active}">
                                <button @click="logout" class="dropdown-item w-full text-left" :class="{'bg-transparent-dark':active}">
                                    <ArrowRightOnRectangleIcon class="w-4 h-4 text-rose-400"/>
                                    Sign out
                                </button>
                            </MenuItem>
                        </MenuItems>
                    </Menu>
                    <!-- Mobile button -->
                    <DisclosureButton class=" md:hidden p-2 rounded-lg text-gray-300 hover:text-white hover:bg-transparent-dark transition">
                        <Bars3Icon v-if="!open" class="w-6 h-6"/>
                        <XMarkIcon v-else class="w-6 h-6"/>
                    </DisclosureButton>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <DisclosurePanel class=" md:hidden border-t border-slate-600 bg-light-blue " >
            <div class=" p-4 space-y-2 " >
                <Link :href="route('dashboard')" class="mobile-link">
                <HomeIcon class="w-4 h-4 text-sky-400"/>
                Dashboard
                </Link>
                <Link :href="route('clients')" class="mobile-link">
                <UsersIcon class="w-4 h-4 text-sky-400"/>
                Clients
                </Link>
                <Link :href="route('client.create')" class=" mobile-link bg-sky-700 text-white ">
                <UserPlusIcon class="w-4 h-4"/>
                Create Client
                </Link>
            </div>
        </DisclosurePanel>
    </Disclosure>
</template>
<style scoped>
#navbar{
    background-color: theme('colors.nav-blue');
}
.nav-link{
    display:flex;
    align-items:center;
    gap:8px;
    padding:8px 12px;
    border-radius:8px;
    font-size:14px;
    color:#d1d5db;
    transition:.2s;
}
.nav-link:hover{
    background-color:rgba(0,0,0,.25);
    color:white;
}
.nav-link.active{
    background-color: theme('colors.sky.700');
    color:white;
}
.dropdown-item{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 14px;
    font-size:14px;
    color:#d1d5db;
    transition:.2s;
}
.dropdown-item:hover{
    color:white;
}
.mobile-link{
    display:flex;
    align-items:center;
    gap:12px;
    padding:10px;
    border-radius:8px;
    font-size:14px;
    color:#d1d5db;
    transition:.2s;
}
.mobile-link:hover{
    background-color:rgba(0,0,0,.25);
    color:white;
}
</style>