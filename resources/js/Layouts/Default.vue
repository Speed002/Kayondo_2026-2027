<script setup>
import Avatar from '@/Components/Avatar.vue';
import { ref, computed, watch } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { Modal } from 'momentum-modal'
import { Menu, MenuButton, MenuItem, MenuItems, TransitionRoot, TransitionChild, Dialog, DialogPanel } from '@headlessui/vue'
import {
    Squares2X2Icon, UsersIcon, UserPlusIcon, MagnifyingGlassIcon, Bars3Icon, XMarkIcon,
    UserCircleIcon, ShieldCheckIcon, ArrowRightOnRectangleIcon, ChevronUpDownIcon, PlusIcon,
} from '@heroicons/vue/24/outline'
import Toast from '@/Components/Toast.vue'

const logo = '/images/logo.png'
const page = usePage()
const user = computed(() => page.props.auth?.user)
const current = computed(() => page.props.ziggy?.route_name ?? '')

const navigation = [
    { name: 'Dashboard', route: 'dashboard', icon: Squares2X2Icon, match: ['dashboard'] },
    { name: 'Clients', route: 'clients', icon: UsersIcon, match: ['clients', 'client.show', 'client-motor'] },
    { name: 'New client', route: 'client.create', icon: UserPlusIcon, match: ['client.create'] },
]
const isActive = (item) => item.match.includes(current.value)

const titles = {
    dashboard: 'Dashboard',
    clients: 'Clients',
    'client.show': 'Client profile',
    'client-motor': 'Vehicle agreement',
    'client.create': 'New client',
    'account.index': 'My account',
    'account.security.index': 'Security',
    messages: 'Messages',
}
const title = computed(() => titles[current.value] ?? 'Kayondo Boda Loans')

const mobileOpen = ref(false)
watch(current, () => (mobileOpen.value = false))

const search = ref('')
const submitSearch = () => {
    router.get(route('clients'), search.value ? { search: search.value } : {})
}

const logout = () => router.post(route('logout'))
</script>

