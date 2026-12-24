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
                Motorcycle Information
            </h2>
            <p class="text-sm text-gray-400 mt-1">
                Enter the motorcycle details for this client.
            </p>
        </div>

        <!-- Vehicle Type / Registered Names -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Vehicle Type
                </label>

                <input
                    type="text"
                    v-model="form.type"
                    placeholder="e.g. Bajaj Boxer"
                    class="form-input"
                >

                <p v-if="form.errors.type" class="text-xs text-rose-400">
                    {{ form.errors.type }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Registered Names
                </label>

                <input
                    type="text"
                    v-model="form.registered_names"
                    placeholder="Registered owner"
                    class="form-input"
                >

                <p v-if="form.errors.registered_names" class="text-xs text-rose-400">
                    {{ form.errors.registered_names }}
                </p>
            </div>

        </div>

        <!-- Make / Registration -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Vehicle Make
                </label>

                <input
                    type="text"
                    v-model="form.make"
                    placeholder="e.g. Boxer BM150"
                    class="form-input"
                >

                <p v-if="form.errors.make" class="text-xs text-rose-400">
                    {{ form.errors.make }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Registration Number
                </label>

                <input
                    type="text"
                    v-model="form.registration"
                    placeholder="e.g. UFX 123A"
                    class="form-input"
                >

                <p v-if="form.errors.registration" class="text-xs text-rose-400">
                    {{ form.errors.registration }}
                </p>
            </div>

        </div>

        <!-- Color / Engine -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Color
                </label>

                <input
                    type="text"
                    v-model="form.color"
                    placeholder="e.g. Red"
                    class="form-input"
                >

                <p v-if="form.errors.color" class="text-xs text-rose-400">
                    {{ form.errors.color }}
                </p>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Engine Number
                </label>

                <input
                    type="text"
                    v-model="form.engine"
                    placeholder="Engine Number"
                    class="form-input"
                >

                <p v-if="form.errors.engine" class="text-xs text-rose-400">
                    {{ form.errors.engine }}
                </p>
            </div>

        </div>

        <!-- Chassis / Condition -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-300">
                    Chassis Number
                </label>

                <input
                    type="text"
                    v-model="form.chasis"
                    placeholder="Chassis Number"
                    class="form-input"
                >

                <p v-if="form.errors.chasis" class="text-xs text-rose-400">
                    {{ form.errors.chasis }}
                </p>
            </div>

            <div class="space-y-2">

                <label class="text-sm font-medium text-gray-300">
                    Condition
                </label>

                <select
                    v-model="form.condition"
                    class="form-input"
                >
                    <option value="" class="bg-nav-blue">
                        Select Condition
                    </option>

                    <option value="New" class="bg-nav-blue">
                        New (Empya)
                    </option>

                    <option value="Old" class="bg-nav-blue">
                        Old (Ekozeko)
                    </option>

                </select>

                <p
                    v-if="form.errors.condition"
                    class="text-xs text-rose-400"
                >
                    {{ form.errors.condition }}
                </p>

            </div>

        </div>

    </div>

</template>

