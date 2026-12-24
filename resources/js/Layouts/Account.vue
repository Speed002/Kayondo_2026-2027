<script setup>
import { Link } from '@inertiajs/vue3'
</script>
<template>
    <div>

        <div 
            class="
                mx-auto
                max-w-5xl
                grid
                grid-cols-1
                sm:grid-cols-5
                gap-6
                px-4
                py-6
                lg:py-8
                font-sans
            "
        >


            <!-- Side Navigation -->
            <div class="sm:col-span-1">


                <nav
                    class="
                        bg-light-blue
                        rounded-2xl
                        border
                        border-slate-700/40
                        shadow-xl
                        p-3
                    "
                >


                    <div class="mb-4 px-3">

                        <h3 class="text-sm font-semibold text-white">
                            Account Settings
                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Manage your account
                        </p>

                    </div>




                    <ul class="space-y-2">


                        <!-- Dashboard -->
                        <li>

                            <Link
                                :href="route('dashboard')"
                                class="
                                    link
                                    flex
                                    items-center
                                    gap-3
                                    px-3
                                    py-2.5
                                    rounded-lg
                                    text-sm
                                    font-medium
                                    text-gray-300
                                    transition
                                "
                                :class="
                                    $page.props.ziggy.route_name === 'dashboard'
                                    ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/30'
                                    : ''
                                "
                            >

                                <span>
                                    Dashboard
                                </span>

                            </Link>

                        </li>
                        <!-- Profile -->
                        <li>

                            <Link
                                :href="route('account.index')"
                                class="
                                    link
                                    flex
                                    items-center
                                    gap-3
                                    px-3
                                    py-2.5
                                    rounded-lg
                                    text-sm
                                    font-medium
                                    text-gray-300
                                    transition
                                "
                                :class="
                                    $page.props.ziggy.route_name === 'account.index'
                                    ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/30'
                                    : ''
                                "
                            >

                                <span>
                                    Profile Information
                                </span>

                            </Link>

                        </li>




                        <!-- Security -->
                        <li v-if="$page.props.features.security">

                            <Link
                                :href="route('account.security.index')"
                                class="
                                    link
                                    flex
                                    items-center
                                    gap-3
                                    px-3
                                    py-2.5
                                    rounded-lg
                                    text-sm
                                    font-medium
                                    text-gray-300
                                    transition
                                "
                                :class="
                                    $page.props.ziggy.route_name === 'account.security.index'
                                    ? 'bg-sky-600 text-white shadow-lg shadow-sky-900/30'
                                    : ''
                                "
                            >

                                <span>
                                    Security
                                </span>

                            </Link>

                        </li>


                    </ul>


                </nav>


            </div>




            <!-- Content -->
            <div class="sm:col-span-3">

                <slot />

            </div>



        </div>

    </div>
</template>



<style scoped>

.link:hover{
    background-color: rgba(0,0,0,0.25);
    color:white;
}


</style>