<template>
    <div class="min-h-screen font-sans">
        <Toast />

        <!-- Mobile sidebar -->
        <TransitionRoot :show="mobileOpen" as="template">
            <Dialog class="relative z-50 lg:hidden" @close="mobileOpen = false">
                <TransitionChild as="template" enter="transition-opacity duration-200" enter-from="opacity-0" enter-to="opacity-100" leave="transition-opacity duration-200" leave-from="opacity-100" leave-to="opacity-0">
                    <div class="fixed inset-0 bg-brand-950/80 backdrop-blur-sm" />
                </TransitionChild>
                <div class="fixed inset-0 flex">
                    <TransitionChild as="template" enter="transition duration-200 ease-out" enter-from="-translate-x-full" enter-to="translate-x-0" leave="transition duration-200 ease-in" leave-from="translate-x-0" leave-to="-translate-x-full">
                        <DialogPanel class="relative flex w-72 flex-col bg-brand-950 px-4 py-5 shadow-2xl ring-1 ring-white/10">
                            <button class="absolute right-3 top-4 rounded-lg p-2 text-gray-400 hover:bg-white/5 hover:text-white" @click="mobileOpen = false">
                                <XMarkIcon class="h-5 w-5" />
                            </button>
                            <Link :href="route('dashboard')" class="mb-8 flex items-center gap-3 px-2">
                                <img :src="logo" alt="" class="h-9 w-9 rounded-lg bg-white/90 p-1" />
                                <div class="leading-tight">
                                    <p class="text-sm font-semibold text-white">Kayondo Boda Loans</p>
                                    <p class="text-[11px] text-sky-300/80">Hire purchase manager</p>
                                </div>
                            </Link>
                            <nav class="space-y-1">
                                <Link v-for="item in navigation" :key="item.name" :href="route(item.route)" :class="['nav-item', isActive(item) && 'nav-item-active']">
                                    <component :is="item.icon" class="h-5 w-5" />
                                    {{ item.name }}
                                </Link>
                            </nav>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </Dialog>
        </TransitionRoot>

        <!-- Desktop sidebar -->
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-white/5 bg-brand-950/70 backdrop-blur lg:flex">
            <Link :href="route('dashboard')" class="flex h-16 items-center gap-3 border-b border-white/5 px-6">
                <img :src="logo" alt="" class="h-9 w-9 rounded-lg bg-white/90 p-1" />
                <div class="leading-tight">
                    <p class="text-sm font-semibold text-white">Kayondo Boda Loans</p>
                    <p class="text-[11px] text-sky-300/80">Hire purchase manager</p>
                </div>
            </Link>

            <nav class="flex-1 space-y-1 px-4 py-6">
                <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-gray-500">Menu</p>
                <Link v-for="item in navigation" :key="item.name" :href="route(item.route)" :class="['nav-item', isActive(item) && 'nav-item-active']">
                    <component :is="item.icon" class="h-5 w-5" />
                    {{ item.name }}
                </Link>
            </nav>

            <!-- User menu -->
            <Menu v-if="user" as="div" class="relative border-t border-white/5 p-4">
                <MenuButton class="flex w-full items-center gap-3 rounded-xl p-2 text-left transition hover:bg-white/5">
                    <Avatar :src="user.avatar_url" :name="user.name" class="h-9 w-9 ring-2 ring-sky-500/30" text="text-xs" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ user.name }}</p>
                        <p class="truncate text-xs text-gray-400">{{ user.email }}</p>
                    </div>
                    <ChevronUpDownIcon class="h-4 w-4 text-gray-400" />
                </MenuButton>
                <MenuItems class="absolute bottom-full left-4 right-4 mb-2 overflow-hidden rounded-xl border border-white/10 bg-brand-800 py-1 shadow-2xl focus:outline-none">
                    <MenuItem v-if="page.props.features['update-profile-information']" v-slot="{ active }">
                        <Link :href="route('account.index')" :class="['menu-item', active && 'bg-white/5 text-white']"><UserCircleIcon class="h-4 w-4 text-sky-400" />My account</Link>
                    </MenuItem>
                    <MenuItem v-if="page.props.features.security" v-slot="{ active }">
                        <Link :href="route('account.security.index')" :class="['menu-item', active && 'bg-white/5 text-white']"><ShieldCheckIcon class="h-4 w-4 text-sky-400" />Security</Link>
                    </MenuItem>
                    <MenuItem v-slot="{ active }">
                        <button @click="logout" :class="['menu-item w-full', active && 'bg-white/5 text-white']"><ArrowRightOnRectangleIcon class="h-4 w-4 text-rose-400" />Sign out</button>
                    </MenuItem>
                </MenuItems>
            </Menu>
        </aside>

        <!-- Main column -->
        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-white/5 bg-brand-900/80 px-4 backdrop-blur sm:px-6">
                <button class="rounded-lg p-2 text-gray-300 hover:bg-white/5 hover:text-white lg:hidden" @click="mobileOpen = true">
                    <Bars3Icon class="h-6 w-6" />
                </button>
                <h1 class="truncate text-base font-semibold text-white sm:text-lg">{{ title }}</h1>

                <form class="ml-auto hidden w-full max-w-xs md:block" @submit.prevent="submitSearch">
                    <label class="relative block">
                        <MagnifyingGlassIcon class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input v-model="search" type="search" placeholder="Find a client…" class="w-full rounded-lg border-white/10 bg-white/5 py-2 pl-9 text-sm" />
                    </label>
                </form>
                <Link :href="route('client.create')" class="btn-primary ml-auto hidden sm:inline-flex md:ml-0">
                    <PlusIcon class="h-4 w-4" />
                    New client
                </Link>
                <Menu v-if="user" as="div" class="relative ml-auto sm:ml-0 lg:hidden">
                    <MenuButton class="rounded-full ring-2 ring-sky-500/30"><Avatar :src="user.avatar_url" :name="user.name" class="h-8 w-8" text="text-xs" /></MenuButton>
                    <MenuItems class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-white/10 bg-brand-800 py-1 shadow-2xl focus:outline-none">
                        <MenuItem v-slot="{ active }"><Link :href="route('account.index')" :class="['menu-item', active && 'bg-white/5 text-white']"><UserCircleIcon class="h-4 w-4 text-sky-400" />My account</Link></MenuItem>
                        <MenuItem v-slot="{ active }"><button @click="logout" :class="['menu-item w-full', active && 'bg-white/5 text-white']"><ArrowRightOnRectangleIcon class="h-4 w-4 text-rose-400" />Sign out</button></MenuItem>
                    </MenuItems>
                </Menu>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                <slot />
            </main>
        </div>

        <Modal />
    </div>
</template>
